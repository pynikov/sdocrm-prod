<?php
require_once __DIR__.'/../auth.php';
ensureMinRole('editor');
require_once __DIR__.'/document_service.php';
$spec=sdoJournal($journal);$PAGE_TITLE=$spec['title'];
$editId=filter_var($_GET['id']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
if($editId===false){http_response_code(400);exit('Неверный ID документа.');}
$editing=$editId>0;$errors=[];$doc=[];$snapshot='';
try{
    if($editing){$doc=sdoReadDocument($pdo,$journal,$editId);$snapshot=sdoSnapshot($doc,$pdo,$journal);}
    else{foreach($spec['fields'] as $column=>$field)$doc[$column]=$field[1]==='date'&&$field[2]?date('Y-m-d'):'';$doc['year']=date('Y');$doc['reg_no']='';}
}catch(RuntimeException $e){http_response_code(404);require __DIR__.'/../header.php';echo '<div class="alert alert-error">'.h($e->getMessage()).'</div>';require __DIR__.'/../footer.php';return;}
if($_SERVER['REQUEST_METHOD']==='POST'){
    requireCsrf();
    try{
        if(isset($_POST['id']) && (!is_scalar($_POST['id']) || (string)$_POST['id']!==(string)$editId))throw new InvalidArgumentException('ID документа не совпадает с адресом страницы.');
        if(isset($_POST['delete_attachment'])){
            if(!$editing || !is_scalar($_POST['delete_attachment']) || !ctype_digit((string)$_POST['delete_attachment']) || !is_string($_POST['snapshot']??null))throw new InvalidArgumentException('Неверное вложение.');
            sdoDeleteAttachment($pdo,$journal,$editId,(int)$_POST['delete_attachment'],(string)($_POST['snapshot']??''),(int)$currentUser['id']);
            header('Location: '.$journal.'_form.php?id='.$editId);exit;
        }
        sdoSaveDocument($pdo,$journal,$editId,$_POST,$_FILES['attachments']??[],(int)$currentUser['id']);
        header('Location: '.$journal.'_list.php');exit;
    }catch(Throwable $e){
        if($e instanceof ActorAuthorizationException)requestError($e->statusCode(),$e->getMessage());
        if($e instanceof PDOException){error_log('SDO form: '.$e->getMessage());$errors[]='Операция не выполнена. Данные не изменены.';}
        else $errors[]=$e->getMessage();
        if(!isset($_POST['delete_attachment'])){
            foreach($spec['fields'] as $column=>$field)if(isset($_POST[$column])&&is_scalar($_POST[$column]))$doc[$column]=(string)$_POST[$column];
            if(!$editing){$doc['reg_no']=is_scalar($_POST['reg_no']??'')?(string)($_POST['reg_no']??''):'';$doc['year']=is_scalar($_POST['year']??'')?(string)($_POST['year']??''):'';}
            $snapshot=is_string($_POST['snapshot']??null)?$_POST['snapshot']:$snapshot;
        }
    }
}
$choices=[];
foreach($spec['fields'] as $column=>$field){$type=$field[1];if(in_array($type,['counterparties','responsibles','statuses'],true)&&!isset($choices[$type]))$choices[$type]=$pdo->query("SELECT id,name FROM `$type` ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);}
$attachments=[];
if($editing){$st=$pdo->prepare('SELECT * FROM attachments WHERE journal=? AND record_id=? ORDER BY orig_name,version DESC,id DESC');$st->execute([$journal,$editId]);$attachments=$st->fetchAll(PDO::FETCH_ASSOC);}
require __DIR__.'/../header.php';
?>
<h2 class="page-title"><?= $editing?'Редактирование':'Новый документ' ?> · <?= h($spec['title']) ?></h2>
<?php if($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach($errors as $error): ?><li><?= h($error) ?></li><?php endforeach ?></ul><p>При ошибке загрузки выберите файлы повторно.</p></div><?php endif ?>
<form method="post" enctype="multipart/form-data" class="journal-form" id="document-form">
<?= csrfField() ?><input type="hidden" name="id" value="<?= $editId ?>"><input type="hidden" name="snapshot" value="<?= h($snapshot) ?>">
<div class="form-group"><label for="reg_no">Регистрационный номер / год</label>
<?php if($editing): ?><p><strong><?= h($doc['reg_no']) ?>/<?= h($doc['year']) ?></strong></p>
<?php else: ?><div class="sdo-number-fields"><input id="reg_no" name="reg_no" value="<?= h($doc['reg_no']) ?>" maxlength="<?= $journal==='appeals'?50:10 ?>" aria-label="Регистрационный номер" required><span>/</span><input type="number" id="year" name="year" value="<?= h($doc['year']) ?>" min="1901" max="2155" aria-label="Год" required></div><p class="help-text">Номер должен быть уникальным в выбранном году, включая архив. Проверяется при сохранении.</p><?php endif ?></div>
<?php foreach($spec['fields'] as $column=>[$label,$type,$required]):$value=$doc[$column]??''; ?>
<div class="form-group"><label for="<?= h($column) ?>"><?= h($label) ?><?= $required?' *':'' ?></label>
<?php if($type==='textarea'): ?><textarea id="<?= h($column) ?>" name="<?= h($column) ?>" rows="4" <?= $required?'required':'' ?>><?= h($value) ?></textarea>
<?php elseif(isset($choices[$type])): ?><div class="sdo-choice-row"><select id="<?= h($column) ?>" name="<?= h($column) ?>" <?= $required?'required':'' ?>><option value="">— Не выбрано —</option><?php foreach($choices[$type] as $option): ?><option value="<?= (int)$option['id'] ?>" <?= (string)$value===(string)$option['id']?'selected':'' ?>><?= h($option['name']) ?></option><?php endforeach ?></select><?php if(in_array($type,['counterparties','responsibles'],true)): ?><button type="button" class="btn btn-secondary sdo-quick-add" data-target="<?= h($column) ?>" data-kind="<?= h($type) ?>">Добавить</button><?php endif ?></div>
<?php else: $nativeValue=$value;if($type==='date'){try{$nativeValue=formatDateForDatabase($value);}catch(InvalidArgumentException $e){$nativeValue='';}} ?><input type="<?= $type==='date'?'date':'text' ?>" id="<?= h($column) ?>" name="<?= h($column) ?>" value="<?= h($nativeValue) ?>" <?= $type==='date'?'min="1000-01-01" max="9999-12-31"':'maxlength="100"' ?> <?= $required?'required':'' ?>><?php if($type==='date'&&$nativeValue===''&&(string)$value!==''):?><small class="form-error">Не принята дата: <?= h($value) ?>. Выберите календарную дату.</small><?php endif ?><?php endif ?></div>
<?php endforeach ?>
<?php require_once __DIR__.'/file_upload_component.php'; renderFileUploadComponent($journal); ?>
<p class="help-text">Повторная загрузка того же имени добавляет новую версию; прежняя сохраняется.</p>
<div class="sdo-form-actions"><button type="submit" class="btn">Сохранить документ</button><a class="btn btn-secondary" href="<?= h($journal) ?>_list.php">Отмена</a></div>
</form>
<?php if($editing): ?><section class="existing-attachments"><h3>Вложения и версии</h3><?php if(!$attachments): ?><p>Вложений нет.</p><?php else: ?><ul class="sdo-attachment-versions"><?php foreach($attachments as $att): $health=sdoAttachmentHealth($journal,$att['stored_name']); ?><li><a href="download.php?id=<?= (int)$att['id'] ?>&amp;journal=<?= h($journal) ?>"><?= h($att['orig_name']) ?></a> · версия <?= (int)$att['version'] ?> · <?= h($att['uploaded_at']) ?> · <span <?= $health['warning']?'class="attachment-warning"':'' ?>><?= h($health['label']) ?></span><form method="post" class="sdo-inline-form"><?= csrfField() ?><input type="hidden" name="id" value="<?= $editId ?>"><input type="hidden" name="snapshot" value="<?= h($snapshot) ?>"><button class="btn btn-secondary btn-sm" name="delete_attachment" value="<?= (int)$att['id'] ?>" onclick="return confirm('Удалить эту версию вложения?')">Удалить версию</button></form></li><?php endforeach ?></ul><?php endif ?></section><?php endif ?>
<dialog id="sdo-quick-dialog" aria-labelledby="sdo-quick-title"><form id="sdo-quick-form"><h3 id="sdo-quick-title">Добавить в справочник</h3><div class="form-group"><label for="quick-name">Название / ФИО</label><input id="quick-name" name="name" maxlength="255" required></div><div class="form-group" id="quick-position-group"><label for="quick-position">Должность</label><input id="quick-position" name="position" maxlength="255"></div><div class="form-group"><label for="quick-contact">Контактная информация</label><textarea id="quick-contact" name="contact_info" rows="3"></textarea></div><p id="quick-status" class="help-text" role="status" aria-live="polite"></p><p id="quick-error" role="alert"></p><button class="btn" type="submit">Добавить</button> <button class="btn btn-secondary" type="button" id="quick-cancel">Отмена</button></form></dialog>
<script>
(()=>{
 const dialog=document.getElementById('sdo-quick-dialog'),form=document.getElementById('sdo-quick-form'),cancel=document.getElementById('quick-cancel'),submit=form.querySelector('[type=submit]'),triggers=Array.from(document.querySelectorAll('.sdo-quick-add'));
 let kind='',target='',generation=0,pending=false,uncertain=false;
 const status=document.getElementById('quick-status'),errorBox=document.getElementById('quick-error');
 function close(){if(!pending)dialog.close();}
 cancel.addEventListener('click',close);
 dialog.addEventListener('cancel',event=>{if(pending)event.preventDefault();});
 triggers.forEach(button=>button.addEventListener('click',()=>{
  if(pending)return;kind=button.dataset.kind;target=button.dataset.target;generation++;uncertain=false;
  form.reset();form.querySelectorAll('input,textarea,select').forEach(field=>field.disabled=false);submit.disabled=false;status.textContent='';errorBox.textContent='';
  document.getElementById('quick-position-group').hidden=kind!=='responsibles';
  document.getElementById('quick-name').maxLength=kind==='responsibles'?100:255;
  dialog.showModal();document.getElementById('quick-name').focus();
 }));
 form.addEventListener('submit',async event=>{
  event.preventDefault();if(pending||uncertain||!form.reportValidity())return;
  const requestKind=kind,requestTarget=target,requestGeneration=generation;
  const data=new FormData(form);data.set('_csrf',document.querySelector('#document-form [name=_csrf]').value);data.set('status','active');
  pending=true;form.querySelectorAll('input,textarea,select').forEach(field=>field.disabled=true);submit.disabled=true;cancel.disabled=true;triggers.forEach(button=>button.disabled=true);form.setAttribute('aria-busy','true');
  errorBox.textContent='';status.textContent='Добавление… Дождитесь ответа сервера.';
  const controller=new AbortController(),timeout=setTimeout(()=>controller.abort(),20000);
  try{
   const response=await fetch('../api/'+(requestKind==='responsibles'?'add_responsible.php':'add_counterparty.php'),{method:'POST',body:data,credentials:'same-origin',signal:controller.signal});
   let result;try{result=await response.json();}catch{const error=new Error('Результат не подтверждён. Закройте окно и проверьте справочник перед повтором.');error.uncertain=true;throw error;}
   if(!response.ok||!result.success)throw new Error(result.message||'Не удалось добавить запись.');
   if(requestGeneration!==generation)return;
   const select=document.getElementById(requestTarget);if(select)select.add(new Option(result.name,String(result.id),true,true));
   dialog.close();
  }catch(error){
   if(requestGeneration===generation){uncertain=!!error.uncertain||error.name==='AbortError'||error instanceof TypeError;errorBox.textContent=uncertain?'Результат не подтверждён. Закройте окно и проверьте справочник перед повтором.':error.message;}
  }finally{
   clearTimeout(timeout);
   if(requestGeneration===generation){pending=false;form.removeAttribute('aria-busy');form.querySelectorAll('input,textarea,select').forEach(field=>field.disabled=false);status.textContent='';cancel.disabled=false;submit.disabled=uncertain;triggers.forEach(button=>button.disabled=false);}
  }
 });
})();

</script>
<?php require __DIR__.'/../footer.php'; ?>
