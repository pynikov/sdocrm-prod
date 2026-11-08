<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/includes/attribution.php';
SdoAttribution::bootstrap();
try {
    $config = dirname(__DIR__) . '/config/database.php';
    if (!is_file($config)) throw new RuntimeException('Configure config/database.php first.');
    require $config;
    require dirname(__DIR__) . '/migrations/universal.php';
    $changes = migrateUniversalInstallation($pdo);
    echo $changes ? implode(PHP_EOL, $changes) . PHP_EOL : 'Schema is already current.' . PHP_EOL;
} catch (Throwable $error) {
    error_log('SDO migration failed: ' . $error->getMessage());
    fwrite(STDERR, "Migration failed. Check the private PHP error log. Do not enable the new release until this succeeds.\n");
    exit(1);
}
