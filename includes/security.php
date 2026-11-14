<?php
require_once __DIR__ . '/attribution.php';
SdoAttribution::bootstrap();
if (PHP_SAPI !== 'cli') { header('X-Robots-Tag: noindex, nofollow, noarchive'); }
require_once __DIR__ . '/demo.php';
/** Shared request security. This file must never emit output on a valid request. */
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}
function csrfToken(): string {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['_csrf'])) { $_SESSION['_csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['_csrf'];
}
function csrfField(): string {
    return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}
function isApiRequest(): bool {
    return strpos($_SERVER['SCRIPT_NAME'] ?? '', '/api/') !== false
        || basename($_SERVER['SCRIPT_NAME'] ?? '') === 'check_number.php';
}
function requestError(int $status, string $message): void {
    http_response_code($status);
    header('Cache-Control: no-store');
    if (isApiRequest()) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'error' => $message, 'message' => $message], JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/html; charset=UTF-8');
        echo '<!doctype html><html lang="ru"><meta charset="UTF-8"><title>Ошибка запроса</title><h1>' . $status . '</h1><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p><p><a href="/">На главную</a></p>' . sdo_attribution_html('error') . '</html>';
    }
    exit;
}
function requireCsrf(): void {
    if (PHP_SAPI === 'cli') { return; }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['_csrf'] ?? ($_POST['csrf_token'] ?? ''));
    if (!is_string($token) || empty($_SESSION['_csrf']) || !hash_equals($_SESSION['_csrf'], $token)) {
        requestError(403, 'Не удалось проверить защитный токен. Обновите страницу и повторите действие.');
    }
}
function safeStatusColor($color): string {
    return is_string($color) && preg_match('/^#[0-9a-fA-F]{6}$/D', $color) ? $color : '#64748b';
}
function postDeleteForm(string $action, int $id, string $label = 'Удалить'): string {
    return '<form method="post" action="' . htmlspecialchars($action, ENT_QUOTES, 'UTF-8') . '" class="inline-delete-form" style="display:inline" onsubmit="return confirm(\'Удалить запись? Это действие нельзя отменить.\')">' . csrfField()
        . '<input type="hidden" name="delete" value="' . $id . '"><button type="submit" class="delete-link" aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</button></form>';
}
if (PHP_SAPI !== 'cli') {
    foreach ([$_GET, $_POST] as $inputs) { foreach ($inputs as $value) { if (!is_scalar($value) && $value !== null) { requestError(400, 'Некорректная структура запроса.'); } } }
    header('Cache-Control: no-store, private');
    header('X-Content-Type-Options: nosniff');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) { requireCsrf(); }
    if ($method === 'GET' && (isset($_GET['delete']) || isset($_GET['delete_attachment']))) {
        requestError(405, 'Удаление доступно только через защищённую форму.');
    }
}

function filterDate($date): string {
    try { return formatDateForDatabase($date); }
    catch (InvalidArgumentException $e) { requestError(422, $e->getMessage()); }
}
