<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../includes/audit_logger.php';

ensureRole('admin');
$limit = max(1, min(500, (int)($_GET['limit'] ?? 200)));
$userId = isset($_GET['user_id']) && $_GET['user_id'] !== '' ? (int)$_GET['user_id'] : null;
$startDate = (string)($_GET['start_date'] ?? '');
$endDate = (string)($_GET['end_date'] ?? '');
$action = trim((string)($_GET['action'] ?? ''));
$conditions = []; $params = [];
if ($userId) { $conditions[] = 'a.user_id=?'; $params[] = $userId; }
foreach ([$startDate, $endDate] as $date) {
    if ($date !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) || !checkdate((int)substr($date,5,2),(int)substr($date,8,2),(int)substr($date,0,4)))) { requestError(422, 'Некорректная дата фильтра'); }
}
if ($startDate !== '') { $conditions[] = 'a.created_at>=?'; $params[] = $startDate . ' 00:00:00'; }
if ($endDate !== '') { $conditions[] = 'a.created_at<=?'; $params[] = $endDate . ' 23:59:59'; }
if ($action !== '') { $conditions[] = 'a.action LIKE ?'; $params[] = '%' . $action . '%'; }
$sql = 'SELECT a.*, COALESCE(u.name, a.username) AS user_name FROM audit_log a LEFT JOIN users u ON u.id=a.user_id';
if ($conditions) { $sql .= ' WHERE ' . implode(' AND ', $conditions); }
$sql .= ' ORDER BY a.created_at DESC, a.id DESC LIMIT ' . $limit;
$stmt = $pdo->prepare($sql); $stmt->execute($params); $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получение списка пользователей для фильтра
$stmt = $pdo->query("SELECT id, username, name FROM users ORDER BY username");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

