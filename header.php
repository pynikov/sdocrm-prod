<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__.'/includes/icons.php';
function sdoAssetUrl(string $path): string {
    global $BASE_URL;
    $path=ltrim($path,'/');$file=__DIR__.'/'.$path;
    return rtrim((string)($BASE_URL??''),'/').'/'.$path.'?v='.rawurlencode(is_file($file)?(string)filemtime($file):'1');
}
function navItem(string $href,string $label,string $key=''): void {
    global $BASE_URL;
    $url=rtrim((string)($BASE_URL??''),'/').'/'.ltrim($href,'/');
    $path=parse_url($_SERVER['PHP_SELF']??'',PHP_URL_PATH);
    $target=parse_url($url,PHP_URL_PATH);
    $active=$path===$target;
    if(strpos($href,'/admin/index.php')!==false && strpos((string)$path,'/admin/')!==false)$active=true;
    if(preg_match('~journals/([^/]+)_list\.php~',$href,$match) && preg_match('~/'.preg_quote($match[1],'~').'_(?:list|form)\.php$~',(string)$path))$active=true;
    echo '<li'.($active?' class="active"':'').'><a href="'.h($url).'"'.($active?' aria-current="page"':'').'><span class="nav-icon">'.sdoIcon($key).'</span><span>'.h($label).'</span></a></li>';
}
$organizationLabel=appSetting('organization_name');
$productLabel=appSetting('app_name');
$navigation=appNavigation();
$demoMode=function_exists('sdoDemoMode')&&sdoDemoMode();
$publicDemo=function_exists('sdoPublicDemo')&&sdoPublicDemo();
?>
<!doctype html>
<html lang="ru"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($PAGE_TITLE)?h($PAGE_TITLE).' · ':'' ?><?= h($productLabel) ?></title>
<link rel="stylesheet" href="<?= h(sdoAssetUrl('style.css')) ?>">
<link rel="stylesheet" href="<?= h(sdoAssetUrl('css/calendar.css')) ?>">
<meta name="csrf-token" content="<?= h(csrfToken()) ?>"><meta name="app-base" content="<?= h(rtrim($BASE_URL??'','/')) ?>">
<script src="<?= h(sdoAssetUrl('script.js')) ?>" defer></script>
</head><body<?= !empty($isPrint)?' class="print-view"':'' ?><?= $demoMode?' data-demo-readonly="true"':'' ?>>
<a class="skip-link" href="#main-content">К содержанию</a>
<header class="app-header header">
    <?php if(!empty($currentUser)): ?><button type="button" id="menuToggle" class="menu-toggle" aria-label="Открыть навигацию" aria-expanded="false" aria-controls="navbar"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><?php endif; ?>
    <a class="app-brand" href="<?= h(rtrim($BASE_URL??'','/').'/index.php') ?>"><span class="brand-symbol" aria-hidden="true"><?= sdoIcon('internal') ?></span><span class="brand-copy"><span class="brand-title"><?= h($productLabel) ?></span><span class="brand-subtitle"><?= h($organizationLabel) ?></span></span></a>
    <?php if(!empty($currentUser)): ?><div class="user-info"><div class="user-details"><strong class="user-name"><?= h($currentUser['name']??'') ?></strong><?php if(mb_strtolower(trim((string)($currentUser['name']??'')))!==mb_strtolower(trim((string)($ROLE_NAMES[$currentUser['role']]??'')))): ?><span class="user-role"><?= h($ROLE_NAMES[$currentUser['role']]??'') ?></span><?php endif; ?></div><?php if(($currentUser['role']??null)==='admin'): ?><a class="btn btn-secondary" href="<?= h(rtrim($BASE_URL??'','/').'/admin/settings.php') ?>" aria-label="Настройки системы" title="Настройки системы"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 7h16M4 17h16"/><circle cx="9" cy="7" r="3" fill="white"/><circle cx="15" cy="17" r="3" fill="white"/></svg></a><?php endif; ?><form class="logout-form" method="post" action="<?= h(rtrim($BASE_URL??'','/').'/logout.php') ?>"><?= csrfField() ?><button type="submit" class="btn btn-secondary"><?= $demoMode?'Сменить роль':'Выйти' ?></button></form></div><?php endif; ?>
</header>
<button class="drawer-backdrop" id="navBackdrop" type="button" aria-label="Закрыть навигацию" tabindex="-1"></button>
<div class="app-shell">
<nav class="app-sidebar navbar" id="navbar" aria-label="Основная навигация">
<button type="button" class="drawer-close" id="menuClose">Закрыть</button>
<div class="nav-section-label">Рабочее пространство</div>
<ul id="main-menu">
<?php foreach($navigation as $item): if(empty($item['enabled']) || (($item['required_role']??null)==='admin' && ($currentUser['role']??null)!=='admin'))continue; navItem($item['url'],$item['label'],$item['key']); endforeach; ?>
</ul>
<div class="sidebar-meta"><p><?= h($organizationLabel) ?></p><?php if(appSetting('support_email')!==''): ?><a href="mailto:<?= h(appSetting('support_email')) ?>">Связаться с поддержкой</a><?php endif; ?></div>
</nav>
<div class="container" id="main-content" tabindex="-1">
<?php if($demoMode): ?><section class="demo-notice" aria-label="Режим демонстрации"><span class="demo-notice-icon"><?= sdoIcon('admin') ?></span><div><strong>Демонстрация · <?= h($ROLE_NAMES[$currentUser['role']??'observer']??'Наблюдатель') ?></strong><p data-demo-status>Учебные данные. Можно изучать разделы и формы; сохранение и удаление отключены.</p></div><?php if($publicDemo): ?><a class="btn btn-secondary demo-download-link" href="<?= h(rtrim($BASE_URL??'','/').'/download-release.php') ?>"><?= sdoIcon('incoming') ?>Скачать для своего хостинга</a><?php endif; ?></section><?php endif; ?>


