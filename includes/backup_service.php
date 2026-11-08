<?php
/** Backups are retained until an administrator removes them outside the application. */
function backupDirectory(): string {
    $dir = defined('BACKUP_DIR') ? BACKUP_DIR : dirname(__DIR__) . '/backups';
    if (!is_dir($dir) && !mkdir($dir, 0770, true) && !is_dir($dir)) {
        throw new RuntimeException('Не удалось создать каталог резервных копий.');
    }
    return $dir;
}

function backupFilename(string $kind, string $extension): string {
    return $kind . '_' . date('Y-m-d_H-i-s') . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
}

function backupResult(string $path): array {
    clearstatcache(true, $path);
    return ['filename' => basename($path), 'path' => $path, 'size' => filesize($path)];
}

/** Export the connected database, never a hardcoded production database. */
function createDatabaseBackup(PDO $pdo): array {
    if ($pdo->inTransaction()) throw new RuntimeException('Резервное копирование недоступно внутри другой операции.');
    $session = $pdo->query('SELECT @@session.sql_mode AS sql_mode, @@session.time_zone AS time_zone')->fetch(PDO::FETCH_ASSOC);
    if (!$session) throw new RuntimeException('Не удалось определить параметры подключения для резервной копии.');
    $path = backupDirectory() . '/' . backupFilename('db_backup', 'sql');
    $out = fopen($path, 'xb');
    if (!$out) throw new RuntimeException('Не удалось создать файл резервной копии.');
    $write = static function (string $text) use (&$out): void {
        $length = strlen($text);
        for ($offset = 0; $offset < $length;) {
            $written = fwrite($out, substr($text, $offset));
            if ($written === false || $written === 0) throw new RuntimeException('Недостаточно места для резервной копии.');
            $offset += $written;
        }
    };
    $primaryError = null; $restoreError = null; $result = null;
    try {
        if (!chmod($path, 0600)) throw new RuntimeException('Не удалось ограничить доступ к резервной копии.');
        // Quote values and read TIMESTAMPs in exactly the context declared by the dump.
        // In particular, a source NO_BACKSLASH_ESCAPES session must not generate a backslash-escaped restore file.
        $pdo->exec("SET SESSION sql_mode='NO_AUTO_VALUE_ON_ZERO'");
        $pdo->exec("SET SESSION time_zone='+00:00'");
        $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        $pdo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT');
        if (PHP_SAPI !== 'cli') { requireLockedActorRole($pdo, (int)($_SESSION['user_id'] ?? 0), 'admin'); }
        $write("-- Documents database backup " . date(DATE_ATOM) . "\nSET NAMES utf8mb4;\nSET time_zone='+00:00';\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n");
        $tables = $pdo->query('SHOW FULL TABLES WHERE Table_type = \'BASE TABLE\'')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $identifier = '`' . str_replace('`', '``', $table) . '`';
            $schema = $pdo->query('SHOW CREATE TABLE ' . $identifier)->fetch(PDO::FETCH_NUM);
            $write("\n-- " . $identifier . "\n" . $schema[1] . ";\n");
            $rows = $pdo->query('SELECT * FROM ' . $identifier);
            while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
                $columns = array_map(static fn($column) => '`' . str_replace('`', '``', $column) . '`', array_keys($row));
                $values = array_map(static fn($value) => $value === null ? 'NULL' : $pdo->quote((string)$value), array_values($row));
                $write('INSERT INTO ' . $identifier . ' (' . implode(',', $columns) . ') VALUES (' . implode(',', $values) . ");\n");
            }
        }
        $write("\nSET FOREIGN_KEY_CHECKS=1;\n");
        $pdo->commit();
        if (!fflush($out)) throw new RuntimeException('Не удалось сохранить резервную копию.');
        fclose($out); $out = null;
        $result = backupResult($path);
    } catch (Throwable $error) {
        $primaryError = $error;
        try { if ($pdo->inTransaction()) $pdo->rollBack(); }
        catch (Throwable $rollbackError) { error_log('Backup rollback failed: ' . $rollbackError->getMessage()); }
        if (is_resource($out)) { fclose($out); $out = null; }
        if (is_file($path) && !unlink($path)) error_log('Incomplete backup cleanup failed');
    } finally {
        // Restore both settings independently. A broken connection must not hide the original export failure.
        foreach (['sql_mode', 'time_zone'] as $variable) {
            try {
                $restore = $pdo->prepare('SET SESSION ' . $variable . '=?');
                $restore->execute([(string)$session[$variable]]);
            } catch (Throwable $error) {
                error_log('Backup session restore failed (' . $variable . '): ' . $error->getMessage());
                if ($restoreError === null) $restoreError = $error;
            }
        }
    }
    if ($primaryError !== null) throw $primaryError;
    // Preserve a completed recovery file if the connection was lost only during session restoration.
    if ($restoreError !== null) throw new RuntimeException('Копия сохранена, но не удалось восстановить параметры подключения. Повторите запрос.', 0, $restoreError);
    return $result;
}

