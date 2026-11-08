<?php
/** Display configuration for one independently installed organization. Never stores routes or SQL identifiers from input. */
require_once __DIR__ . '/settings.php';
function appJournalDefaults(): array {
    return [
        'appeals' => 'Обращения',
        'incoming' => 'Входящие документы',
        'incoming_dtszn' => 'Дополнительные входящие',
        'outgoing' => 'Исходящие документы',
        'internal' => 'Внутренние документы',
        'correspondence' => 'Переписка',
        'orders' => 'Приказы',
    ];
}
function appNavigationRegistry(): array {
    static $cached = null;
    if ($cached !== null) { return $cached; }
    $entries = ['home' => ['url'=>'/index.php', 'default'=>'Главная', 'required_role'=>null]];
    foreach (appJournalDefaults() as $key => $label) {
        $entries[$key] = ['url'=>'/journals/' . $key . '_list.php', 'default'=>$label, 'required_role'=>null];
    }
    $entries['archive'] = ['url'=>'/archive.php', 'default'=>'Архив', 'required_role'=>null];
    $entries['admin'] = ['url'=>'/admin/index.php', 'default'=>'Администрирование', 'required_role'=>'admin'];
    return $cached = $entries;
}
function appConfigurationRegistry(): array {
    static $cached = null;
    if ($cached !== null) { return $cached; }
    $registry = [
        'organization_name' => ['default'=>'Организация', 'type'=>'text', 'min'=>1, 'max'=>120, 'label'=>'Название организации'],
        'app_name' => ['default'=>'Документооборот', 'type'=>'text', 'min'=>1, 'max'=>120, 'label'=>'Название программы'],
        'support_email' => ['default'=>'', 'type'=>'email', 'min'=>0, 'max'=>254, 'label'=>'Email поддержки'],
        'organization_contacts' => ['default'=>'', 'type'=>'multiline', 'min'=>0, 'max'=>2000, 'label'=>'Контакты организации'],
        'footer_text' => ['default'=>'', 'type'=>'multiline', 'min'=>0, 'max'=>500, 'label'=>'Текст внизу страницы'],
        'pagination_limit' => ['default'=>'100', 'type'=>'integer', 'min'=>1, 'max'=>1000, 'label'=>'Записей на странице'],
    ];
    foreach (appJournalDefaults() as $key => $label) {
        $registry['journal_label_' . $key] = ['default'=>$label, 'type'=>'text', 'min'=>1, 'max'=>80, 'label'=>'Название журнала «' . $label . '»'];
    }
    foreach (array_keys(appNavigationRegistry()) as $index => $key) {
        $registry['nav_label_' . $key] = ['default'=>'', 'type'=>'text', 'min'=>0, 'max'=>80, 'label'=>'Подпись пункта меню'];
        $registry['nav_order_' . $key] = ['default'=>(string)(($index + 1) * 10), 'type'=>'integer', 'min'=>0, 'max'=>999, 'label'=>'Порядок пункта меню'];
        $registry['nav_enabled_' . $key] = ['default'=>'1', 'type'=>'boolean', 'min'=>0, 'max'=>1, 'label'=>'Видимость в меню'];
    }
    return $cached = $registry;
}
function validateAppConfigurationValue(string $key, $value): string {
    $registry = appConfigurationRegistry();
    if (!isset($registry[$key]) || !is_scalar($value)) { throw new InvalidArgumentException('Неизвестная настройка или неверный тип значения.'); }
    $spec = $registry[$key];
    $value = trim((string)$value);
    if (!mb_check_encoding($value, 'UTF-8')) { throw new InvalidArgumentException($spec['label'] . ': некорректная кодировка.'); }
    if ($spec['type'] === 'integer') {
        if (!preg_match('/^\d{1,4}$/D', $value) || (int)$value < $spec['min'] || (int)$value > $spec['max']) { throw new InvalidArgumentException($spec['label'] . ': число от ' . $spec['min'] . ' до ' . $spec['max'] . '.'); }
        return (string)(int)$value;
    }
    if ($spec['type'] === 'boolean') {
        if (!in_array($value, ['0','1'], true)) { throw new InvalidArgumentException($spec['label'] . ': выберите допустимое значение.'); }
        return $value;
    }
    if (mb_strlen($value, 'UTF-8') < $spec['min'] || mb_strlen($value, 'UTF-8') > $spec['max']) {
        throw new InvalidArgumentException($spec['label'] . ': от ' . $spec['min'] . ' до ' . $spec['max'] . ' символов.');
    }
    $controlPattern = $spec['type'] === 'multiline' ? '/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/' : '/[\x00-\x1f\x7f]/';
    if (preg_match($controlPattern, $value)) { throw new InvalidArgumentException($spec['label'] . ': управляющие символы недопустимы.'); }
    if ($spec['type'] === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) { throw new InvalidArgumentException('Укажите корректный email поддержки или оставьте поле пустым.'); }
    return $value;
}
function appSetting(string $key, $default = null) {
    if ($key === 'site_title') { $key = 'app_name'; }
    $registry = appConfigurationRegistry();
    if (!isset($registry[$key])) { return $default; }
    $settings = getAllSettings();
    $fallback = $default ?? $registry[$key]['default'];
    $value = $settings[$key] ?? ($key === 'app_name' ? ($settings['site_title'] ?? $fallback) : $fallback);
    try { return validateAppConfigurationValue($key, $value); }
    catch (InvalidArgumentException $e) { return $fallback; }
}
function getJournalLabel(string $key): string {
    $defaults = appJournalDefaults();
    return isset($defaults[$key]) ? (string)appSetting('journal_label_' . $key) : 'Журнал';
}
function getMenuLabel(string $key): string {
    $registry = appNavigationRegistry();
    if (!isset($registry[$key])) { return 'Раздел'; }
    $custom = (string)appSetting('nav_label_' . $key);
    return $custom !== '' ? $custom : (isset(appJournalDefaults()[$key]) ? getJournalLabel($key) : $registry[$key]['default']);
}
function appNavigation(): array {
    $entries = [];
    foreach (appNavigationRegistry() as $key => $spec) {
        $entries[] = ['key'=>$key, 'url'=>$spec['url'], 'label'=>getMenuLabel($key), 'enabled'=>appSetting('nav_enabled_' . $key) === '1', 'order'=>(int)appSetting('nav_order_' . $key), 'required_role'=>$spec['required_role']];
    }
    $original = array_flip(array_keys(appNavigationRegistry()));
    usort($entries, static fn($a,$b) => ($a['order'] <=> $b['order']) ?: ($original[$a['key']] <=> $original[$b['key']]));
    return $entries;
}
function appTitle(): string { return (string)appSetting('app_name'); }
function organizationName(): string { return (string)appSetting('organization_name'); }
/** Validate a complete settings form without writing anything. Flat names also work with the global scalar-only request guard. */
function validateAppConfiguration(array $input): array {
    if (!array_key_exists('app_name', $input) && isset($input['site_title'])) { $input['app_name'] = $input['site_title']; }
    $values = []; $errors = [];
    foreach (appConfigurationRegistry() as $key => $spec) {
        $value = $input[$key] ?? ($spec['type'] === 'boolean' && ($input['navigation_present'] ?? '') === '1' ? '0' : appSetting($key));
        try { $values[$key] = validateAppConfigurationValue($key, $value); }
        catch (InvalidArgumentException $e) { $errors[$key] = $e->getMessage(); }
    }
    return ['values'=>$values, 'errors'=>$errors];
}

/** Revision covers only this registry and its legacy title alias, never unrelated extension settings. */
function appConfigurationRevision(?array $settings = null): string {
    $settings = $settings ?? getAllSettings();
    $values = [];
    foreach (array_merge(array_keys(appConfigurationRegistry()), ['site_title']) as $key) { $values[$key] = $settings[$key] ?? null; }
    ksort($values);
    return hash('sha256', json_encode($values, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
}
