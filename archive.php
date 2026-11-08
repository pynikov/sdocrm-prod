<?php
require_once __DIR__.'/auth.php';
ensureLoggedIn();
require_once __DIR__.'/includes/document_service.php';
$PAGE_TITLE='Архив документов';$journals=sdoJournals();$isAdmin=$currentUser['role']==='admin';$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    ensureRole('admin');requireCsrf();
    try{
        $action=$_POST['action']??'';
        if(!in_array($action,['archive_year','restore_year'],true))throw new InvalidArgumentException('Неизвестная операция.');
        $year=filter_var($_POST['year']??null,FILTER_VALIDATE_INT);
        if($year===false)throw new InvalidArgumentException('Укажите год.');
        $count=sdoTransferYear($pdo,$year,$action==='restore_year',(int)$currentUser['id']);
        $_SESSION['archive_message']=($action==='restore_year'?'Восстановлено':'Архивировано')." документов: $count, год: $year.";
        header('Location: archive.php');exit;
    }catch(Throwable $e){if($e instanceof ActorAuthorizationException)requestError($e->statusCode(),$e->getMessage());error_log('SDO archive operation: '.$e->getMessage());$errors[]=$e instanceof PDOException?'Операция отменена. Документы не изменены.':$e->getMessage();}
}
$message=$_SESSION['archive_message']??'';unset($_SESSION['archive_message']);
$stats=[];
foreach($journals as $key=>$spec){
    foreach(['active'=>$spec['table'],'archive'=>$spec['table'].'_archive'] as $kind=>$table){
        if($kind==='archive'&&!sdoArchiveExists($pdo,$table))continue;
        foreach($pdo->query("SELECT year,COUNT(*) AS total FROM `$table` GROUP BY year") as $row){$stats[(int)$row['year']][$key][$kind]=(int)$row['total'];}
    }
}
krsort($stats);
$selected=is_string($_GET['journal']??null)?$_GET['journal']:'incoming';
if(!isset($journals[$selected])){$selected='incoming';$errors[]='Неизвестный журнал. Показан журнал входящих документов.';}
$filterYear=isset($_GET['year'])&&is_scalar($_GET['year'])?(int)$_GET['year']:0;
if($filterYear && ($filterYear<1901||$filterYear>2155)){$filterYear=0;$errors[]='Некорректный год.';}
$page=max(1,(int)($_GET['page']??1));$limit=50;$table=$journals[$selected]['table'].'_archive';$rows=[];$total=0;
if(sdoArchiveExists($pdo,$table)){
    $where=$filterYear?' WHERE year=?':'';$params=$filterYear?[$filterYear]:[];
    $st=$pdo->prepare("SELECT COUNT(*) FROM `$table`$where");$st->execute($params);$total=(int)$st->fetchColumn();$pages=max(1,(int)ceil($total/$limit));$page=min($page,$pages);$offset=($page-1)*$limit;
    $st=$pdo->prepare("SELECT * FROM `$table`$where ORDER BY year DESC,id DESC LIMIT $limit OFFSET $offset");$st->execute($params);$rows=$st->fetchAll(PDO::FETCH_ASSOC);
}
require __DIR__.'/header.php';
?>
<h2 class="page-title">Архив документов</h2>
<p>Архив хранит документы завершённых лет и все их вложения. Перенос выполняется вручную администратором сразу для семи журналов. При конфликте операция целиком отменяется; исходные документы сохраняются.</p>
<?php if($message):?><div class="alert alert-success" role="status"><?= h($message) ?></div><?php endif ?>
<?php foreach($errors as $error):?><div class="alert alert-error" role="alert"><?= h($error) ?></div><?php endforeach ?>
<h3>Документы по годам</h3>
<div class="sdo-archive-table"><table><thead><tr><th>Год</th><th>Журнал</th><th>В журнале</th><th>В архиве</th></tr></thead><tbody>
<?php foreach($stats as $year=>$entries):foreach($journals as $key=>$spec):$counts=$entries[$key]??[];if(!$counts)continue;?><tr><td><?= $year ?></td><td><?= h($spec['title']) ?></td><td><?= $counts['active']??0 ?></td><td><a href="?<?= h(http_build_query(['journal'=>$key,'year'=>$year])) ?>"><?= $counts['archive']??0 ?></a></td></tr><?php endforeach;endforeach ?>
<?php if(!$stats):?><tr><td colspan="4">Документов пока нет.</td></tr><?php endif ?></tbody></table></div>
<?php if($isAdmin):?><section class="sdo-archive-actions"><h3>Перенести документы за год</h3><p>Перед переносом создайте резервную копию. Номера и ID сохраняются; вложения остаются доступны.</p><form method="post" onsubmit="return confirm('Перенести все документы выбранного года?')"><?= csrfField() ?><label for="transfer-year">Год</label><input type="number" id="transfer-year" name="year" min="1901" max="2155" value="<?= date('Y')-1 ?>" required><button name="action" value="archive_year" class="btn">Архивировать год</button><button name="action" value="restore_year" class="btn btn-secondary">Восстановить год</button></form></section><?php endif ?>
<section><h3>Просмотр архивных документов</h3><form method="get" class="sdo-archive-filter"><label for="archive-journal">Журнал</label><select id="archive-journal" name="journal"><?php foreach($journals as $key=>$spec):?><option value="<?= h($key) ?>" <?= $selected===$key?'selected':'' ?>><?= h($spec['title']) ?></option><?php endforeach ?></select><label for="archive-year">Год</label><select id="archive-year" name="year"><option value="0">Все годы</option><?php foreach(array_keys($stats) as $year):?><option value="<?= $year ?>" <?= $year===$filterYear?'selected':'' ?>><?= $year ?></option><?php endforeach ?></select><button class="btn">Показать</button></form>
<p>Найдено документов: <?= $total ?>. На странице: <?= count($rows) ?>.</p>
<?php foreach($rows as $row):?><details class="sdo-archive-document"><summary><?= h($row['reg_no']) ?>/<?= h($row['year']) ?> · <?= h(formatDateForDisplay($row[$journals[$selected]['date']])) ?> · <?= h(mb_strimwidth((string)($row['content']??$row['subject']??''),0,150,'…','UTF-8')) ?></summary><dl><?php foreach($journals[$selected]['fields'] as $column=>[$label,$type,$required]):$value=$row[$column]??'';if(in_array($type,['counterparties','responsibles','statuses'],true)&&$value){$st=$pdo->prepare("SELECT name FROM `$type` WHERE id=?");$st->execute([$value]);$value=$st->fetchColumn()?:'Запись справочника #'.(int)$value;}elseif($type==='date')$value=formatDateForDisplay($value);?><dt><?= h($label) ?></dt><dd><?= nl2br(h((string)$value)) ?></dd><?php endforeach ?></dl><h4>Вложения и версии</h4><?php $st=$pdo->prepare('SELECT id,orig_name,stored_name,version FROM attachments WHERE journal=? AND record_id=? ORDER BY orig_name,version DESC');$st->execute([$selected,$row['id']]);$files=$st->fetchAll(PDO::FETCH_ASSOC);if(!$files):?><p>Вложений нет.</p><?php else:?><ul><?php foreach($files as $file):$health=sdoAttachmentHealth($selected,$file['stored_name']);?><li><a href="journals/download.php?<?= h(http_build_query(['id'=>$file['id'],'journal'=>$selected])) ?>"><?= h($file['orig_name']) ?></a> · версия <?= (int)$file['version'] ?> · <span <?= $health['warning']?'class="attachment-warning"':'' ?>><?= h($health['label']) ?></span></li><?php endforeach ?></ul><?php endif ?></details><?php endforeach ?>
<?php if(!$rows):?><p>В выбранном архиве документов нет.</p><?php endif ?>
<nav class="sdo-archive-pagination" aria-label="Страницы архива"><?php if($page>1):?><a class="btn btn-secondary" href="?<?= h(http_build_query(['journal'=>$selected,'year'=>$filterYear,'page'=>$page-1])) ?>">← Предыдущая</a><?php endif ?><?php if($page*$limit<$total):?><a class="btn btn-secondary" href="?<?= h(http_build_query(['journal'=>$selected,'year'=>$filterYear,'page'=>$page+1])) ?>">Следующая →</a><?php endif ?></nav></section>
<?php require __DIR__.'/footer.php'; ?>
