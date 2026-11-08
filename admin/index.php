<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
ensureRole('admin');
$PAGE_TITLE = getMenuLabel('admin');
$stats = [];
foreach (['users','counterparties','responsibles','statuses'] as $table) {
    $stats[$table] = (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}
$stats['recent_actions'] = (int)$pdo->query('SELECT COUNT(*) FROM audit_log WHERE created_at>=DATE_SUB(NOW(), INTERVAL 24 HOUR)')->fetchColumn();
$stats['active_users'] = (int)$pdo->query('SELECT COUNT(DISTINCT user_id) FROM login_log WHERE login_time>=DATE_SUB(NOW(), INTERVAL 7 DAY) AND success=1')->fetchColumn();
$cards = [
    ['url'=>'settings.php','title'=>'Организация и интерфейс','description'=>'Название программы и компании, контакты, названия журналов, меню и порядок разделов.','value'=>organizationName(),'stat'=>'Текущая организация','action'=>'Настроить'],
    ['url'=>'users.php','title'=>'Пользователи и роли','description'=>'Учётные записи сотрудников, права доступа и восстановление паролей.','value'=>$stats['users'],'stat'=>'Пользователей','action'=>'Управлять доступом'],
    ['url'=>'statuses.php','title'=>'Статусы документов','description'=>'Названия, цвета и отметка завершения для контроля исполнения.','value'=>$stats['statuses'],'stat'=>'Статусов','action'=>'Открыть статусы'],
    ['url'=>'counterparties.php','title'=>'Контрагенты','description'=>'Организации, контакты и реквизиты участников переписки.','value'=>$stats['counterparties'],'stat'=>'Контрагентов','action'=>'Открыть справочник'],
    ['url'=>'responsibles.php','title'=>'Исполнители','description'=>'Сотрудники и ответственные за исполнение документов.','value'=>$stats['responsibles'],'stat'=>'Исполнителей','action'=>'Открыть справочник'],
    ['url'=>'backup.php','title'=>'Резервное копирование','description'=>'Создание и скачивание архива базы данных, программы и вложений.','value'=>'Данные и файлы','stat'=>'Полная копия установки','action'=>'Создать копию'],
    ['url'=>'audit_log.php','title'=>'Журнал действий','description'=>'История изменений документов, настроек и доступа пользователей.','value'=>$stats['recent_actions'],'stat'=>'Действий за 24 часа','action'=>'Посмотреть историю'],
];
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title"><?= h(getMenuLabel('admin')) ?></h2><p class="page-description">Настройки и управление установкой <?= h(appTitle()) ?> для <?= h(organizationName()) ?>.</p></div><div class="page-actions"><a class="btn btn-secondary" href="../index.php">Рабочий стол</a><a class="btn" href="settings.php">Настроить программу</a></div></header>
<section class="panel" aria-labelledby="admin-overview"><h3 class="section-heading" id="admin-overview">Ваша организация</h3><p><?= h(organizationName()) ?> · <?= h(appTitle()) ?></p><p class="page-description">За последние семь дней входили <?= $stats['active_users'] ?> пользователей. Каждая компания работает в собственной установке со своей базой данных.</p></section>
<div class="admin-grid">
<?php foreach ($cards as $card): ?><section class="admin-card"><header class="admin-card-header"><h3 class="admin-card-title"><?= h($card['title']) ?></h3><p class="admin-card-description"><?= h($card['description']) ?></p></header><div class="admin-card-stats"><strong class="stat-number"><?= h((string)$card['value']) ?></strong><span><?= h($card['stat']) ?></span></div><a class="btn btn-secondary admin-card-action" href="<?= h($card['url']) ?>"><?= h($card['action']) ?></a></section><?php endforeach ?>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
