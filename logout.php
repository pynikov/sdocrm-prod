<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { requestError(405, 'Выход доступен через кнопку «Выйти».'); }
requireCsrf();
if ($currentUser && !sdoDemoMode()) {
    logAction($currentUser['id'], 'LOGOUT', 'users', $currentUser['id'], 'Выход из системы');
    $pdo->prepare('UPDATE users SET session_token = NULL WHERE id = ? AND session_token = ?')->execute([$currentUser['id'], $_SESSION['session_token']]);
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $params['path'], 'domain' => $params['domain'], 'secure' => $params['secure'], 'httponly' => $params['httponly'], 'samesite' => $params['samesite'] ?? 'Lax']);
}
session_destroy();
header('Location: ' . $BASE_URL . '/login.php');
exit;
