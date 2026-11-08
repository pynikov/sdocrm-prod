<?php
require_once __DIR__ . '/auth.php';
ensureLoggedIn();
$PAGE_TITLE = getMenuLabel('home');
$defaultYear=(int)date('Y');
$currentYear=filter_var($_GET['year']??$defaultYear,FILTER_VALIDATE_INT,['options'=>['min_range'=>1901,'max_range'=>2155]]);
if($currentYear===false)requestError(422,'Выберите год от 1901 до 2155.');
$journals = [
    'appeals' => [getJournalLabel('appeals'), 'reg_date', 'applicant_info', 'appeals_list.php'],
    'incoming' => [getJournalLabel('incoming'), 'reg_date', 'content', 'incoming_list.php'],
    'incoming_dtszn' => [getJournalLabel('incoming_dtszn'), 'reg_date', 'content', 'incoming_dtszn_list.php'],
    'internal_docs' => [getJournalLabel('internal'), 'reg_date', 'content', 'internal_list.php'],
    'outgoing' => [getJournalLabel('outgoing'), 'reg_date', 'content', 'outgoing_list.php'],
    'correspondence' => [getJournalLabel('correspondence'), 'reg_date', 'content', 'correspondence_list.php'],
    'orders' => [getJournalLabel('orders'), 'order_date', 'subject', 'orders_list.php'],
];
$availableYears=[$defaultYear,$currentYear];$recordYears=[];$autoSelectedYear=false;
foreach(array_keys($journals) as $yearTable){
    try{foreach($pdo->query("SELECT DISTINCT year FROM `$yearTable` WHERE year BETWEEN 1901 AND 2155 ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN) as $year){$availableYears[]=(int)$year;$recordYears[]=(int)$year;}}
    catch(PDOException $e){error_log('Dashboard years unavailable: '.$yearTable);}
}
$availableYears=array_values(array_unique($availableYears));rsort($availableYears);
if(!isset($_GET['year']) && $recordYears && !in_array($defaultYear,$recordYears,true)){$currentYear=max($recordYears);$autoSelectedYear=true;}
$totals = []; $monthly = array_fill(1, 12, 0); $recent = []; $unavailable = [];
foreach ($journals as $table => [$label, $dateColumn, $descriptionColumn, $list]) {
    try {
        $stmt = $pdo->prepare("SELECT MONTH($dateColumn) AS month, COUNT(*) AS total FROM $table WHERE year=? GROUP BY MONTH($dateColumn)");
        $stmt->execute([$currentYear]);
        $totals[$table] = 0;
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $totals[$table] += (int)$row['total'];
            if ((int)$row['month'] >= 1 && (int)$row['month'] <= 12) $monthly[(int)$row['month']] += (int)$row['total'];
        }
        $stmt = $pdo->prepare("SELECT id, reg_no, year, $dateColumn AS doc_date, $descriptionColumn AS description, created_at FROM $table WHERE year=? ORDER BY created_at DESC, id DESC LIMIT 5");
        $stmt->execute([$currentYear]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $row['label'] = $label; $row['list'] = $list; $recent[] = $row;
        }
    } catch (PDOException $e) {
        $unavailable[] = $label;
        error_log('Dashboard query failed: ' . $table);
    }
}
usort($recent, static fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
$recent = array_slice($recent, 0, 12);
$months = ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл', 'Авг', 'Сен', 'Окт', 'Ноя', 'Дек'];
require_once __DIR__.'/includes/dashboard_insights.php';
$insights=getDashboardInsights($pdo);
$journalKeys=['internal_docs'=>'internal'];
$journalColors=['appeals'=>'#8c65cf','incoming'=>'#3f80d4','incoming_dtszn'=>'#21a3ad','internal_docs'=>'#d39a33','outgoing'=>'#32a077','correspondence'=>'#cf6c9a','orders'=>'#6973cc'];
$totalDocuments=array_sum($totals);$maxMonth=max(1,max($monthly));$linePoints=[];
foreach(array_values($monthly) as $index=>$count)$linePoints[]=[round(20+$index*520/11,2),round(150-$count/$maxMonth*115,2)];
$linePath=implode(' ',array_map(static fn($point,$index)=>($index?'L':'M').$point[0].' '.$point[1],$linePoints,array_keys($linePoints)));
$areaPath=$linePath.' L540 150 L20 150 Z';
require __DIR__.'/header.php';
?>
<div class="dashboard-container">
<header class="page-header dashboard-header"><div class="page-title-wrap"><span class="page-title-icon"><?= sdoIcon('home') ?></span><div><h2 class="page-title"><?= h(getMenuLabel('home')) ?></h2><p class="page-description">Всё, что важно для работы с документами<?php if($autoSelectedYear): ?> · последний год с записями<?php endif; ?></p></div></div><div class="page-actions"><form method="get"><label class="visually-hidden" for="dashboard-year">Год документов</label><select id="dashboard-year" name="year" aria-label="Год документов" onchange="this.form.requestSubmit()">
<?php foreach($availableYears as $year): ?><option value="<?= $year ?>" <?= $year===$currentYear?'selected':'' ?>><?= $year ?> год</option><?php endforeach; ?></select><noscript><button type="submit" class="btn btn-secondary">Показать</button></noscript></form><?php if(($currentUser['role']??'observer')!=='observer'): ?><a class="btn" href="<?= h($BASE_URL.'/journals/incoming_form.php') ?>"><?= sdoIcon('plus') ?><?= sdoDemoMode()?'Форма документа':'Новый документ' ?></a><?php endif; ?></div></header>
<?php if(($currentUser['role']??null)==='admin' && appSetting('organization_name')==='Организация'): ?><div class="setup-banner"><span class="setup-icon"><?= sdoIcon('company') ?></span><p><strong>Сделайте пространство своим.</strong> Укажите организацию и названия журналов.</p><a href="<?= h($BASE_URL.'/admin/settings.php') ?>">Настроить<?= sdoIcon('chevron') ?></a></div><?php endif; ?>
<?php if($unavailable): ?><div class="alert alert-error" role="alert">Не удалось получить данные: <?= h(implode(', ',$unavailable)) ?>. Обратитесь к администратору.</div><?php endif; ?>
<div class="stats-grid" aria-label="Документы по журналам">
<?php foreach($journals as $table=>[$label,$dateColumn,$descriptionColumn,$list]): $key=$journalKeys[$table]??$table;$count=$totals[$table]??null; ?><a class="stat-card tone-<?= h($key) ?>" href="<?= h($BASE_URL.'/journals/'.$list.'?year='.$currentYear) ?>"><div class="stat-card-top"><span class="journal-icon"><?= sdoIcon($key) ?></span><h3><?= h($label) ?></h3></div><div class="stat-card-bottom"><strong class="stat-number" aria-label="<?= $count!==null?$count:'Данные недоступны' ?>"><?php if($count!==null): ?><span class="js-count" data-count="<?= $count ?>" aria-hidden="true"><?= $count ?></span><?php else: ?>—<?php endif; ?></strong><span class="stat-card-link"><?= $currentYear ?><?= sdoIcon('chevron') ?></span></div></a><?php endforeach; ?>
</div>
<div class="dashboard-columns">
<div class="dashboard-data-stack">
<section class="panel attention-panel"><div class="section-heading"><div class="section-title"><span class="section-icon attention-icon"><?= sdoIcon('attention') ?></span><div><h3>Требуют внимания</h3><p title="<?= h(getJournalLabel('incoming').' и '.getJournalLabel('incoming_dtszn')) ?>">Контроль сроков · все годы<span class="visually-hidden"> · <?= h(getJournalLabel('incoming').' и '.getJournalLabel('incoming_dtszn')) ?></span></p></div></div><?php if(($currentUser['role']??'observer')!=='observer'): ?><a class="text-action" href="<?= h($BASE_URL.'/journals/incoming_form.php') ?>"><?= sdoIcon('plus') ?><?= sdoDemoMode()?'Форма':'Добавить' ?></a><?php endif; ?></div>
<?php if(!$insights['available']): ?><p class="text-muted">Не удалось загрузить контроль исполнения. Обновите страницу позже.</p><?php else: ?>
<div class="attention-metrics"><div class="attention-metric metric-overdue"><span>Срок истёк</span><strong class="js-count" data-count="<?= (int)$insights['overdue_count'] ?>"><?= (int)$insights['overdue_count'] ?></strong></div><div class="attention-metric metric-soon"><span>Ближайшие 7 дней</span><strong class="js-count" data-count="<?= (int)$insights['due_soon_count'] ?>"><?= (int)$insights['due_soon_count'] ?></strong></div><div class="attention-metric metric-unassigned"><span>Без исполнителя</span><strong class="js-count" data-count="<?= (int)$insights['unassigned_count'] ?>"><?= (int)$insights['unassigned_count'] ?></strong></div></div>
<?php if($insights['items']): ?><ul class="attention-list"><?php foreach($insights['items'] as $item): ?><li><a href="<?= h($item['url']) ?>"><strong><?= h(mb_strimwidth((string)$item['subject'],0,110,'…','UTF-8')) ?></strong><span><?= h(getJournalLabel($item['journal'])) ?> · № <?= h($item['reg_no']) ?>/<?= (int)$item['year'] ?></span></a><span class="attention-due <?= $item['is_overdue']?'is-overdue':'' ?>"><?= $item['due_date']?h(formatDate($item['due_date'])):'Срок не указан' ?></span></li><?php endforeach; ?></ul><?php else: ?><div class="compact-empty"><span class="empty-icon success-icon"><?= sdoIcon('check') ?></span><div><strong>Нет ближайших сроков исполнения</strong><p><?= $insights['unassigned_count']>0?'Есть документы без исполнителя — назначьте ответственных в журналах.':'Просроченных документов и ближайших сроков нет.' ?></p></div></div><?php endif; ?>
<?php endif; ?></section>
<div class="analytics-grid">
<section class="panel activity-panel" aria-labelledby="activity-title"><div class="section-heading"><div class="section-title"><span class="section-icon chart-icon"><?= sdoIcon('activity') ?></span><div><h3 id="activity-title">Динамика документов</h3><p>По месяцам <?= $currentYear ?> года</p></div></div><strong class="section-total"><?= array_sum($monthly) ?></strong></div>
<?php if(array_sum($monthly)>0): ?><div class="trend-chart-wrap"><svg class="trend-chart" viewBox="0 0 560 180" role="img" aria-label="<?= h(implode('; ',array_map(static fn($m,$n)=>$months[$m-1].': '.$n,array_keys($monthly),array_values($monthly)))) ?>"><defs><linearGradient id="monthly-area-fill" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#548edf" stop-opacity=".3"/><stop offset="100%" stop-color="#548edf" stop-opacity=".02"/></linearGradient></defs><path d="M20 150H540M20 92H540M20 35H540" stroke="#e8edf5" stroke-dasharray="3 5"/><path class="chart-area" d="<?= h($areaPath) ?>" fill="url(#monthly-area-fill)"/><path class="chart-line" pathLength="1" d="<?= h($linePath) ?>" fill="none" stroke="#4683d6" stroke-width="3"/><?php foreach($linePoints as $i=>$point): ?><circle class="chart-dot" cx="<?= $point[0] ?>" cy="<?= $point[1] ?>" r="4" fill="#fff" stroke="<?= h(array_values($journalColors)[$i%7]) ?>" stroke-width="2"><title><?= h($months[$i]) ?>: <?= (int)array_values($monthly)[$i] ?></title></circle><?php endforeach; ?></svg><div class="chart-month-labels"><?php foreach($months as $label): ?><span><?= h($label) ?></span><?php endforeach; ?></div></div>
<?php else: ?><div class="chart-empty"><span class="empty-icon chart-icon"><?= sdoIcon('activity') ?></span><strong>Пока без записей за <?= $currentYear ?> год</strong><p>Выберите другой год или добавьте первый документ.</p></div><?php endif; ?></section>
<section class="panel share-panel"><div class="section-heading"><div class="section-title"><span class="section-icon share-icon"><?= sdoIcon('share') ?></span><div><h3>Структура документов</h3><p>По журналам · <?= $currentYear ?></p></div></div></div>
<?php if($totalDocuments>0): ?><div class="share-content"><div class="donut-chart"><svg viewBox="0 0 144 144" role="img" aria-label="Всего документов: <?= $totalDocuments ?>"><circle cx="72" cy="72" r="52" fill="none" stroke="#edf1f7" stroke-width="16"/><?php $circumference=2*M_PI*52;$offset=0;foreach($journals as $table=>$spec):$count=$totals[$table]??0;if(!$count)continue;$length=$count/$totalDocuments*$circumference; ?><circle class="donut-segment" cx="72" cy="72" r="52" fill="none" stroke="<?= h($journalColors[$table]) ?>" stroke-width="16" stroke-dasharray="<?= round($length,3) ?> <?= round($circumference-$length,3) ?>" stroke-dashoffset="<?= round(-$offset,3) ?>" transform="rotate(-90 72 72)"><title><?= h($spec[0]) ?>: <?= $count ?></title></circle><?php $offset+=$length;endforeach; ?></svg><div class="donut-center"><strong class="js-count" data-count="<?= $totalDocuments ?>"><?= $totalDocuments ?></strong><span>документов</span></div></div><ul class="share-legend"><?php foreach($journals as $table=>$spec): ?><li><span class="legend-dot" style="background:<?= h($journalColors[$table]) ?>"></span><span><?= h($spec[0]) ?></span><strong><?= (int)($totals[$table]??0) ?></strong></li><?php endforeach; ?></ul></div><?php else: ?><div class="chart-empty"><span class="empty-icon share-icon"><?= sdoIcon('share') ?></span><strong>Здесь появится состав документов</strong><p>Диаграмма обновится после первой записи.</p></div><?php endif; ?></section>
</div>
<section class="panel recent-panel"><div class="section-heading"><div class="section-title"><span class="section-icon recent-icon"><?= sdoIcon('recent') ?></span><div><h3>Последние документы</h3><p>Недавние записи · <?= $currentYear ?> год</p></div></div></div>
<?php if(!$recent): ?><div class="compact-empty"><span class="empty-icon recent-icon"><?= sdoIcon('recent') ?></span><div><strong>Всё начинается с первого документа</strong><p>За <?= $currentYear ?> год пока нет записей.</p></div></div><?php else: ?><ul class="recent-documents"><?php foreach(array_slice($recent,0,6) as $row): ?><li><span class="recent-file-icon"><?= sdoIcon('internal') ?></span><div><a href="<?= h($BASE_URL.'/journals/'.$row['list'].'?record_id='.(int)$row['id']) ?>"><?= h($row['label']) ?> · № <?= h($row['reg_no']) ?>/<?= (int)$row['year'] ?></a><p><?= h(mb_strimwidth((string)$row['description'],0,140,'…','UTF-8')) ?></p></div><time datetime="<?= h($row['doc_date']) ?>"><?= h(formatDate($row['doc_date'])) ?></time></li><?php endforeach; ?></ul><?php endif; ?></section>
</div>
<aside class="calendar-column panel"><div class="section-heading"><div class="section-title"><span class="section-icon calendar-icon"><?= sdoIcon('calendar') ?></span><div><h3>Мои задачи</h3><p>Личный календарь</p></div></div></div><section id="calendarContainer" aria-label="Личный календарь задач"><noscript><div class="alert">Для работы с задачами включите JavaScript.</div></noscript></section></aside>
</div>
</div>
<script src="<?= h(sdoAssetUrl('js/calendar.js')) ?>" defer></script>
<script src="<?= h(sdoAssetUrl('js/dashboard.js')) ?>" defer></script>
<?php require __DIR__.'/footer.php'; ?>

