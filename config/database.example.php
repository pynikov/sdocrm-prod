<?php
/** Copy to config/database.php. Credentials and storage belong outside the web root. */
require_once dirname(__DIR__) . '/includes/install_storage.php';
$installed = SdoInstallStorage::installedPrivateConfig(dirname(__DIR__));
$privatePath = getenv('SDO_LOCAL_CONFIG') ?: dirname(__DIR__, 2) . '/documents-private.php';
$local = $installed ?? (is_file($privatePath) ? require $privatePath : []);
if (!is_array($local)) throw new RuntimeException('Invalid private configuration.');
$read = static function (string $environment, string $key, $default = '') use ($local) {
    $value = getenv($environment);
    return $value !== false ? $value : ($local[$key] ?? $default);
};
$BASE_URL = rtrim((string)$read('SDO_APP_URL', 'url'), '/');
$url = parse_url($BASE_URL);
if (!$url || empty($url['host']) || !in_array($url['scheme'] ?? '', ['http', 'https'], true)
    || isset($url['user']) || isset($url['pass']) || isset($url['query']) || isset($url['fragment'])) {
    throw new RuntimeException('Configure a valid SDO_APP_URL.');
}
// Initial public distribution is tested on its own virtual host, at the domain root.
if (!empty($url['path']) && $url['path'] !== '/') throw new RuntimeException('Install on a dedicated virtual host at the domain root.');
if ($url['scheme'] !== 'https' && !in_array($url['host'], ['127.0.0.1', 'localhost', '::1'], true)) {
    throw new RuntimeException('HTTPS is required outside local development.');
}
$storage = rtrim((string)$read('SDO_STORAGE_DIR', 'storage_dir'), '/\\');
if ($storage === '' || (!str_starts_with($storage, '/') && !preg_match('/^[A-Za-z]:[\\\\\/]/', $storage))) {
    throw new RuntimeException('Configure an absolute private SDO_STORAGE_DIR.');
}
$appRoot = realpath(dirname(__DIR__));
foreach ([$storage, $storage . '/uploads', $storage . '/backups', $storage . '/logs'] as $directory) {
    if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) throw new RuntimeException('Private storage is not writable.');
}
$storage = realpath($storage);
if (!$storage) throw new RuntimeException('Private storage path cannot be resolved.');
if ($storage === $appRoot || str_starts_with($storage . DIRECTORY_SEPARATOR, $appRoot . DIRECTORY_SEPARATOR)) {
    throw new RuntimeException('Storage must be outside the application web root.');
}
foreach (['uploads','backups','logs'] as $child) {
    $resolved = realpath($storage . '/' . $child);
    if (!$resolved || is_link($storage . '/' . $child)
        || !str_starts_with($resolved . DIRECTORY_SEPARATOR, $storage . DIRECTORY_SEPARATOR)
        || str_starts_with($resolved . DIRECTORY_SEPARATOR, $appRoot . DIRECTORY_SEPARATOR)) {
        throw new RuntimeException('Private storage subdirectories must stay inside private storage.');
    }
}
define('SDO_STORAGE_DIR', $storage);
define('SDO_LOG_DIR', $storage . '/logs');
define('UPLOAD_DIR', $storage . '/uploads');
define('BACKUP_DIR', $storage . '/backups');
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', SDO_LOG_DIR . '/php_errors.log');
$timezone = (string)$read('SDO_TIMEZONE', 'timezone', 'Europe/Moscow');
if (!in_array($timezone, timezone_identifiers_list(), true)) throw new RuntimeException('Invalid timezone.');
date_default_timezone_set($timezone);
$dsn = (string)$read('SDO_DB_DSN', 'db_dsn');
$databaseUser = (string)$read('SDO_DB_USER', 'db_user');
$databasePassword = (string)$read('SDO_DB_PASSWORD', 'db_password');
if (!str_starts_with($dsn, 'mysql:') || $databaseUser === '') throw new RuntimeException('Configure MySQL connection settings.');
$pdo = new PDO($dsn, $databaseUser, $databasePassword, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
]);
// Keep NOW()/CURDATE() and PHP date validation in the same installation timezone.
// An explicit current offset works without MySQL timezone tables and follows DST per connection.
$pdo->exec('SET time_zone=' . $pdo->quote(date('P')));
$SYSTEM_NAME = 'Документооборот';
$SITE_TITLE = $SYSTEM_NAME;
$ALLOWED_FILE_TYPES = ['pdf','doc','docx','xls','xlsx','txt','jpg','jpeg','png','gif','zip','rar','odt','ods','rtf'];
$demoFlag = static function ($value): bool {
    if (in_array($value, [true, 1, '1'], true)) return true;
    if (in_array($value, [false, 0, '0', ''], true)) return false;
    throw new RuntimeException('Invalid demo configuration flag.');
};
define('SDO_DEMO_MODE', $demoFlag($read('SDO_DEMO_MODE', 'demo_mode', false)));
define('SDO_PUBLIC_DEMO', $demoFlag($read('SDO_PUBLIC_DEMO', 'public_demo', false)));
define('SDO_DEMO_DATABASE', (string)$read('SDO_DEMO_DATABASE', 'demo_database', ''));
define('SDO_RELEASE_ZIP', (string)$read('SDO_RELEASE_ZIP', 'release_zip', ''));
define('SDO_RELEASE_SHA256', (string)$read('SDO_RELEASE_SHA256', 'release_sha256', ''));
