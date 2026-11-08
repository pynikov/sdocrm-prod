<?php
/** Idempotent additive upgrade. Back up the database and run during maintenance. */
function migrateUniversalInstallation(PDO $pdo): array {
    if ($pdo->inTransaction()) throw new RuntimeException('Migration cannot run in another transaction.');
    $st = $pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='statuses' AND column_name='is_completed'");
    $st->execute();
    $changed = [];
    // Older installations created archives lazily; bring them to the complete install schema.
    foreach (['appeals','incoming','incoming_dtszn','internal_docs','outgoing','correspondence','orders'] as $table) {
        $archive = $table . '_archive';
        $exists = $pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=?');
        $exists->execute([$archive]);
        if (!(int)$exists->fetchColumn()) {
            $pdo->exec("CREATE TABLE `$archive` LIKE `$table`");
            $changed[] = $archive;
        }
    }
    if (!(int)$st->fetchColumn()) {
        $pdo->exec('ALTER TABLE statuses ADD COLUMN is_completed TINYINT(1) NOT NULL DEFAULT 0');
        $changed[] = 'statuses.is_completed';
    }
    $st = $pdo->query("SELECT setting_value FROM settings WHERE setting_key='universal_migration_v1'");
    if ($st->fetchColumn() !== '1') {
        $pdo->beginTransaction();
        try {
            $pdo->exec("UPDATE statuses SET is_completed=1 WHERE name IN ('Исполнено','Закрыто','Завершено','Выполнено')");
            $insert = $pdo->prepare('INSERT IGNORE INTO settings (setting_key,setting_value) VALUES (?,?)');
            $insert->execute(['app_name','Документооборот']);
            $insert->execute(['organization_name','Организация']);
            $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')->execute(['universal_migration_v1','1']);
            $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')->execute(['schema_version','universal-1']);
            $pdo->commit();
            $changed[] = 'stable completed status semantics and neutral display defaults';
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
    }
    return $changed;
}
