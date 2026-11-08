<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
ensureRole('admin');
$PAGE_TITLE = 'Настройки организации';
$registry = appConfigurationRegistry();
$values = [];
foreach ($registry as $key => $spec) { $values[$key] = appSetting($key); }
$revision = appConfigurationRevision();
$errors = [];
$message = $_SESSION['configuration_message'] ?? '';
unset($_SESSION['configuration_message']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $validation = validateAppConfiguration($_POST);
    $errors = $validation['errors'];
    foreach ($registry as $key => $spec) {
        if (isset($_POST[$key]) && is_scalar($_POST[$key])) { $values[$key] = (string)$_POST[$key]; }
        elseif ($spec['type'] === 'boolean' && ($_POST['navigation_present'] ?? '') === '1') { $values[$key] = '0'; }
    }
    if (!isset($_POST['app_name']) && isset($_POST['site_title'])) { $values['app_name'] = (string)$_POST['site_title']; }
    $revision = is_string($_POST['config_revision'] ?? null) ? $_POST['config_revision'] : '';
    if (!$errors) {
        try {
            $pdo->beginTransaction();
            requireLockedActorRole($pdo, (int)$currentUser['id'], 'admin');
            $lockedSettings = [];
            foreach ($pdo->query('SELECT setting_key, setting_value FROM settings FOR UPDATE')->fetchAll(PDO::FETCH_ASSOC) as $row) { $lockedSettings[$row['setting_key']] = (string)$row['setting_value']; }
            if (!hash_equals(appConfigurationRevision($lockedSettings), $revision)) { throw new RuntimeException('Настройки уже изменены другим администратором. Ваш ввод сохранён ниже. Откройте актуальные настройки в новой вкладке и сравните изменения.'); }
            $st = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            foreach ($validation['values'] as $key => $value) { $st->execute([$key, $value]); }
            $st->execute(['site_title', $validation['values']['app_name']]);
            logAction($currentUser['id'], 'UPDATE', 'settings', null, 'Обновлены организация, названия журналов и навигация');
            $pdo->commit();
            invalidateSettingsCache();
            $_SESSION['configuration_message'] = 'Настройки сохранены. Названия обновлены для всех пользователей этой установки.';
            header('Location: settings.php'); exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            invalidateSettingsCache();
            if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
        error_log('Configuration save: ' . $e->getMessage());
            $errors['_save'] = $e instanceof RuntimeException && !($e instanceof PDOException) ? $e->getMessage() : 'Не удалось сохранить настройки. Все изменения отменены.';
        }
    }
}
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title">Настройки организации</h2><p class="page-description">Название программы, журналы и меню для вашей компании.</p></div><div class="page-actions"><a class="btn btn-secondary" href="index.php">Администрирование</a></div></header>
<?php if ($message): ?><div class="alert alert-success" role="status"><?= h($message) ?></div><?php endif ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><p>Настройки не сохранены.</p><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach ?></ul></div><?php endif ?>
<form method="post" class="settings-form">
<?= csrfField() ?><input type="hidden" name="config_revision" value="<?= h($revision) ?>"><input type="hidden" name="navigation_present" value="1">
<section class="panel" aria-labelledby="organization-settings"><h3 class="section-heading" id="organization-settings">Организация и программа</h3><p class="page-description">Эти данные используются в интерфейсе и печатных представлениях. Контакты можно оставить пустыми.</p>
<div class="filter-row">
<?php foreach (['organization_name','app_name','support_email'] as $key): $spec=$registry[$key]; ?><div class="form-group"><label for="<?= h($key) ?>"><?= h($spec['label']) ?><?= $spec['min']?' *':'' ?></label><input class="form-control" type="<?= $key==='support_email'?'email':'text' ?>" id="<?= h($key) ?>" name="<?= h($key) ?>" value="<?= h($values[$key]) ?>" maxlength="<?= $spec['max'] ?>" <?= $spec['min']?'required':'' ?> <?= $key==='organization_name'?'autocomplete="organization"':'' ?>></div><?php endforeach ?>
</div><div class="filter-row">
<?php foreach (['organization_contacts','footer_text'] as $key): ?><div class="form-group"><label for="<?= h($key) ?>"><?= h($registry[$key]['label']) ?></label><textarea class="form-control" id="<?= h($key) ?>" name="<?= h($key) ?>" rows="3" maxlength="<?= $registry[$key]['max'] ?>"><?= h($values[$key]) ?></textarea></div><?php endforeach ?>
</div></section>
<section class="panel" aria-labelledby="journal-settings"><h3 class="section-heading" id="journal-settings">Названия журналов</h3><p class="page-description">Меняются заголовки форм, списков, архива и печати. Документы, номера и адреса разделов сохраняются.</p><div class="filter-row">
<?php foreach (appJournalDefaults() as $key=>$default): $field='journal_label_'.$key; ?><div class="form-group"><label for="<?= h($field) ?>"><?= h($default) ?></label><input class="form-control" type="text" id="<?= h($field) ?>" name="<?= h($field) ?>" value="<?= h($values[$field]) ?>" maxlength="80" required></div><?php endforeach ?>
</div></section>
<section class="panel" aria-labelledby="navigation-settings"><h3 class="section-heading" id="navigation-settings">Меню и порядок разделов</h3><p class="page-description" id="navigation-help">Меньшее число — выше в меню. Пустая подпись использует название раздела. Скрытие убирает только ссылку из меню и не меняет права доступа; раздел остаётся доступен по своему адресу. Администрирование доступно только администраторам.</p>
<div class="table-scroll"><table aria-describedby="navigation-help"><thead><tr><th scope="col">Раздел</th><th scope="col">Подпись меню</th><th scope="col">Порядок</th><th scope="col">Показывать</th></tr></thead><tbody>
<?php foreach (appNavigation() as $item): $key=$item['key']; $default=isset(appJournalDefaults()[$key])?getJournalLabel($key):appNavigationRegistry()[$key]['default']; ?>
<tr><th scope="row"><?= h($default) ?></th><td><label class="sr-only" for="nav_label_<?= h($key) ?>">Подпись меню: <?= h($default) ?></label><input class="form-control" id="nav_label_<?= h($key) ?>" name="nav_label_<?= h($key) ?>" value="<?= h($values['nav_label_'.$key]) ?>" maxlength="80" placeholder="<?= h($default) ?>"></td><td><label class="sr-only" for="nav_order_<?= h($key) ?>">Порядок: <?= h($default) ?></label><input class="form-control" id="nav_order_<?= h($key) ?>" name="nav_order_<?= h($key) ?>" type="number" min="0" max="999" value="<?= h($values['nav_order_'.$key]) ?>" required></td><td><label for="nav_enabled_<?= h($key) ?>"><input id="nav_enabled_<?= h($key) ?>" name="nav_enabled_<?= h($key) ?>" type="checkbox" value="1" <?= $values['nav_enabled_'.$key]==='1'?'checked':'' ?>> Показывать</label></td></tr>
<?php endforeach ?>
</tbody></table></div></section>
<section class="panel" aria-labelledby="display-settings"><h3 class="section-heading" id="display-settings">Отображение списков</h3><div class="form-group"><label for="pagination_limit">Записей на странице</label><input class="form-control" type="number" id="pagination_limit" name="pagination_limit" value="<?= h($values['pagination_limit']) ?>" min="1" max="1000" required><p class="page-description">От 1 до 1000. Для удобной работы обычно достаточно 50–200 записей.</p></div></section>
<div class="page-actions"><button class="btn" type="submit">Сохранить настройки</button><a class="btn btn-secondary" href="settings.php">Отменить изменения</a></div>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>