function auditValueForDisplay($value): string {
    $value = (string)$value;
    $decoded = json_decode($value, true);
    return json_last_error() === JSON_ERROR_NONE ? (string)json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) : $value;
}
function auditSectionLabel($value): string {
    $value = (string)$value;
    if (isset(appJournalDefaults()[$value])) { return getJournalLabel($value); }
    if ($value === 'internal_docs') { return getJournalLabel('internal'); }
    $labels=['users'=>'Пользователи','user'=>'Пользователи','statuses'=>'Статусы','status'=>'Статусы','responsibles'=>'Исполнители','responsible'=>'Исполнители','counterparties'=>'Контрагенты','counterparty'=>'Контрагенты','settings'=>'Настройки','setting'=>'Настройки','attachment'=>'Вложения','attachments'=>'Вложения','filter'=>'Сохранённые фильтры','system'=>'Система'];
    return $labels[$value] ?? ($value !== '' ? $value : '—');
}
$PAGE_TITLE='Журнал действий';
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title">Журнал действий</h2><p class="page-description">История изменений документов, настроек и доступа пользователей.</p></div><div class="page-actions"><a class="btn btn-secondary" href="index.php">Администрирование</a></div></header>
<form method="get" class="filter-form audit-filters" aria-label="Фильтры журнала действий">
<div class="form-group"><label for="user_id">Пользователь</label><select name="user_id" id="user_id" class="form-control"><option value="">Все пользователи</option><?php foreach ($users as $user): ?><option value="<?= (int)$user['id'] ?>" <?= $userId==(int)$user['id']?'selected':'' ?>><?= h($user['username']) ?><?= $user['name']?' · '.h($user['name']):'' ?></option><?php endforeach ?></select></div>
<div class="form-group"><label for="action">Действие</label><input type="text" name="action" id="action" class="form-control" value="<?= h($action) ?>" placeholder="Поиск по действию"></div>
<div class="form-group"><label for="start_date">Дата с</label><input type="date" name="start_date" id="start_date" class="form-control" value="<?= h($startDate) ?>"></div>
<div class="form-group"><label for="end_date">Дата по</label><input type="date" name="end_date" id="end_date" class="form-control" value="<?= h($endDate) ?>"></div>
<div class="form-group"><label for="limit">Количество записей</label><select name="limit" id="limit" class="form-control"><?php $limits=[50,100,200,500]; if(!in_array($limit,$limits,true)){$limits[]=$limit;sort($limits);} foreach($limits as $option): ?><option value="<?= $option ?>" <?= $limit===$option?'selected':'' ?>><?= $option ?></option><?php endforeach ?></select></div>
<div class="filter-actions"><button type="submit" class="btn">Фильтровать</button><a href="audit_log.php" class="btn btn-secondary">Сбросить</a></div>
</form>
<p class="audit-summary" role="status">Показано записей: <?= count($logs) ?>. Максимум по выбранным фильтрам: <?= $limit ?>.</p>
<div class="audit-table table-scroll"><table><thead><tr><th scope="col">Время</th><th scope="col">Пользователь</th><th scope="col">IP-адрес</th><th scope="col">Действие</th><th scope="col">Раздел</th><th scope="col">Номер записи</th><th scope="col">Браузер</th><th scope="col">Детали</th></tr></thead><tbody>
<?php if (!$logs): ?><tr><td colspan="8" class="empty-state">Записи не найдены. Измените фильтры или выберите другой период.</td></tr><?php endif ?>
<?php foreach ($logs as $log):
$auditAction=mb_strtolower((string)$log['action']);
$actionClass='action-view';
foreach (['create'=>['create','создан','добавлен'],'update'=>['update','обновлен','изменен','обновлён','изменён'],'delete'=>['delete','удален','удалён'],'login'=>['login','вход'],'logout'=>['logout','выход']] as $kind=>$words) { foreach($words as $word) { if(str_contains($auditAction,$word)){$actionClass='action-'.$kind;break 2;} } }
$detailsId='audit-details-'.(int)$log['id']; $agent=(string)($log['user_agent']??'');
?>
<tr><td class="timestamp"><?= h(date('d.m.Y H:i:s',strtotime($log['created_at']))) ?></td><td><strong><?= h($log['username'] ?: ($log['user_name'] ?: 'Система')) ?></strong><?php if ($log['user_id']): ?><br><small class="muted">ID: <?= (int)$log['user_id'] ?></small><?php endif ?></td><td><span class="ip-address"><?= h((string)($log['ip_address']??'')) ?></span></td><td><span class="action-badge <?= $actionClass ?>"><?= h($log['action']) ?></span></td><td><?= h(auditSectionLabel($log['table_name'])) ?></td><td><?= $log['record_id']!==null?(int)$log['record_id']:'—' ?></td><td class="user-agent" title="<?= h($agent) ?>"><?= h(mb_strimwidth($agent,0,56,'…','UTF-8')) ?></td><td>
<?php if ($log['old_values'] || $log['new_values']): ?><button class="details-toggle btn btn-secondary btn-sm" type="button" aria-expanded="false" aria-controls="<?= $detailsId ?>">Показать</button><div class="details-content" id="<?= $detailsId ?>" hidden><?php if($log['old_values']): ?><strong>Прежние значения</strong><pre class="json-data"><?= h(auditValueForDisplay($log['old_values'])) ?></pre><?php endif ?><?php if($log['new_values']): ?><strong>Новые значения</strong><pre class="json-data"><?= h(auditValueForDisplay($log['new_values'])) ?></pre><?php endif ?></div><?php else: ?>—<?php endif ?>
</td></tr>
<?php endforeach ?>
</tbody></table></div>
<script>
document.querySelectorAll('.details-toggle[aria-controls]').forEach(function(button){button.addEventListener('click',function(){const content=document.getElementById(button.getAttribute('aria-controls'));if(!content)return;content.hidden=!content.hidden;button.setAttribute('aria-expanded',String(!content.hidden));button.textContent=content.hidden?'Показать':'Скрыть';});});
</script>
<?php require_once __DIR__ . '/../footer.php'; ?>
