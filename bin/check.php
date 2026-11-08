<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/includes/attribution.php';
SdoAttribution::bootstrap();
$checks = ['php_sapi'=>PHP_SAPI, 'runtime_max_file_uploads'=>(int)ini_get('max_file_uploads'), 'runtime_upload_max_filesize'=>ini_get('upload_max_filesize'), 'runtime_post_max_size'=>ini_get('post_max_size'), 'web_pool_note'=>'Verify max_file_uploads >= 30 and upload/post limits in the actual web pool; CLI settings may differ.', 'php_version'=>PHP_VERSION, 'php_supported'=>PHP_VERSION_ID>=80300];
foreach (['pdo_mysql','mbstring','zip','fileinfo'] as $extension) $checks['extension_'.$extension] = extension_loaded($extension);
try {
    require dirname(__DIR__) . '/config/database.php';
    $checks['database_connected'] = true;
    $checks['database_version'] = $pdo->query('SELECT VERSION()')->fetchColumn();
    $checks['php_timezone'] = date_default_timezone_get();
    $checks['database_session_timezone'] = $pdo->query('SELECT @@session.time_zone')->fetchColumn();
    $expected=['users','settings','statuses','responsibles','counterparties','login_log','audit_log','calendar_tasks','record_locks','saved_filters','attachments','appeals','incoming','incoming_dtszn','internal_docs','outgoing','correspondence','orders','appeals_archive','incoming_archive','incoming_dtszn_archive','internal_docs_archive','outgoing_archive','correspondence_archive','orders_archive'];
    $actual=$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $checks['missing_tables']=array_values(array_diff($expected,$actual));
    $st=$pdo->query("SHOW COLUMNS FROM statuses LIKE 'is_completed'");
    $checks['completed_status_migration']=(bool)$st->fetch();
    foreach (['uploads'=>UPLOAD_DIR,'backups'=>defined('BACKUP_DIR')?BACKUP_DIR:dirname(__DIR__).'/backups','logs'=>defined('SDO_LOG_DIR')?SDO_LOG_DIR:dirname(__DIR__).'/logs'] as $key=>$directory) $checks[$key.'_writable']=is_dir($directory)&&is_writable($directory);
} catch (Throwable $error) {
    $checks['database_connected']=false;
    $checks['error']='Configuration or database check failed; inspect the private PHP log.';
    error_log('SDO diagnostic failure: '.($error instanceof PDOException?$error->getCode():$error->getMessage()));
}
$success=empty($checks['missing_tables'])&&empty($checks['error']);
foreach($checks as $value) if($value===false)$success=false;
$checks['success']=$success;
echo json_encode($checks,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;
exit($success?0:1);
