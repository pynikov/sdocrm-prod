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
        header('Location: ' . rtrim($BASE_URL, '/') . '/index.php', true, 303); exit;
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

$entryCanonical = sdoPublicDemo() ? 'https://sdocrm.wdsr.ru/' : rtrim($BASE_URL, '/') . '/';
$publicEntry = sdoPublicDemo() && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET','HEAD'], true)
    && parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) === '/';
header('X-Robots-Tag: ' . ($publicEntry ? 'index, follow' : 'noindex, nofollow, noarchive'));
$entryTitle = appTitle() . ' — документооборот, журналы и контроль исполнения';
$entryDescription = 'SDOCRM — система документооборота для организации: семь журналов, вложения, исполнители, сроки и архив. Изучите публичные демо-кабинеты администратора, редактора и наблюдателя.';
$loginAction = rtrim($BASE_URL, '/') . '/login.php';
if (isset($_GET['redirect']) && is_string($_GET['redirect'])) { $loginAction .= '?' . http_build_query(['redirect'=>$_GET['redirect']]); }
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title><?= h($entryTitle) ?></title><meta name="description" content="<?= h($entryDescription) ?>"><meta name="robots" content="<?= $publicEntry ? 'index, follow' : 'noindex, nofollow, noarchive' ?>"><link rel="canonical" href="<?= h($entryCanonical) ?>"><meta property="og:type" content="website"><meta property="og:site_name" content="<?= h(appTitle()) ?>"><meta property="og:title" content="<?= h($entryTitle) ?>"><meta property="og:description" content="<?= h($entryDescription) ?>"><meta property="og:url" content="<?= h($entryCanonical) ?>"><meta name="twitter:card" content="summary"><style data-crm-entry-style="1">
*{box-sizing:border-box}html{color-scheme:light}body.crm-entry{margin:0;min-height:100vh;min-height:100svh;display:grid;align-items:center;padding:36px 24px;background:radial-gradient(ellipse at 12% 8%,#dceafc 0,transparent 42%),radial-gradient(ellipse at 90% 92%,#dff1ed 0,transparent 40%),#f3f6fb;color:#172c46;font:15px/1.6 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}button,input,select{font:inherit}a{color:#166c8b;text-underline-offset:3px}.entry-shell{width:100%;max-width:1040px;margin:auto}.entry-card{display:grid;grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr);overflow:hidden;border:1px solid #d9e3ef;border-radius:24px;background:#fff;box-shadow:0 22px 65px #203b6414}.entry-intro{padding:38px 36px;background:linear-gradient(145deg,#f4f8ff,#edf7f6);border-right:1px solid #dfe7f0}.entry-brand{display:flex;align-items:center;gap:15px;margin-bottom:25px}.entry-logo{width:76px;height:76px;flex:0 0 76px;display:grid;place-items:center}.entry-logo img,.entry-logo svg{display:block;width:76px;height:76px;object-fit:contain}.entry-version{display:inline-block;padding:3px 9px;border:1px solid #cddfed;border-radius:20px;background:#ffffffb3;font-size:12px;color:#566d85}.entry-kicker{margin:0;color:#52708a;font-size:12px;letter-spacing:.08em;text-transform:uppercase}.entry-intro h1{margin:7px 0 9px;font-size:34px;line-height:1.2;letter-spacing:-.035em;overflow-wrap:anywhere}.entry-tagline{margin:0;font-size:21px;line-height:1.35;font-weight:650}.entry-description{margin:14px 0 27px;color:#526b83;font-size:15px;line-height:1.75}.entry-features{list-style:none;padding:0;margin:0;display:grid;gap:19px}.entry-feature{display:flex;gap:13px;align-items:flex-start}.entry-feature-icon{display:grid;place-items:center;width:34px;height:34px;flex:0 0 34px;background:#fff;border:1px solid #d6e2ed;border-radius:10px;color:#147b80;font-size:15px;font-weight:750}.entry-feature strong{display:block;font-size:15px;color:#243f59}.entry-feature p{margin:3px 0 0;color:#597087;font-size:13px;line-height:1.65}.entry-company{margin:26px 0 0;padding-top:18px;border-top:1px solid #d5e3ec;color:#5c7287;font-size:12px}.entry-panel{padding:38px 36px;min-height:650px;display:flex;flex-direction:column;min-width:0}.entry-panel h2{margin:0 0 7px;font-size:25px;line-height:1.3;letter-spacing:-.02em}.entry-lead{margin:0 0 18px;color:#60758a;font-size:14px}.entry-notice{padding:12px 14px;background:#edf8f3;border:1px solid #cce7dc;border-radius:10px;color:#25644c;font-size:12px;line-height:1.6;margin-bottom:20px}.entry-notice strong{display:block;font-size:13px}.demo-accounts h2{font-size:18px;margin:0 0 5px}.demo-accounts>p{margin:0 0 15px;font-size:13px;color:#60758a}.entry-role-grid,.demo-account-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.entry-role-grid--three{grid-template-columns:1fr}.entry-role-grid form,.demo-account-form{margin:0;min-width:0}.entry-role-button,.demo-account-button{display:flex;align-items:flex-start;justify-content:center;flex-direction:column;gap:2px;width:100%;height:100%;min-height:70px;padding:11px 14px;background:#f8fbff;border:1px solid #d4e1ef;border-radius:10px;color:#253f5b;text-align:left;cursor:pointer;transition:background .16s,border-color .16s,transform .16s,box-shadow .16s}.entry-role-button strong,.demo-account-button strong{font-size:14px;font-weight:650;line-height:1.4}.entry-role-button span,.demo-account-button span{font-size:12px;line-height:1.5;color:#526b83}.entry-role-button:hover,.demo-account-button:hover{background:#eff7fc;border-color:#84b4c9;box-shadow:0 4px 12px #1c526514;transform:translateY(-1px)}.entry-role-button:focus-visible,.demo-account-button:focus-visible,summary:focus-visible,a:focus-visible,button:focus-visible{outline:3px solid #3c98ba;outline-offset:3px}.entry-manual{margin:21px 0 0;padding-top:18px;border-top:1px solid #e0e8f1}.entry-manual summary{cursor:pointer;color:#3a5874;font-size:14px;font-weight:600;min-height:32px}.entry-manual[open] summary{margin-bottom:16px}.entry-form{display:grid;gap:14px;margin:0}.entry-field{display:grid;gap:6px}.entry-field label,.demo-accounts>.field-label{font-size:13px;font-weight:600;color:#3b556e}.entry-field input,.demo-company-choice{width:100%;min-height:44px;padding:10px 12px;border:1px solid #cad8e7;border-radius:9px;background:#fff;color:#172c46;outline:none;box-shadow:0 1px 2px #18314f05}.entry-field input:focus,.demo-company-choice:focus{border-color:#2f8eab;box-shadow:0 0 0 3px #318fb51c}.demo-accounts>.field-label{display:block;margin-bottom:6px}.demo-company-choice{margin-bottom:13px}.entry-submit{display:block;width:100%;min-height:46px;padding:10px 15px;border:1px solid #10768a;border-radius:9px;background:#10768a;color:#fff;font-weight:650;cursor:pointer}.entry-submit:hover{background:#0b6274}.entry-help{margin:18px 0 0;color:#566c82;font-size:12px;line-height:1.65}.entry-guide{display:inline-block;min-height:32px;margin-top:9px;font-size:13px;font-weight:600}.entry-error{margin:0 0 17px;padding:12px 14px;border:1px solid #f0bfc8;border-radius:9px;color:#9f2441;background:#fff3f5;font-size:13px}.entry-attribution{grid-column:1/-1}.crm-entry #wdsr-attribution{margin:0!important;padding:19px 24px!important;background:#f8fafc!important;color:#465f77!important;border-top:1px solid #dfe7f0!important;font-size:12px!important;line-height:1.65!important}.crm-entry #wdsr-attribution a{color:#17647e!important}.crm-entry [hidden]{display:none!important}button:disabled{opacity:.6;cursor:not-allowed}.demo-form-notice{font-size:13px;color:#587087;margin:10px 0 0}@media(max-width:760px){body.crm-entry{padding:18px 14px;align-items:start}.entry-card{grid-template-columns:1fr;border-radius:19px}.entry-intro{padding:27px 24px;border-right:0;border-bottom:1px solid #dfe7f0}.entry-brand{margin-bottom:17px}.entry-logo,.entry-logo img,.entry-logo svg{width:60px;height:60px}.entry-logo{flex-basis:60px}.entry-intro h1{font-size:29px}.entry-tagline{font-size:19px}.entry-description{margin:11px 0 20px;font-size:14px}.entry-features{gap:12px}.entry-feature p{font-size:12px}.entry-company{margin-top:18px;padding-top:13px}.entry-panel{padding:27px 24px;min-height:0}.entry-panel h2{font-size:23px}.entry-attribution{grid-column:auto}}@media(max-width:390px){body.crm-entry{padding:12px 10px}.entry-intro,.entry-panel{padding:23px 19px}.entry-role-button,.demo-account-button{padding:10px 11px}.entry-role-button strong,.demo-account-button strong{font-size:13px}}@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style></head><body class="crm-entry"><main class="entry-shell"><div class="entry-card"><section class="entry-intro"><div class="entry-brand"><div class="entry-logo"><svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128" role="img" aria-labelledby="title desc">
<title id="title">SDOCRM — документы в порядке</title>
<desc id="desc">Синий знак документа с тремя строками на светлой квадратной подложке.</desc>
<defs><linearGradient id="paper" x1="20" y1="14" x2="108" y2="114" gradientUnits="userSpaceOnUse"><stop stop-color="#eef5ff"/><stop offset="1" stop-color="#dcece9"/></linearGradient><linearGradient id="ink" x1="43" y1="32" x2="86" y2="98" gradientUnits="userSpaceOnUse"><stop stop-color="#407ac8"/><stop offset="1" stop-color="#245481"/></linearGradient></defs>
<rect x="5" y="5" width="118" height="118" rx="30" fill="url(#paper)" stroke="#ccdaeb" stroke-width="2"/>
<rect x="28" y="23" width="72" height="86" rx="14" fill="#fff" opacity=".65"/>
<rect x="37" y="27" width="56" height="74" rx="8" fill="#f8fbff" stroke="url(#ink)" stroke-width="4"/>
<path d="M49 45h32M49 58h32M49 71h22" fill="none" stroke="url(#ink)" stroke-width="4" stroke-linecap="round"/>
<circle cx="92" cy="96" r="15" fill="#336fb5" stroke="#eef5ff" stroke-width="4"/>
<path d="m85 96 5 5 9-11" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg></div><div><p class="entry-kicker">Документооборот организации</p><span class="entry-version">Версия <?= h(trim(file_get_contents(__DIR__.'/VERSION'))) ?></span></div></div><h1><?= h(appTitle()) ?></h1><p class="entry-tagline">Документы под контролем.</p><p class="entry-description">Регистрация документов, исполнители и сроки — в одном рабочем пространстве.</p><ol class="entry-features"><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">1</span><div><strong>Семь журналов</strong><p>Обращения, входящие, исходящие и внутренние документы.</p></div></li><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">2</span><div><strong>Исполнение и сроки</strong><p>Статусы документов, личные задачи и контроль исполнения.</p></div></li><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">3</span><div><strong>Вложения и архив</strong><p>Версии файлов, печать и история работы с документами.</p></div></li></ol><?php if (!sdoPublicDemo()): ?><p class="entry-company"><?= h(organizationName()) ?></p><?php endif; ?></section><section class="entry-panel" aria-labelledby="entry-heading">
<?php if (sdoPublicDemo()): ?><h2 id="entry-heading">Выберите кабинет</h2><p class="entry-lead">Посмотрите систему изнутри: откройте рабочее место своей роли.</p><div class="entry-notice" role="note"><strong>Публичная демоверсия — только просмотр</strong>Все компании, люди и документы вымышлены. Сохранение, удаление и загрузка файлов отключены.</div><?php else: ?><h2 id="entry-heading">Вход в систему</h2><p class="entry-lead">Рабочее пространство вашей организации.</p><?php endif; ?>
<?php if ($loginError): ?><div class="entry-error" role="alert"><?= h($loginError) ?></div><?php endif; ?>
<?php if (($_GET['message'] ?? '') === 'session_conflict'): ?><div class="entry-error" role="alert">Сессия завершена. Войдите снова.</div><?php endif; ?>
<?php if (sdoPublicDemo()): ?><div class="entry-role-grid entry-role-grid--three">
<?php $descriptions=['admin'=>'Настройки, справочники и все журналы','editor'=>'Документы, исполнители и ежедневная работа','observer'=>'Поиск, печать и просмотр вложений']; foreach(sdoDemoAccounts() as $role=>$account): ?>
<form method="post" action="<?= h($loginAction) ?>"><?= csrfField() ?><input type="hidden" name="demo_role" value="<?= h($role) ?>"><button class="entry-role-button" type="submit" aria-label="<?= h('Открыть демо: '.$account['label']) ?>"><strong><?= h($account['label']) ?></strong><span><?= h($descriptions[$role]) ?></span></button></form><?php endforeach; ?></div>
<details class="entry-manual" <?= $loginError ? 'open' : '' ?>><summary>Войти с паролем</summary><?php endif; ?>
<form class="entry-form" method="post" action="<?= h($loginAction) ?>"><?= csrfField() ?>
<div class="entry-field"><label for="username">Логин</label><input id="username" type="text" name="username" autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="50" value="<?= h($username ?? '') ?>" required></div>
<div class="entry-field"><label for="password">Пароль</label><input id="password" type="password" name="password" autocomplete="current-password" required></div><button type="submit" class="entry-submit">Войти в систему</button></form>
<?php if (sdoPublicDemo()): ?></details><?php endif; ?><p class="entry-help">Доступ к рабочей установке предоставляет администратор вашей организации.</p><a class="entry-guide" href="<?= h(rtrim($BASE_URL, '/')) ?>/help.html">Руководство по CRM</a></section><div class="entry-attribution"><?= sdo_attribution_html('login') ?></div></div></main></body></html>
