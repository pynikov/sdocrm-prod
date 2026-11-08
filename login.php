<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
if ($currentUser) { header('Location: ' . $BASE_URL . '/index.php'); exit; }
$loginError = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && sdoDemoMode()) {
    $retryAfter = sdoDemoReserveLoginAttempt();
    if ($retryAfter > 0) { header('Retry-After: ' . $retryAfter); requestError(429, 'Слишком много входов в демонстрацию. Повторите через несколько минут.'); }
    $role = (string)($_POST['demo_role'] ?? '');
    $account = sdoPublicDemo() ? (sdoDemoAccounts()[$role] ?? null) : null;
    $username = $account ? $account['username'] : trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $user = false;
    if ($username !== '' && mb_strlen($username) <= 50 && strlen($password) <= 4096) {
        $stmt = $pdo->prepare('SELECT id,username,name,role,password FROM users WHERE username=?');
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    $fixedAccount = $user ? (sdoDemoAccounts()[$user['role']] ?? null) : null;
    $valid = $fixedAccount && $username === $fixedAccount['username'] &&
        ($account ? $user['role'] === $role : (strlen($password) <= 4096 && password_verify($password, $user['password'])));
    if ($valid) {
        session_regenerate_id(true);
        $_SESSION = ['user_id'=>(int)$user['id'], 'username'=>$user['username'], 'role'=>$user['role'],
            'session_token'=>bin2hex(random_bytes(32)), '_csrf'=>bin2hex(random_bytes(32)),
            'demo_database'=>sdoDemoDatabase(), 'demo_dataset'=>'sdocrm-public-demo-v1'];
        header('Location: ' . rtrim($BASE_URL, '/') . '/index.php'); exit;
    }
    $loginError = 'Не удалось войти. Выберите демонстрационную роль или проверьте логин и пароль.';
} elseif (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($username === '' || $password === '' || mb_strlen($username) > 50 || strlen($password) > 4096) {
        $loginError = 'Введите корректное имя пользователя и пароль.';
    } else {
        try {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            $attempts = $pdo->prepare('SELECT COUNT(*) FROM login_log WHERE ip_address=? AND success=0 AND login_time > DATE_SUB(NOW(), INTERVAL 15 MINUTE)');
            $attempts->execute([$ip]);
            if ((int)$attempts->fetchColumn() >= 40) { requestError(429, 'Слишком много попыток входа. Повторите через 15 минут.'); }
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT * FROM users WHERE username=? FOR UPDATE');
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            $locked = $user && $user['locked_until'] && strtotime($user['locked_until']) > time();
            $valid = $user && !$locked && isset($ROLE_NAMES[$user['role']]) && password_verify($password, $user['password']);
            if ($valid) {
                $token = bin2hex(random_bytes(32));
                $pdo->prepare('UPDATE users SET failed_attempts=0, locked_until=NULL, session_token=? WHERE id=?')->execute([$token, $user['id']]);
            } elseif ($user && !$locked) {
                $fails = $user['locked_until'] ? 1 : min(5, (int)$user['failed_attempts'] + 1);
                $lockedUntil = $fails >= 5 ? date('Y-m-d H:i:s', time() + 900) : null;
                $pdo->prepare('UPDATE users SET failed_attempts=?, locked_until=? WHERE id=?')->execute([$fails, $lockedUntil, $user['id']]);
            }
            $pdo->prepare('INSERT INTO login_log (user_id, username, login_time, success, ip_address) VALUES (?, ?, NOW(), ?, ?)')->execute([$user ? $user['id'] : null, $username, $valid ? 1 : 0, $ip]);
            $pdo->commit();
            if ($valid) {
                session_regenerate_id(true);
                unset($_SESSION['demo_database'], $_SESSION['demo_dataset']);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['session_token'] = $token;
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['_csrf'] = bin2hex(random_bytes(32));
                try { logAction($user['id'], 'LOGIN', 'users', $user['id'], 'Успешный вход'); } catch (Throwable $e) { error_log('Login audit: ' . $e->getMessage()); }
                $dest = $_GET['redirect'] ?? '/index.php';
                if (!is_string($dest) || $dest === '' || $dest[0] !== '/' || substr($dest, 0, 2) === '//' || strpos($dest, chr(92)) !== false || preg_match('/[\r\n]/', $dest)) { $dest = '/index.php'; }
                header('Location: ' . rtrim($BASE_URL, '/') . $dest);
                exit;
            }
            $loginError = 'Неверное имя пользователя или пароль либо вход временно ограничен. После пяти ошибок повторите через 15 минут.';
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            error_log('Login failed: ' . $e->getMessage());
            $loginError = 'Не удалось выполнить вход. Повторите попытку позже.';
        }
    }
}
?>
<?php
require_once __DIR__.'/includes/icons.php';
$loginAction = rtrim($BASE_URL, '/') . '/login.php';
if (isset($_GET['redirect'])) { $loginAction .= '?' . http_build_query(['redirect'=>(string)$_GET['redirect']]); }
$loginStyles = rtrim($BASE_URL, '/') . '/style.css?v=' . rawurlencode((string)filemtime(__DIR__ . '/style.css'));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light">
<title>Вход · <?= h(appTitle()) ?> · <?= h(organizationName()) ?></title>
<link rel="stylesheet" href="<?= h($loginStyles) ?>">
</head>
<body class="auth-page">
<main class="auth-shell">
<div class="auth-brand"><span class="brand-symbol" aria-hidden="true"><?= h(mb_strtoupper(mb_substr(appTitle(),0,1))) ?></span><div class="brand-copy"><span class="auth-brand-title"><?= h(appTitle()) ?></span><span class="auth-brand-subtitle"><?= h(organizationName()) ?></span></div></div>
<section class="auth-card" aria-labelledby="login-title">
<p class="auth-eyebrow">Рабочее пространство</p>
<h1 id="login-title">Вход в систему</h1>
<p class="auth-description">Войдите, чтобы работать с документами вашей организации.</p>
<?php if ($loginError): ?><div class="alert alert-error" role="alert"><?= h($loginError) ?></div><?php endif ?>
<?php if (($_GET['message'] ?? '') === 'session_conflict'): ?><div class="alert alert-error" role="alert">Сессия завершена или учётная запись открыта в другом месте. Войдите снова.</div><?php endif ?>
<?php if (sdoPublicDemo()): ?>
<div class="demo-login-intro"><span class="demo-pill"><?= sdoIcon('admin') ?>Открытая демонстрация</span><h2>Выберите, с какой стороны посмотреть</h2><p>Три роли, вымышленные документы и настоящий интерфейс. Все изменения отключены — можно спокойно изучать систему.</p></div>
<div class="demo-role-grid">
<?php $demoDescriptions=['admin'=>'Настройки, сотрудники, справочники и все журналы.','editor'=>'Документы, исполнители и формы для ежедневной работы.','observer'=>'Поиск, фильтры, печать и просмотр вложений.'];$demoIcons=['admin'=>'admin','editor'=>'internal','observer'=>'recent'];foreach(sdoDemoAccounts() as $demoRole=>$demoAccount): ?>
<form method="post" action="<?= h($loginAction) ?>" class="demo-role-card demo-role-<?= h($demoRole) ?>">
<?= csrfField() ?><input type="hidden" name="demo_role" value="<?= h($demoRole) ?>">
<span class="demo-role-icon"><?= sdoIcon($demoIcons[$demoRole]??'home') ?></span><span class="demo-role-badge">Только просмотр</span><h3><?= h($demoAccount['label']) ?></h3><p><?= h($demoDescriptions[$demoRole]??'Знакомство с рабочим пространством.') ?></p><button class="btn btn-secondary" type="submit" aria-label="<?= h('Открыть демо: ' . $demoAccount['label']) ?>">Открыть демо<?= sdoIcon('chevron') ?></button>
</form>
<?php endforeach; ?>
</div>
<a class="btn btn-secondary demo-download-link" href="<?= h(rtrim($BASE_URL, '/') . '/download-release.php') ?>">Скачать для своего хостинга</a>
<?php endif ?>
<form method="post" action="<?= h($loginAction) ?>" class="auth-form">
<?= csrfField() ?>
<div class="form-group"><label for="username">Логин</label><input class="form-control" type="text" name="username" id="username" value="<?= h($username ?? '') ?>" autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="50" required></div>
<div class="form-group"><label for="password">Пароль</label><input class="form-control" type="password" name="password" id="password" autocomplete="current-password" required></div>
<button type="submit" class="btn auth-submit">Войти</button>
</form>
<p class="auth-help"><?php if (appSetting('support_email') !== ''): ?>Нужна помощь со входом? <a href="mailto:<?= h(appSetting('support_email')) ?>">Связаться с поддержкой</a><?php else: ?>Для восстановления доступа обратитесь к администратору вашей организации.<?php endif ?></p>
</section>
<footer class="auth-footer"><?php if (appSetting('footer_text') !== ''): ?><p><?= nl2br(h(appSetting('footer_text'))) ?></p><?php endif ?><p><?= h(organizationName()) ?></p></footer>
</main>
<?= sdo_attribution_html('login') ?>
</body>
</html>
