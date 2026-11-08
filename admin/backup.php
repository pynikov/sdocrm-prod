<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../includes/backup_service.php';
ensureRole('admin');
$PAGE_TITLE = 'Резервное копирование';
$backup = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    try {
        set_time_limit(300);
        $backup = createFullBackup($pdo);
        logAction($currentUser['id'], 'BACKUP', 'system', null, 'Создана резервная копия ' . $backup['filename']);
    } catch (Throwable $e) {
        if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
        error_log('Backup creation failed: ' . $e->getMessage());
        $error = 'Не удалось создать полную резервную копию. Обратитесь к администратору и проверьте свободное место.';
    }
}
require_once __DIR__ . '/../header.php';
?>
<h2 class="page-title">Резервное копирование</h2>
<?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
<?php if ($backup): ?>
<div class="alert alert-success">Резервная копия создана. Файл сохраняется на сервере после скачивания.</div>
<p><?= h($backup['filename']) ?> — <?= h(formatFileSize($backup['size'])) ?></p>
<p><a class="btn" href="download.php?file=<?= urlencode($backup['filename']) ?>">Скачать архив</a></p>
<?php endif; ?>
<p>Архив включает базу данных, файлы приложения, вложения и инструкцию восстановления. Технические логи и предыдущие резервные копии не включаются.</p>
<form method="post">
<?= csrfField() ?>
<button class="btn" type="submit">Создать полную резервную копию</button>
</form>
<p><a href="index.php">Вернуться в админпанель</a></p>
<?php require_once __DIR__ . '/../footer.php'; ?>
