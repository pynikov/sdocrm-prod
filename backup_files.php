<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/backup_service.php';
if (PHP_SAPI !== 'cli') {
    require_once __DIR__ . '/auth.php';
    ensureRole('admin');
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Используйте страницу резервного копирования.'); }
    requireCsrf();
}
try {
    $backup = createUploadsBackup();
    if (PHP_SAPI === 'cli') echo 'Uploads backup: ' . $backup['filename'] . PHP_EOL;
    else { header('Location: ' . $BASE_URL . '/admin/backup.php?created=' . rawurlencode($backup['filename'])); exit; }
} catch (Throwable $error) {
    error_log('Uploads backup failed: ' . $error->getMessage());
    if (PHP_SAPI === 'cli') { fwrite(STDERR, "Uploads backup failed.\n"); exit(1); }
    http_response_code(500); echo 'Не удалось создать резервную копию вложений.';
}
