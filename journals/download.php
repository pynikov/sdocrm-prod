<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../includes/document_service.php';
ensureLoggedIn();
if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) { requestError(405, 'Метод не поддерживается'); }
$attachmentId = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$journal = $_GET['journal'] ?? '';
$journals = ['appeals', 'incoming', 'incoming_dtszn', 'internal', 'outgoing', 'correspondence', 'orders'];
if (!$attachmentId || !is_string($journal) || !in_array($journal, $journals, true)) { requestError(400, 'Неверные параметры файла'); }
$stmt = $pdo->prepare('SELECT * FROM attachments WHERE id=? AND journal=?');
$stmt->execute([$attachmentId, $journal]);
$attachment = $stmt->fetch();
if (!$attachment) { requestError(404, 'Файл не найден'); }
$table = sdoJournal($journal)['table'];
$parent = $pdo->prepare("SELECT id FROM `$table` WHERE id=?");
$parent->execute([(int)$attachment['record_id']]);
$parentExists = (bool)$parent->fetchColumn();
$archiveTable = $table . '_archive';
if (!$parentExists && sdoArchiveExists($pdo, $archiveTable)) {
    $parent = $pdo->prepare("SELECT id FROM `$archiveTable` WHERE id=?");
    $parent->execute([(int)$attachment['record_id']]);
    $parentExists = (bool)$parent->fetchColumn();
}
if (!$parentExists) { requestError(404, 'Документ для этого вложения не найден'); }

$base = realpath(UPLOAD_DIR . '/' . $journal);
$path = realpath(UPLOAD_DIR . '/' . $journal . '/' . $attachment['stored_name']);
if (!$base || !$path || strpos($path, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($path) || !is_readable($path)) { requestError(404, 'Файл не найден на сервере'); }
$size = filesize($path);
if ($size === false || $size === 0) { requestError(409, 'Вложение пустое (0 байт) или недоступно. Нужна повторная загрузка исходного файла.'); }
try {
    logAction($currentUser['id'], 'DOWNLOAD', $journal, $attachment['record_id'], 'Скачано вложение #' . $attachmentId);
} catch (Throwable $e) { error_log('Download audit failed: ' . $e->getMessage()); requestError(500, 'Не удалось зарегистрировать скачивание. Повторите попытку.'); }
$handle = fopen($path, 'rb');
if (!$handle) { requestError(500, 'Не удалось открыть файл'); }
if (session_status() === PHP_SESSION_ACTIVE) { session_write_close(); }
while (ob_get_level()) { ob_end_clean(); }
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=\"download\"; filename*=UTF-8''" . rawurlencode($attachment['orig_name']));
header('Content-Length: ' . $size);
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') { fpassthru($handle); }
fclose($handle);
exit;
