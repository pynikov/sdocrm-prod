<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../includes/backup_service.php';
ensureRole('admin');
if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) { requestError(405, 'Метод не поддерживается'); }
$filename = $_GET['file'] ?? '';
if (!is_string($filename) || basename($filename) !== $filename || !preg_match('/^(?:documents_backup_|stupino_backup_|db_backup_|files_backup_)[A-Za-z0-9_-]+\.(?:zip|sql|tar\.gz)$/D', $filename)) { requestError(400, 'Недопустимое имя резервной копии'); }
$base = realpath(backupDirectory());
$path = realpath(backupDirectory() . '/' . $filename);
if (!$base || !$path || strpos($path, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($path) || !is_readable($path)) { requestError(404, 'Резервная копия не найдена'); }
$handle = fopen($path, 'rb');
if (!$handle) { requestError(500, 'Не удалось открыть резервную копию'); }
logAction($currentUser['id'], 'DOWNLOAD_BACKUP', 'system', null, $filename);
$size = filesize($path);
session_write_close();
while (ob_get_level()) { ob_end_clean(); }
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . $size);
header('Cache-Control: private, no-store');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') { fpassthru($handle); }
fclose($handle);
// Keep the only recovery copy even when the connection is interrupted.
exit;
