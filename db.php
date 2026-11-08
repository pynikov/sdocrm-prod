<?php
require_once __DIR__ . '/includes/security.php';
if (!file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/includes/installer.php';
    if (SdoInstaller::requiresSetup(__DIR__)) {
        if (isApiRequest()) { requestError(503, 'Необходимо установить приложение. Откройте /install.php.'); }
        header('Location: /install.php'); exit;
    }
    requestError(503, 'Конфигурация приложения недоступна. Обратитесь к администратору.');
}
try {
    require_once __DIR__ . '/config/database.php';
    if (!isset($pdo) || !($pdo instanceof PDO)) { throw new RuntimeException('Database connection was not initialized'); }
} catch (Throwable $e) {
    error_log('Database initialization failed: ' . $e->getMessage());
    requestError(503, 'База данных временно недоступна. Повторите попытку позже.');
}
sdoDemoGuardRequest($pdo);
require_once __DIR__ . '/includes/app_config.php';
$SITE_TITLE = appTitle();
$ORGANIZATION_NAME = organizationName();
$BASE_URL = $BASE_URL ?? '';
