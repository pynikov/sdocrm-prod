<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/includes/attribution.php';
SdoAttribution::bootstrap();
$installationDbLock = null;
$installationExitCode = 0;
try {
    foreach (['pdo_mysql','mbstring','zip','fileinfo'] as $extension) if (!extension_loaded($extension)) throw new RuntimeException('Required PHP extension: ' . $extension);
    if (PHP_VERSION_ID < 80300) throw new RuntimeException('PHP 8.3 or newer is required.');
    $options = getopt('', ['admin-login:', 'admin-name:', 'organization:', 'password-file:']);
    $username = trim((string)($options['admin-login'] ?? 'admin'));
    $name = trim((string)($options['admin-name'] ?? 'Администратор'));
    $organization = trim((string)($options['organization'] ?? 'Организация'));
    if (!preg_match('/^[\p{L}\p{N}_.@-]{1,50}$/uD', $username) || $name === '' || mb_strlen($name)>100 || $organization==='' || mb_strlen($organization)>120) throw new RuntimeException('Invalid administrator or organization name.');
    $passwordFile = $options['password-file'] ?? '';
    if ($passwordFile !== '') {
        if (!is_file($passwordFile) || !is_readable($passwordFile) || filesize($passwordFile)>512) throw new RuntimeException('Password file unavailable.');
        if (DIRECTORY_SEPARATOR === '/' && (fileperms($passwordFile) & 0077)) throw new RuntimeException('Password file must have mode 0600.');
        $password = rtrim(file_get_contents($passwordFile), "\r\n");
    } else $password = (string)(getenv('SDO_ADMIN_PASSWORD') ?: '');
    if (strlen($password)<12 || strlen($password)>72) throw new RuntimeException('Provide a 12–72 byte administrator password through --password-file or SDO_ADMIN_PASSWORD.');
    $config = dirname(__DIR__) . '/config/database.php';
    if (!is_file($config)) throw new RuntimeException('Copy and configure config/database.example.php first.');
    require $config;
    $installationDbLock = 'sdo.install.' . substr(hash('sha256', (string)$pdo->query('SELECT DATABASE()')->fetchColumn()), 0, 40);
    $lockStatement = $pdo->prepare('SELECT GET_LOCK(?,0)');
    $lockStatement->execute([$installationDbLock]);
    if ((int)$lockStatement->fetchColumn() !== 1) throw new RuntimeException('Another installer is using this database. No data were changed.');
    $tables = $pdo->query('SHOW FULL TABLES')->fetchAll(PDO::FETCH_COLUMN);
    if ($tables) throw new RuntimeException('Installation requires an empty dedicated database. Existing data will not be overwritten.');
    $schema = file_get_contents(dirname(__DIR__) . '/migrations/schema.sql');
    if ($schema === false) throw new RuntimeException('Schema file unavailable.');
    // This is a bundled, immutable schema; no user input is interpreted as SQL.
    $pdo->exec($schema);
    require dirname(__DIR__) . '/includes/app_config.php';
    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO users(username,name,role,password) VALUES(?,?,?,?)')->execute([$username,$name,'admin',password_hash($password,PASSWORD_BCRYPT)]);
        $insert = $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?)');
        foreach (appConfigurationRegistry() as $key=>$spec) $insert->execute([$key,$key==='organization_name'?$organization:$spec['default']]);
        foreach (['site_title'=>'Документооборот','schema_version'=>'universal-1','universal_migration_v1'=>'1'] as $key=>$value) $insert->execute([$key,$value]);
        $status = $pdo->prepare('INSERT INTO statuses(name,color,is_completed) VALUES(?,?,?)');
        foreach ([['Новый','#64748b',0],['В работе','#2563eb',0],['Завершено','#15803d',1],['Отменено','#6b7280',1]] as $row) $status->execute($row);
        $pdo->commit();
    } catch (Throwable $error) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $error; }
    unset($password);
    echo "Installation complete.\nOrganization: $organization\nAdministrator: $username\nURL: $BASE_URL\nConfigure journals, navigation and contacts in Administration → Settings.\n";
} catch (Throwable $error) {
    // Passwords and connection strings are never printed.
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
    $safe = $error instanceof PDOException ? 'Database initialization failed; consult the private PHP log.' : $error->getMessage();
    fwrite(STDERR, $safe . PHP_EOL);
    error_log('SDO installer: ' . ($error instanceof PDOException ? $error->getCode() : $safe));
    $installationExitCode = 1;
} finally {
    if ($installationDbLock !== null && isset($pdo) && $pdo instanceof PDO) {
        try { $pdo->prepare('SELECT RELEASE_LOCK(?)')->execute([$installationDbLock]); } catch (Throwable $ignored) {}
    }
}
if ($installationExitCode !== 0) exit($installationExitCode);
