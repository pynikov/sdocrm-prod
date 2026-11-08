<?php
/** Explicit, non-destructive provisioning of a NEW synthetic public demo database. */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/includes/attribution.php';
SdoAttribution::bootstrap();
require_once dirname(__DIR__) . '/includes/demo.php';
$options = getopt('', ['database:', 'confirm-fresh-demo:']);
$createdFiles = []; $locked = false; $exitStatus = 0; $commitStarted = false; $rolledBack = false;
try {
    $root = dirname(__DIR__);
    $expected = (string)($options['database'] ?? '');
    if (!sdoDemoAllowedDatabase($expected) || !hash_equals($expected, (string)($options['confirm-fresh-demo'] ?? ''))) {
        throw new RuntimeException('Use --database=sdocrm_public_demo_NAME --confirm-fresh-demo=the_same_database.');
    }
    if (!is_file($root . '/config/database.php')) { throw new RuntimeException('Configure the dedicated synthetic database first.'); }
    require $root . '/config/database.php';
    if (!sdoPublicDemo() || !hash_equals($expected, sdoDemoDatabase()) || !hash_equals($expected, (string)$pdo->query('SELECT DATABASE()')->fetchColumn())) {
        throw new RuntimeException('Explicit public-demo flags and database confirmation must match the connection.');
    }
    $lockName = 'sdo.demo.seed.' . hash('sha256', $expected);
    $lockName = substr($lockName, 0, 64);
    $stmt = $pdo->prepare('SELECT GET_LOCK(?,0)'); $stmt->execute([$lockName]);
    if ((int)$stmt->fetchColumn() !== 1) { throw new RuntimeException('Another demo initializer is running.'); }
    $locked = true;
    if ($pdo->query('SHOW FULL TABLES')->fetchAll(PDO::FETCH_COLUMN)) {
        throw new RuntimeException('Demo provisioning requires an empty dedicated database. Existing tables/data were not changed.');
    }
    $storage = defined('SDO_STORAGE_DIR') ? realpath(SDO_STORAGE_DIR) : false;
    if (!$storage || !is_dir($storage . '/uploads') || (glob($storage . '/uploads/*') ?: [])) {
        throw new RuntimeException('A separate empty private uploads directory is required.');
    }
    $schema = file_get_contents($root . '/migrations/schema.sql');
    if ($schema === false) { throw new RuntimeException('Bundled schema is unavailable.'); }
    $pdo->exec($schema);
    require_once $root . '/includes/app_config.php';
    require_once $root . '/includes/demo_seed.php';
    $pdo->beginTransaction();
    $user = $pdo->prepare('INSERT INTO users(username,name,role,password) VALUES(?,?,?,?)');
    $adminId = 0;
    foreach (sdoDemoAccounts() as $role=>$account) {
        $user->execute([$account['username'], $account['label'] . ' (демонстрация)', $role, password_hash('Demo-ReadOnly-2026!', PASSWORD_BCRYPT)]);
        if ($role === 'admin') { $adminId = (int)$pdo->lastInsertId(); }
    }
    $settings = $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?)');
    foreach (appConfigurationRegistry() as $key=>$spec) {
        $value = $key === 'organization_name' ? 'Учебная компания «Меридиан»' : ($key === 'app_name' ? 'SDOCRM' : $spec['default']);
        $settings->execute([$key,$value]);
    }
    foreach (['site_title'=>'SDOCRM','schema_version'=>'universal-1','universal_migration_v1'=>'1'] as $key=>$value) { $settings->execute([$key,$value]); }
    $status = $pdo->prepare('INSERT INTO statuses(name,color,is_completed) VALUES(?,?,?)');
    foreach ([['Новый','#64748b',0],['В работе','#2563eb',0],['На согласовании','#c2410c',0],['Завершено','#15803d',1],['Отменено','#6b7280',1]] as $row) { $status->execute($row); }
    $summary = sdoSeedDemoData($pdo,$adminId,$root,$storage);
    $createdFiles = $summary['created_files'] ?? [];
    // Publish the marker last and atomically with every synthetic row.
    foreach (['demo_dataset_marker'=>'sdocrm-public-demo-v1','demo_synthetic_only'=>'1'] as $key=>$value) { $settings->execute([$key,$value]); }
    $commitStarted = true;
    $pdo->commit();
    echo json_encode(['status'=>'synthetic_demo_created','database'=>$expected,'summary'=>array_diff_key($summary,['created_files'=>true])], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) . PHP_EOL;
    echo "Switch the web connection to a SELECT-only database account before making the site public.\n";
} catch (Throwable $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        try { $pdo->rollBack(); $rolledBack = true; } catch (Throwable $rollbackError) { error_log('SDO demo rollback outcome unknown.'); }
    }
    // A failed COMMIT may have reached MySQL. Retain files until an operator verifies the outcome.
    if (!$commitStarted && $rolledBack) { foreach ($createdFiles as $file) {
        if (is_string($file) && isset($storage) && str_starts_with($file, $storage . '/uploads/') && is_file($file) && !is_link($file)) { unlink($file); }
    } }
    if ($commitStarted) { fwrite(STDERR, 'Commit outcome must be verified before retrying. Synthetic files were retained.' . PHP_EOL); }
    fwrite(STDERR, ($error instanceof PDOException ? 'Demo initialization failed; inspect the private database log.' : $error->getMessage()) . PHP_EOL);
    $exitStatus = 1;
} finally {
    if ($locked && isset($pdo)) { try { $stmt=$pdo->prepare('SELECT RELEASE_LOCK(?)');$stmt->execute([$lockName]); } catch (Throwable $ignored) {} }
}
exit($exitStatus);
