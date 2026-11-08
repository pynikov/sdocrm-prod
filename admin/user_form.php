<?php
// user_form.php - Form to add or edit a user
$PAGE_TITLE = "Пользователь";
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';

ensureRole('admin');
function userAdministrationSnapshot(array $row): string {
    // Detect overwrites of administrative fields, without conflicting with an ordinary target login/logout.
    $row = array_intersect_key($row, array_fill_keys(['id','username','name','role','password'], true));
    ksort($row);
    // Only an opaque keyed digest is rendered; password hashes and session tokens never leave the server.
    return hash_hmac('sha256', json_encode($row, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), csrfToken());
}

$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = $editId > 0;
$user = ['username'=>'','name'=>'','role'=>'editor','password'=>''];
if ($editing) {
    $st = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $st->execute([$editId]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    if (!$user) { requestError(404, 'Запись не найдена.'); }
}

$userSnapshot = $editing ? userAdministrationSnapshot($user) : '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id !== $editId) { requestError(400, 'Не совпадает идентификатор пользователя.'); }
    $username = trim((string)($_POST['username'] ?? ''));
    $name = trim((string)($_POST['name'] ?? ''));
    $role = $_POST['role'] ?? 'observer';
    $password = $_POST['password'] ?? '';
    $user = ['username' => $username, 'name' => $name, 'role' => $role];
    if (!preg_match('/^[\p{L}\p{N}_.@-]{1,50}$/uD', $username)) { $errors[] = 'Логин: 1–50 букв, цифр, символов _ . @ -.'; }
    if ($name === '' || mb_strlen($name) > 100) { $errors[] = 'ФИО: от 1 до 100 символов.'; }
    if (!isset($ROLE_NAMES[$role])) { $errors[] = 'Выберите допустимую роль.'; }
    if ((!$id || $password !== '') && (strlen($password) < 12 || strlen($password) > 72)) { $errors[] = 'Пароль должен содержать от 12 до 72 байт.'; }
    if (!$errors) {
        try {
            $pdo->beginTransaction();
            // Serialize administrator changes so concurrent requests cannot remove the last administrator.
            $admins = $pdo->query("SELECT id FROM users WHERE role='admin' ORDER BY id FOR UPDATE")->fetchAll(PDO::FETCH_COLUMN);
                requireLockedActorRole($pdo, (int)$currentUser['id'], 'admin');
            $st = $pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE');
            $st->execute([$id]);
            $existing = $st->fetch(PDO::FETCH_ASSOC);
            if ($id && !$existing) { throw new RuntimeException('Пользователь больше не существует.'); }
            if ($id && (!is_string($_POST['snapshot'] ?? null) || !hash_equals(userAdministrationSnapshot($existing), $_POST['snapshot']))) { throw new RuntimeException('Учётная запись изменена другим администратором. Изменения не сохранены. Откройте актуальную запись в новой вкладке и сравните роль и данные.'); }
            if ($existing && $existing['role'] === 'admin' && $role !== 'admin' && count($admins) <= 1) { throw new RuntimeException('Нельзя изменить роль последнего администратора.'); }
            $st = $pdo->prepare('SELECT id FROM users WHERE username=? AND id<>?');
            $st->execute([$username, $id]);
            if ($st->fetch()) { throw new RuntimeException('Такой логин уже используется.'); }
            $revoke = $existing && ($password !== '' || $existing['role'] !== $role);
            if ($id) {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $pdo->prepare('UPDATE users SET username=?, name=?, role=?, password=?, session_token=NULL, failed_attempts=0, locked_until=NULL WHERE id=?')->execute([$username, $name, $role, $hash, $id]);
                } else {
                    $sql = 'UPDATE users SET username=?, name=?, role=?' . ($revoke ? ', session_token=NULL' : '') . ' WHERE id=?';
                    $pdo->prepare($sql)->execute([$username, $name, $role, $id]);
                }
            } else {
                $pdo->prepare('INSERT INTO users (username, name, role, password) VALUES (?, ?, ?, ?)')->execute([$username, $name, $role, password_hash($password, PASSWORD_BCRYPT)]);
                $id = (int)$pdo->lastInsertId();
            }
            logAction($currentUser['id'], $editing ? 'UPDATE' : 'CREATE', 'users', $id, 'Изменён пользователь ' . $username);
            $pdo->commit();
            if ($revoke && $id === (int)$currentUser['id']) {
                unset($_SESSION['user_id'], $_SESSION['session_token'], $_SESSION['role']);
                header('Location: ../login.php');
            } else { header('Location: users.php'); }
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
            error_log('User administration: ' . $e->getMessage());
            $errors[] = $e instanceof RuntimeException && !($e instanceof PDOException) ? $e->getMessage() : 'Не удалось сохранить пользователя. Проверьте логин и заполненные поля.';
        }
    }
}
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title"><?= $editing ? "Редактировать пользователя" : "Новый пользователь" ?></h2><p class="page-description">Настройте учётную запись, роль и пароль сотрудника.</p></div></header>
<?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach($errors as $e) echo "<li>".h($e)."</li>"; ?></ul></div><?php endif; ?>
<form method="post" class="panel">
    <?= csrfField() ?>
    <input type="hidden" name="snapshot" value="<?= h(isset($_POST['snapshot']) ? (string)$_POST['snapshot'] : $userSnapshot) ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editId ?>"><?php endif; ?>
    <div class="form-group">
        <label for="username">Логин (имя пользователя):</label>
        <input type="text" name="username" id="username" value="<?= h($user['username']) ?>" required>
    </div>
    <div class="form-group">
        <label for="name">ФИО пользователя:</label>
        <input type="text" name="name" id="name" value="<?= h($user['name']) ?>" required>
    </div>
    <div class="form-group">
        <label for="role">Роль:</label>
        <select name="role" id="role">
            <?php foreach ($ROLE_NAMES as $rKey => $rLabel): ?>
            <option value="<?= $rKey ?>" <?= ($user['role'] ?? 'observer') == $rKey ? 'selected' : '' ?>><?= $rLabel ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="password"><?= $editing ? "Новый пароль (оставьте пустым без изменений)" : "Пароль:" ?></label>
        <input type="password" name="password" id="password" autocomplete="new-password" minlength="12" maxlength="72" <?= $editing ? "" : "required" ?>>
    </div>
    <button type="submit" class="btn"><?= $editing ? "Сохранить" : "Создать" ?></button>
    <a href="users.php" class="btn btn-secondary">Отмена</a>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>