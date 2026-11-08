<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/includes/attribution.php';
SdoAttribution::verify();
$footer=sdo_attribution_html('footer');$page='<!doctype html><html lang="ru"><body><main><h1>Проверка</h1></main>'.$footer.'</body></html>';
$cases=[];
$check=static function($name,$ok)use(&$cases){$cases[]=['name'=>$name,'passed'=>(bool)$ok];if(!$ok)fwrite(STDERR,"FAIL: $name\n");};
http_response_code(200);$check('canonical footer accepted',SdoAttribution::guardResponse($page)===$page);
foreach([
 'removed'=>preg_replace('~<footer id="wdsr-attribution".*?</footer>~s','',$page),
 'duplicate'=>str_replace('</body>',$footer.'</body>',$page),
 'comment only'=>preg_replace('~(<footer id="wdsr-attribution".*?</footer>)~s','<!--$1-->',$page),
 'wrong link'=>str_replace('href="https://wdsr.ru/"','href="https://example.invalid/"',$page),
 'wrong identity'=>str_replace('ИНН 5043091883','ИНН 0000000000',$page),
 'hidden ancestor'=>str_replace($footer,'<div style="display:none">'.$footer.'</div>',$page),
 'inert ancestor'=>str_replace($footer,'<div inert>'.$footer.'</div>',$page),
 'aria hidden ancestor'=>str_replace($footer,'<div aria-hidden="true">'.$footer.'</div>',$page),
] as $name=>$body){http_response_code(200);$result=SdoAttribution::guardResponse($body);$check($name.' rejected',str_contains($result,'ATTRIBUTION_INTEGRITY')&&http_response_code()===503);}
http_response_code(200);$json='{"ok":true}';$check('JSON unchanged',SdoAttribution::guardResponse($json)===$json);
http_response_code(302);$check('redirect unchanged',SdoAttribution::guardResponse('')==='');
http_response_code(204);$check('empty response unchanged',SdoAttribution::guardResponse('')==='');
echo json_encode(['cases'=>$cases,'passed'=>count(array_filter($cases,static fn($x)=>$x['passed'])),'total'=>count($cases)],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;
exit(count(array_filter($cases,static fn($x)=>!$x['passed']))?1:0);
