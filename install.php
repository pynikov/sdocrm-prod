<?php
declare(strict_types=1);
ini_set('display_errors','0');
ini_set('log_errors','1');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
if (PHP_VERSION_ID < 80300 || !extension_loaded('openssl') || !extension_loaded('dom')) {
    http_response_code(503);
    echo '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Установка — Документооборот</title><body style="font:18px system-ui;max-width:680px;margin:10vh auto;padding:24px"><h1>Документооборот</h1><h2>Подготовьте PHP на хостинге</h2><p>Установщику нужны PHP 8.3 или новее и расширения OpenSSL и DOM. Выберите подходящую версию PHP и включите расширения в панели хостинга, затем обновите страницу.</p></body></html>';
    exit;
}
require_once __DIR__.'/includes/attribution.php';
SdoAttribution::bootstrap();
require_once __DIR__.'/includes/installer.php';
require_once __DIR__.'/includes/installer_view.php';
$installer=new SdoInstaller(__DIR__);
$model=$installer->handleRequest();
if(!empty($model['redirect'])){header('Location: install.php',true,303);exit;}
renderSdoInstaller($model);
