<?php
/** Per-request settings cache. No runtime schema changes and no cross-company shared cache. */
function &settingsRequestCache() {
    static $cache = null;
    return $cache;
}
function invalidateSettingsCache(): void {
    $cache =& settingsRequestCache();
    $cache = null;
}
function getAllSettings(): array {
    global $pdo;
    $cache =& settingsRequestCache();
    if ($cache !== null) { return $cache; }
    $cache = [];
    try {
        foreach ($pdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $cache[(string)$row['setting_key']] = (string)$row['setting_value'];
        }
    } catch (Throwable $e) { error_log('Settings unavailable: ' . $e->getMessage()); }
    return $cache;
}
function getSetting($key, $default = null) {
    $settings = getAllSettings();
    return array_key_exists($key, $settings) ? $settings[$key] : $default;
}
function setSetting($key, $value): bool {
    global $pdo;
    try {
        $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        $stmt->execute([(string)$key, (string)$value]);
        invalidateSettingsCache();
        return true;
    } catch (Throwable $e) {
        invalidateSettingsCache();
        error_log('Setting save failed: ' . $e->getMessage());
        return false;
    }
}
