<?php
require_once __DIR__ . '/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$ROLE_NAMES = ['observer' => 'Наблюдатель', 'editor' => 'Редактор', 'admin' => 'Администратор'];
$currentUser = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('SELECT id, username, name, role, session_token FROM users WHERE id = ?');
    $stmt->execute([(int)$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $token = $_SESSION['session_token'] ?? '';
    $validSession = $user && isset($ROLE_NAMES[$user['role']]) && (sdoDemoMode()
        ? sdoDemoSessionValid($user)
        : (!isset($_SESSION['demo_dataset']) && is_string($token) && $token !== '' && is_string($user['session_token']) && hash_equals($user['session_token'], $token)));
    if (!$validSession) {
        unset($_SESSION['user_id'], $_SESSION['session_token'], $_SESSION['username'], $_SESSION['role'], $_SESSION['demo_dataset'], $_SESSION['demo_database']);
        if (isApiRequest()) { requestError(401, 'Сессия завершена. Войдите снова.'); }
        header('Location: ' . $BASE_URL . '/login.php?message=session_conflict');
        exit;
    }
    $currentUser = $user;
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
}
function ensureLoggedIn(): void {
    global $currentUser, $BASE_URL;
    if (!$currentUser) {
        if (isApiRequest()) { requestError(401, 'Не авторизован'); }
        $redirect = $_SERVER['REQUEST_URI'] ?? '/';
        header('Location: ' . $BASE_URL . '/login.php?redirect=' . urlencode($redirect));
        exit;
    }
}
function ensureRole($role): void {
    global $currentUser;
    ensureLoggedIn();
    if ($currentUser['role'] !== $role) { requestError(403, 'Недостаточно прав для выполнения этого действия.'); }
}
function ensureMinRole($role): void {
    global $currentUser;
    ensureLoggedIn();
    $order = ['observer' => 1, 'editor' => 2, 'admin' => 3];
    if (!isset($order[$role], $order[$currentUser['role']]) || $order[$currentUser['role']] < $order[$role]) {
        requestError(403, 'Недостаточно прав для выполнения этого действия.');
    }
}

/** Carries an HTTP outcome through transactional service layers without exiting before rollback. */
class ActorAuthorizationException extends RuntimeException {
    private int $httpStatus;
    public function __construct(int $status, string $message) { parent::__construct($message); $this->httpStatus = $status; }
    public function statusCode(): int { return $this->httpStatus; }
}
/** Fence queued web writes against role/password/session revocation. The shared actor lock lives until commit/rollback. */
function requireLockedActorRole(PDO $pdo, int $uid, string $minimumRole = 'observer'): void {
    if (sdoDemoMode()) { throw new ActorAuthorizationException(403, 'Демонстрация доступна только для просмотра.'); }
    if (PHP_SAPI === 'cli') { return; }
    if (!$pdo->inTransaction()) { throw new LogicException('Actor authorization fence requires an active transaction.'); }
    $order = ['observer'=>1, 'editor'=>2, 'admin'=>3];
    if (!isset($order[$minimumRole])) { throw new LogicException('Unknown minimum actor role.'); }
    if ($uid < 1 || $uid !== (int)($_SESSION['user_id'] ?? 0)) { throw new ActorAuthorizationException(401, 'Сессия завершена. Войдите снова.'); }
    $check = $pdo->prepare('SELECT id, role, session_token FROM users WHERE id=? FOR SHARE');
    $check->execute([$uid]);
    $actor = $check->fetch(PDO::FETCH_ASSOC);
    $token = $_SESSION['session_token'] ?? null;
    if (!$actor || !is_string($token) || $token === '' || !is_string($actor['session_token']) || !hash_equals($actor['session_token'], $token)) {
        throw new ActorAuthorizationException(401, 'Сессия завершена. Войдите снова.');
    }
    if (!isset($order[$actor['role']]) || $order[$actor['role']] < $order[$minimumRole]) {
        throw new ActorAuthorizationException(403, 'Права доступа изменены. Действие не выполнено.');
    }
}
