<?php
/** Public hosting release; configured only on a synthetic read-only demo deployment. */
require_once __DIR__.'/db.php';
if(!function_exists('sdoPublicDemo')||!sdoPublicDemo())requestError(404,'Страница не найдена.');
if(!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)){header('Allow: GET, HEAD');requestError(405,'Метод не поддерживается.');}
$release=defined('SDO_RELEASE_ZIP')?(string)SDO_RELEASE_ZIP:(string)(getenv('SDO_RELEASE_ZIP')?:'');
$expected=defined('SDO_RELEASE_SHA256')?(string)SDO_RELEASE_SHA256:(string)(getenv('SDO_RELEASE_SHA256')?:'');
$info=$release!==''?@lstat($release):false;$path=$release!==''?realpath($release):false;$web=realpath(__DIR__);
if(!$info||!$path||!$web||($info['mode']&0170000)!==0100000||$info['nlink']!==1||$info['size']<1||$info['size']>67108864||is_link($release)||$path===$web||str_starts_with($path.DIRECTORY_SEPARATOR,$web.DIRECTORY_SEPARATOR)||!preg_match('/^SDOCRM-[0-9]+\.[0-9]+\.[0-9]+-hosting\.zip$/D',basename($path))||!preg_match('/^[a-f0-9]{64}$/D',$expected))requestError(503,'Архив выпуска временно недоступен. Повторите позже.');
$handle=@fopen($path,'rb');if(!$handle)requestError(503,'Архив выпуска временно недоступен.');
try{
    $opened=fstat($handle);if(!$opened||$opened['dev']!==$info['dev']||$opened['ino']!==$info['ino']||$opened['size']!==$info['size'])throw new RuntimeException('Release changed');
    $hash=hash_init('sha256');hash_update_stream($hash,$handle);$after=fstat($handle);
    if(!hash_equals($expected,hash_final($hash))||!$after||$after['size']!==$info['size']||$after['mtime']!==$info['mtime'])throw new RuntimeException('Release integrity');
    rewind($handle);
}catch(Throwable $error){fclose($handle);error_log('SDOCRM release integrity check failed');requestError(503,'Архив выпуска временно недоступен.');}
if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
while(ob_get_level())ob_end_clean();
header('Content-Type: application/zip');header('Content-Disposition: attachment; filename="'.basename($path).'"');header('Content-Length: '.(string)$info['size']);header('X-Content-Type-Options: nosniff');header('Cache-Control: private, no-store');header('X-Release-SHA256: '.$expected);
if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')fpassthru($handle);
fclose($handle);exit;