function addBackupTree(ZipArchive $zip, string $root, string $prefix, array $excluded = []): void {
    if (!is_dir($root)) throw new RuntimeException('Каталог для резервного копирования не найден.');
    $root = rtrim(realpath($root), DIRECTORY_SEPARATOR);
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if ($file->isLink()) continue;
        $relative = str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPathname(), strlen($root) + 1));
        if (in_array(explode('/', $relative)[0], $excluded, true)) continue;
        if ($file->isFile() && !$zip->addFile($file->getPathname(), $prefix . $relative)) {
            throw new RuntimeException('Не удалось добавить файл в резервную копию.');
        }
    }
}

function createFullBackup(PDO $pdo): array {
    require_once __DIR__ . '/document_service.php';
    return sdoDocumentLock($pdo, static fn() => createFullBackupLocked($pdo));
}

function createFullBackupLocked(PDO $pdo): array {
    $lock = fopen(backupDirectory() . '/.backup.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) throw new RuntimeException('Другая резервная копия уже создаётся.');
    $sql = null;
    $path = backupDirectory() . '/' . backupFilename('documents_backup', 'zip');
    try {
        $sql = createDatabaseBackup($pdo);
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::EXCL) !== true) throw new RuntimeException('Не удалось создать архив.');
        try {
            addBackupTree($zip, dirname(__DIR__), 'project/', ['backups', 'logs', '.git']);
            $uploads = defined('UPLOAD_DIR') ? realpath(UPLOAD_DIR) : false;
            $embedded = realpath(dirname(__DIR__) . '/uploads');
            if ($uploads && $uploads !== $embedded) addBackupTree($zip, $uploads, 'storage/uploads/');
            if (!$zip->addFile($sql['path'], 'database.sql')) throw new RuntimeException('Не удалось добавить базу данных.');
            $zip->addFromString('RESTORE.txt', "Документооборот — восстановление\n1. Распакуйте project в каталог сайта.\n2. Создайте пустую MySQL 8 / InnoDB базу с utf8mb4. Импортируйте database.sql.\n3. Настройте config/database.php и внешний приватный файл подключения для нового сервера. Если есть storage/uploads/, скопируйте его в приватный каталог UPLOAD_DIR. Приватные секреты за пределами проекта не входят в архив. Для установки через веб-мастер на другом пути сначала подготовьте новую установку того же выпуска с собственной приватной конфигурацией, затем в режиме обслуживания восстановите SQL и uploads; не переносите старые config/install.pointer.json, config/install.lock и install-state.json поверх новой установки. Подробно: docs/OPERATIONS.md.\n4. Настройте PHP 8.3 (pdo_mysql, mbstring, zip), права записи uploads/backups/logs, HTTPS и Nginx. Закройте прямой доступ config/includes/uploads/backups/logs и служебным PHP.\n5. Проверьте вход, документы и скачивание вложений.\nДамп содержит персональные данные и хеши паролей. Храните архив в защищённом месте.\nИзменения документов приложением заблокированы на время создания копии. Внешние изменения напрямую в MySQL или на диске не входят в эту блокировку.\n");
        } finally {
            if (!$zip->close()) throw new RuntimeException('Не удалось завершить архив.');
        }
        chmod($path, 0600);
        $check = new ZipArchive();
        if ($check->open($path, ZipArchive::CHECKCONS) !== true || $check->locateName('database.sql') === false) throw new RuntimeException('Проверка архива не пройдена.');
        $check->close();
        unlink($sql['path']);
        $sql = null;
        return backupResult($path);
    } catch (Throwable $error) {
        if (is_file($path)) unlink($path);
        // Preserve a completed SQL dump if creating the file archive failed.
        throw $error;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

function createUploadsBackup(): array {
    $path = backupDirectory() . '/' . backupFilename('files_backup', 'zip');
    $zip = new ZipArchive();
    if ($zip->open($path, ZipArchive::CREATE | ZipArchive::EXCL) !== true) throw new RuntimeException('Не удалось создать архив вложений.');
    try {
        $root = defined('UPLOAD_DIR') ? UPLOAD_DIR : dirname(__DIR__) . '/uploads';
        $zip->addEmptyDir('uploads');
        if (is_dir($root)) addBackupTree($zip, $root, 'uploads/');
        if (!$zip->close()) throw new RuntimeException('Не удалось сохранить архив вложений.');
        chmod($path, 0600);
        return backupResult($path);
    } catch (Throwable $error) {
        if (is_file($path)) unlink($path);
        throw $error;
    }
}
