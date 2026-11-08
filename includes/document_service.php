<?php
/** Shared journal rules. All identifiers below are trusted constants, never request values. */
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/date_functions.php';

function sdoJournals(): array {
    $common = ['reg_date'=>['Дата регистрации','date',true], 'content'=>['Краткое содержание','textarea',true]];
    $incoming = [
        'reg_date'=>['Дата регистрации','date',true], 'counterparty_id'=>['Отправитель','counterparties',true],
        'ext_number'=>['Внешний номер','text',false], 'ext_date'=>['Дата внешнего документа','date',false],
        'content'=>['Краткое содержание','textarea',true], 'responsible_id'=>['Исполнитель','responsibles',false],
        'due_date'=>['Срок исполнения','date',false], 'execution_note'=>['Отметка об исполнении','textarea',false],
        'status_id'=>['Статус','statuses',false]
    ];
    return [
        'appeals'=>['table'=>'appeals','title'=>getJournalLabel('appeals'),'date'=>'reg_date','fields'=>[
            'reg_date'=>['Дата регистрации','date',true], 'applicant_info'=>['Заявитель: ФИО, адрес, телефон','textarea',true],
            'content'=>['Содержание обращения','textarea',true], 'resolution'=>['Резолюция руководителя','textarea',false],
            'execution_note'=>['Отметка об исполнении','textarea',false], 'status_id'=>['Статус','statuses',false]]],
        'incoming'=>['table'=>'incoming','title'=>getJournalLabel('incoming'),'date'=>'reg_date','fields'=>$incoming],
        'incoming_dtszn'=>['table'=>'incoming_dtszn','title'=>getJournalLabel('incoming_dtszn'),'date'=>'reg_date','fields'=>$incoming],
        'outgoing'=>['table'=>'outgoing','title'=>getJournalLabel('outgoing'),'date'=>'reg_date','fields'=>[
            'reg_date'=>$common['reg_date'],'counterparty_id'=>['Адресат','counterparties',true],'content'=>$common['content']]],
        'internal'=>['table'=>'internal_docs','title'=>getJournalLabel('internal'),'date'=>'reg_date','fields'=>$common+[
            'responsible_id'=>['Исполнитель','responsibles',false],'status_id'=>['Статус','statuses',false]]],
        'correspondence'=>['table'=>'correspondence','title'=>getJournalLabel('correspondence'),'date'=>'reg_date','fields'=>[
            'reg_date'=>$common['reg_date'],'counterparty_id'=>['Корреспондент','counterparties',true],'content'=>$common['content']]],
        'orders'=>['table'=>'orders','title'=>getJournalLabel('orders'),'date'=>'order_date','fields'=>[
            'order_date'=>['Дата документа','date',true],'subject'=>['Тема документа','textarea',true]]],
    ];
}

function sdoJournal(string $journal): array {
    $all = sdoJournals();
    if (!isset($all[$journal])) throw new InvalidArgumentException('Неизвестный журнал.');
    return $all[$journal];
}

function renderPrintBranding(): void {
    $contacts=trim((string)appSetting('organization_contacts'));
    echo '<div class="print-branding"><div><strong>'.h(appSetting('organization_name')).'</strong>';
    if($contacts!=='')echo '<p class="print-company-contacts">'.nl2br(h($contacts)).'</p>';
    echo '</div><span>'.h(appSetting('app_name')).'</span></div>';
}

/** Scoped to this database so staging never blocks production. */
function sdoDocumentLock(PDO $pdo, callable $operation) {
    $name = 'sdo.docs.' . substr(hash('sha256', (string)$pdo->query('SELECT DATABASE()')->fetchColumn()), 0, 40);
    $st = $pdo->prepare('SELECT GET_LOCK(?, 10)');
    $st->execute([$name]);
    if ((int)$st->fetchColumn() !== 1) throw new RuntimeException('Документы сейчас изменяются. Повторите попытку.');
    try { return $operation(); }
    finally {
        // A dropped connection already releases its named locks. Cleanup must not
        // replace the operation's result or its more useful failure explanation.
        try { $pdo->prepare('SELECT RELEASE_LOCK(?)')->execute([$name]); }
        catch(Throwable $cleanupError) { error_log('SDO document lock cleanup failed: '.$cleanupError->getMessage()); }
    }
}

function sdoSnapshot(array $row, ?PDO $connection = null, ?string $journal = null): string {
    if ($connection && $journal !== null) {
        $st=$connection->prepare('SELECT id,orig_name,stored_name,version,group_id FROM attachments WHERE journal=? AND record_id=? ORDER BY id');
        $st->execute([$journal,$row['id']]);$row['_attachments']=$st->fetchAll(PDO::FETCH_ASSOC);
    }
    ksort($row);
    return hash('sha256', json_encode($row, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
}

function sdoReadDocument(PDO $pdo, string $journal, int $id, bool $lock = false): array {
    $table = sdoJournal($journal)['table'];
    $st = $pdo->prepare("SELECT * FROM `$table` WHERE id=?" . ($lock ? ' FOR UPDATE' : ''));
    $st->execute([$id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if (!$row) throw new RuntimeException('Документ не найден. Возможно, он удалён или перемещён в архив.');
    return $row;
}

function sdoValidateDocument(PDO $pdo, string $journal, array $input, bool $editing): array {
    $spec = sdoJournal($journal); $values = [];
    foreach ($spec['fields'] as $column => [$label,$type,$required]) {
        if (isset($input[$column]) && !is_scalar($input[$column])) throw new InvalidArgumentException("$label: неверное значение.");
        $value = trim((string)($input[$column] ?? ''));
        if ($required && $value === '') throw new InvalidArgumentException("$label: заполните поле.");
        if ($type === 'date') {
            try { $value = $value === '' ? null : formatDateForDatabase($value); }
            catch(InvalidArgumentException $e) { throw new InvalidArgumentException($label.': '.$e->getMessage()); }
        } elseif (in_array($type, ['counterparties','responsibles','statuses'], true)) {
            if ($value === '') $value = null;
            else {
                if (!ctype_digit($value) || (int)$value < 1) throw new InvalidArgumentException("$label: выберите значение из списка.");
                $st = $pdo->prepare("SELECT id FROM `$type` WHERE id=?"); $st->execute([(int)$value]);
                if (!$st->fetchColumn()) throw new InvalidArgumentException("$label: значение больше не существует.");
                $value = (int)$value;
            }
        } else {
            $max = $column === 'ext_number' ? 100 : 60000;
            if (($column === 'ext_number' ? mb_strlen($value, 'UTF-8') : strlen($value)) > $max) throw new InvalidArgumentException("$label: слишком длинное значение.");
        }
        $values[$column] = $value;
    }
    if (!$editing) {
        foreach(['reg_no','year'] as $key) if(isset($input[$key])&&!is_scalar($input[$key])) throw new InvalidArgumentException('Неверный номер или год документа.');
        $number = trim((string)($input['reg_no'] ?? ''));
        $year = trim((string)($input['year'] ?? ''));
        if ($journal === 'appeals') {
            if (!preg_match('/^[0-9А-Яа-яЁёA-Za-z-]{1,50}$/u', $number)) throw new InvalidArgumentException('Номер: от 1 до 50 букв, цифр или тире.');
        } elseif (!ctype_digit($number) || (int)$number < 1 || strlen($number) > 10 || (float)$number > 2147483647) {
            throw new InvalidArgumentException('Номер: целое число от 1 до 2147483647.');
        } else $number = (int)$number;
        if (!preg_match('/^\d{4}$/', $year) || (int)$year < 1901 || (int)$year > 2155) throw new InvalidArgumentException('Год: число от 1901 до 2155.');
        $values = ['reg_no'=>$number,'year'=>(int)$year] + $values;
    }
    return $values;
}

function sdoUploadLimit(): int { return 20 * 1024 * 1024; }

/** Validate all files before making any record changes. */
function sdoValidateUploads(array $files): array {
    global $ALLOWED_FILE_TYPES;
    if (empty($files)) return [];
    if (!isset($files['name']) || !is_array($files['name'])) throw new InvalidArgumentException('Некорректный запрос загрузки файлов.');
    if (count($files['name']) > 20) throw new InvalidArgumentException('Не более 20 файлов за один раз.');
    $runtimeCap=(int)ini_get('max_file_uploads');$acceptedCount=0;
    foreach(array_keys($files['name']) as $index)if(($files['error'][$index]??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE)$acceptedCount++;
    if($runtimeCap>0&&$runtimeCap<=20&&$acceptedCount>=$runtimeCap){
        // PHP silently drops excess multipart files before PHP code can count
        // them. Never report a partial batch as a successful complete upload.
        error_log("SDO ambiguous upload boundary: received $acceptedCount files at PHP max_file_uploads=$runtimeCap; configure the runtime to at least 30 for the application limit of 20.");
        throw new InvalidArgumentException('Сервер мог принять не все выбранные файлы. Пакет не сохранён. Уменьшите количество файлов или попросите администратора увеличить серверный лимит загрузки.');
    }
    $result = []; $totalSize = 0;
    foreach ($files['name'] as $i => $name) {
        $error = $files['error'][$i] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) continue;
        if ($error !== UPLOAD_ERR_OK) throw new InvalidArgumentException('Файл не загружен полностью или превышает лимит сервера.');
        if (!is_string($name)) throw new InvalidArgumentException('Некорректное имя файла.');
        $name = basename(str_replace('\\','/', $name));
        if ($name === '' || preg_match('/[\x00-\x1f\x7f]/', $name) || mb_strlen($name,'UTF-8') > 255) throw new InvalidArgumentException('Некорректное имя файла.');
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = array_intersect((array)$ALLOWED_FILE_TYPES, ['pdf','doc','docx','xls','xlsx','txt','jpg','jpeg','png','gif','zip','rar','7z','odt','ods','rtf']);
        if (!in_array($ext, $allowed, true)) throw new InvalidArgumentException("Недопустимый тип файла: $name");
        $tmp = $files['tmp_name'][$i] ?? '';
        if (!is_uploaded_file($tmp) || filesize($tmp) === false || filesize($tmp) > sdoUploadLimit()) throw new InvalidArgumentException("Файл превышает 20 МБ или недоступен: $name");
        if (filesize($tmp) === 0) throw new InvalidArgumentException("Пустой файл не сохранён: $name. Выберите исходный документ с содержимым.");
        $totalSize += filesize($tmp);
        if ($totalSize > 24 * 1024 * 1024) throw new InvalidArgumentException('Общий размер вложений не должен превышать 24 МБ.');
        // Files are never executable or directly served; downloads force attachment.
        $result[] = ['name'=>$name,'tmp'=>$tmp,'ext'=>$ext];
    }
    return $result;
}

function sdoStoreUploads(PDO $pdo, string $journal, int $id, int $uid, array $files, array &$created): void {
    if (!$files) return;
    $dir = rtrim(UPLOAD_DIR,'/') . '/' . $journal;
    if (!is_dir($dir) && !mkdir($dir,0770,true) && !is_dir($dir)) throw new RuntimeException('Не удалось создать каталог вложений.');
    foreach ($files as $file) {
        $st = $pdo->prepare('SELECT id,group_id,version FROM attachments WHERE journal=? AND record_id=? AND orig_name=? ORDER BY version DESC,id DESC LIMIT 1 FOR UPDATE');
        $st->execute([$journal,$id,$file['name']]); $prev = $st->fetch(PDO::FETCH_ASSOC);
        $version = $prev ? (int)$prev['version'] + 1 : 1;
        $stored = bin2hex(random_bytes(24)) . '.' . $file['ext'];
        $target = $dir . '/' . $stored;
        if (file_exists($target) || !move_uploaded_file($file['tmp'],$target)) throw new RuntimeException('Не удалось сохранить вложение.');
        $created[] = $target; chmod($target,0660);
        $pdo->prepare('INSERT INTO attachments(journal,record_id,orig_name,stored_name,version,group_id,uploaded_by,uploaded_at) VALUES(?,?,?,?,?,?,?,NOW())')
            ->execute([$journal,$id,$file['name'],$stored,$version,$prev ? ($prev['group_id'] ?: $prev['id']) : null,$uid]);
        $aid = (int)$pdo->lastInsertId();
        if (!$prev) $pdo->prepare('UPDATE attachments SET group_id=? WHERE id=?')->execute([$aid,$aid]);
        logAction($uid,'CREATE','attachment',$aid,"Добавлена версия $version вложения документа $journal #$id");
    }
}

function sdoArchiveExists(PDO $pdo, string $table): bool {
    $st=$pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=?');
    $st->execute([$table]); return (bool)$st->fetchColumn();
}

function sdoSaveDocument(PDO $pdo,string $journal,int $id,array $input,array $uploads,int $uid): int {
    $values = sdoValidateDocument($pdo,$journal,$input,$id>0);
    $files = sdoValidateUploads($uploads);
    return sdoDocumentLock($pdo, function() use($pdo,$journal,$id,$input,$values,$files,$uid) {
        $table=sdoJournal($journal)['table']; $archive=$table.'_archive'; $created=[];$commitAttempted=false;
        $pdo->beginTransaction();
        try {
            requireLockedActorRole($pdo,$uid,'editor');
            if ($id > 0) {
                $current=sdoReadDocument($pdo,$journal,$id,true);
                if (!isset($input['snapshot']) || !is_string($input['snapshot']) || !hash_equals(sdoSnapshot($current,$pdo,$journal),$input['snapshot'])) throw new RuntimeException('Документ изменён другим пользователем. Ваш ввод сохранён ниже. Откройте актуальный документ в новой вкладке и сравните изменения.');
                $set=implode(',',array_map(fn($c)=>"`$c`=?",array_keys($values)));
                $pdo->prepare("UPDATE `$table` SET $set,updated_by=?,updated_at=NOW() WHERE id=?")->execute(array_merge(array_values($values),[$uid,$id]));
                logAction($uid,'UPDATE',$journal,$id,'Обновлён документ');
            } else {
                foreach ([$table,$archive] as $candidate) {
                    if ($candidate===$archive && !sdoArchiveExists($pdo,$archive)) continue;
                    $st=$pdo->prepare("SELECT id FROM `$candidate` WHERE reg_no=? AND year=? LIMIT 1 FOR UPDATE"); $st->execute([$values['reg_no'],$values['year']]);
                    if ($st->fetchColumn()) throw new InvalidArgumentException('Документ с таким номером и годом уже существует в журнале или архиве.');
                }
                // Keep IDs distinct from archived documents and retained attachment references.
                $max=(int)$pdo->query("SELECT COALESCE(MAX(id),0) FROM `$table`")->fetchColumn();
                if(sdoArchiveExists($pdo,$archive)) $max=max($max,(int)$pdo->query("SELECT COALESCE(MAX(id),0) FROM `$archive`")->fetchColumn());
                $st=$pdo->prepare('SELECT COALESCE(MAX(record_id),0) FROM attachments WHERE journal=?');$st->execute([$journal]);$max=max($max,(int)$st->fetchColumn());
                // The native allocator, unlike information_schema statistics,
                // preserves the real high-water mark after deleting the last row.
                $cols=array_keys($values); $marks=implode(',',array_fill(0,count($cols)+1,'?'));
                $pdo->prepare("INSERT INTO `$table` (".implode(',',array_map(fn($c)=>"`$c`",$cols)).",created_by) VALUES($marks)")->execute(array_merge(array_values($values),[$uid]));
                $id=(int)$pdo->lastInsertId();
                if($id<=$max){
                    // Restored or imported archives may be ahead of the active
                    // table's allocator. Updating its AUTO_INCREMENT key advances
                    // InnoDB's allocator without DDL or an implicit commit.
                    $target=$max+1;
                    $pdo->prepare("UPDATE `$table` SET id=? WHERE id=?")->execute([$target,$id]);
                    $id=$target;
                }
                logAction($uid,'CREATE',$journal,$id,'Создан документ');
            }
            sdoStoreUploads($pdo,$journal,$id,$uid,$files,$created);
            $pdo->prepare('DELETE FROM record_locks WHERE journal=? AND record_id=?')->execute([$journal,$id]);
            $commitAttempted=true;
            if(!$pdo->commit())throw new RuntimeException('Не получено подтверждение сохранения.');
            return $id;
        } catch(Throwable $e) {
            $rollbackConfirmed=false;
            try { if($pdo->inTransaction())$rollbackConfirmed=$pdo->rollBack(); }
            catch(Throwable $rollbackError) { error_log('SDO save rollback could not be confirmed: '.$rollbackError->getMessage()); }
            if($commitAttempted&&!$rollbackConfirmed){
                // COMMIT may have succeeded on MySQL before its acknowledgement
                // was lost. Retain bytes rather than break committed attachments.
                error_log("SDO save outcome uncertain: $journal #$id; retained ".count($created).' new attachment files; '.$e->getMessage());
                throw new RuntimeException('Не удалось подтвердить результат сохранения. Файлы оставлены на сервере. Обновите журнал и проверьте документ перед повторной отправкой.',0,$e);
            }
            foreach($created as $path) if(is_file($path) && !unlink($path)) error_log('SDO upload rollback cleanup failed');
            if($e instanceof PDOException) { error_log('SDO save failed: '.$e->getMessage()); throw new RuntimeException('Не удалось сохранить документ. Проверьте номер и выбранные значения; данные не изменены.'); }
            throw $e;
        }
    });
}

function sdoAttachmentPath(string $journal, string $stored): ?string {
    sdoJournal($journal);
    if ($stored!==basename($stored) || strpos($stored,'\\')!==false) return null;
    $base=realpath(rtrim(UPLOAD_DIR,'/').'/'.$journal); $path=realpath(rtrim(UPLOAD_DIR,'/').'/'.$journal.'/'.$stored);
    return $base && $path && strncmp($path,$base.DIRECTORY_SEPARATOR,strlen($base)+1)===0 && is_file($path) ? $path : null;
}

function sdoAttachmentHealth(string $journal,string $stored): array {
    $path=sdoAttachmentPath($journal,$stored);
    if($path===null)return ['label'=>'Файл отсутствует на сервере','warning'=>true];
    $size=filesize($path);
    if($size===false)return ['label'=>'Размер файла недоступен','warning'=>true];
    if($size===0)return ['label'=>'Пустой файл: 0 байт. Требуется исходный документ.','warning'=>true];
    return ['label'=>formatFileSize($size),'warning'=>false];
}

function sdoDeleteDocument(PDO $pdo,string $journal,int $id,int $uid): void {
    sdoDocumentLock($pdo,function()use($pdo,$journal,$id,$uid){
        $table=sdoJournal($journal)['table']; $paths=[];$commitAttempted=false; $pdo->beginTransaction();
        try {
            requireLockedActorRole($pdo,$uid,'editor');
            sdoReadDocument($pdo,$journal,$id,true);
            $st=$pdo->prepare('SELECT stored_name FROM attachments WHERE journal=? AND record_id=? FOR UPDATE');$st->execute([$journal,$id]);
            foreach($st->fetchAll(PDO::FETCH_COLUMN) as $stored) { $path=sdoAttachmentPath($journal,$stored); if($path)$paths[]=$path; }
            $pdo->prepare('DELETE FROM attachments WHERE journal=? AND record_id=?')->execute([$journal,$id]);
            $pdo->prepare('DELETE FROM record_locks WHERE journal=? AND record_id=?')->execute([$journal,$id]);
            $pdo->prepare("DELETE FROM `$table` WHERE id=?")->execute([$id]);
            logAction($uid,'DELETE',$journal,$id,'Удалён документ и его вложения');
            $commitAttempted=true;if(!$pdo->commit())throw new RuntimeException('Не получено подтверждение удаления.');
        }catch(Throwable $e){
            $rollbackConfirmed=false;
            try{if($pdo->inTransaction())$rollbackConfirmed=$pdo->rollBack();}
            catch(Throwable $rollbackError){error_log('SDO delete rollback could not be confirmed: '.$rollbackError->getMessage());}
            if($commitAttempted&&!$rollbackConfirmed){error_log("SDO document delete outcome uncertain: $journal #$id; physical files retained; ".$e->getMessage());throw new RuntimeException('Не удалось подтвердить результат удаления. Файлы оставлены на сервере. Обновите журнал перед повторной операцией.',0,$e);}
            throw $e;
        }
        // Do not unlink a legacy colliding file if another attachment still references it.
        foreach($paths as $path){try{$st=$pdo->prepare('SELECT COUNT(*) FROM attachments WHERE journal=? AND stored_name=?');$st->execute([$journal,basename($path)]);if(!(int)$st->fetchColumn() && is_file($path) && !unlink($path))error_log('SDO deleted attachment cleanup failed');}catch(Throwable $cleanupError){error_log('SDO document deleted; file cleanup deferred: '.$cleanupError->getMessage());}}
    });
}

function sdoDeleteAttachment(PDO $pdo,string $journal,int $id,int $attachmentId,string $snapshot,int $uid): void {
    sdoDocumentLock($pdo,function()use($pdo,$journal,$id,$attachmentId,$snapshot,$uid){
        $pdo->beginTransaction();$path=null;$stored=null;$commitAttempted=false;
        try{
            requireLockedActorRole($pdo,$uid,'editor');
            $row=sdoReadDocument($pdo,$journal,$id,true);
            if(!hash_equals(sdoSnapshot($row,$pdo,$journal),$snapshot))throw new RuntimeException('Документ изменён. Обновите страницу перед удалением вложения.');
            $st=$pdo->prepare('SELECT stored_name FROM attachments WHERE id=? AND journal=? AND record_id=? FOR UPDATE');$st->execute([$attachmentId,$journal,$id]);$stored=$st->fetchColumn();
            if($stored===false)throw new RuntimeException('Вложение не найдено.');
            $path=sdoAttachmentPath($journal,$stored);
            $pdo->prepare('DELETE FROM attachments WHERE id=?')->execute([$attachmentId]);
            logAction($uid,'DELETE','attachment',$attachmentId,"Удалено вложение документа $journal #$id");
            $commitAttempted=true;if(!$pdo->commit())throw new RuntimeException('Не получено подтверждение удаления вложения.');
        }catch(Throwable $e){
            $rollbackConfirmed=false;
            try{if($pdo->inTransaction())$rollbackConfirmed=$pdo->rollBack();}
            catch(Throwable $rollbackError){error_log('SDO attachment delete rollback could not be confirmed: '.$rollbackError->getMessage());}
            if($commitAttempted&&!$rollbackConfirmed){error_log("SDO attachment delete outcome uncertain: $journal #$id attachment #$attachmentId; physical file retained; ".$e->getMessage());throw new RuntimeException('Не удалось подтвердить результат удаления вложения. Файл оставлен на сервере. Обновите документ перед повторной операцией.',0,$e);}
            throw $e;
        }
        try{$st=$pdo->prepare('SELECT COUNT(*) FROM attachments WHERE journal=? AND stored_name=?');$st->execute([$journal,$stored]);
            if($path && !(int)$st->fetchColumn() && is_file($path) && !unlink($path))error_log('SDO attachment cleanup failed');
        }catch(Throwable $cleanupError){error_log('SDO attachment deleted; file cleanup deferred: '.$cleanupError->getMessage());}
    });
}

/** Transfer whole years strictly: any conflict rolls back all seven journals. */
function sdoTransferYear(PDO $pdo,int $year,bool $restore,int $uid): int {
    if($year<1901 || $year>2155 || (!$restore && $year>=(int)date('Y'))) throw new InvalidArgumentException('Архивировать можно только завершённый год.');
    return sdoDocumentLock($pdo,function()use($pdo,$year,$restore,$uid){
        $specs=sdoJournals();
        $pdo->beginTransaction();$count=0;$commitAttempted=false;
        try{
            requireLockedActorRole($pdo,$uid,'admin');
            // Installation and maintenance migrations own DDL. A web operation
            // must never implicitly commit its actor fence or need CREATE grants.
            foreach($specs as $spec)if(!sdoArchiveExists($pdo,$spec['table'].'_archive'))throw new RuntimeException('Архив не подготовлен. Администратору нужно выполнить php bin/migrate.php перед переносом документов.');
            foreach($specs as $journal=>$spec){
                $table=$spec['table'];$archive=$table.'_archive';$src=$restore?$archive:$table;$dst=$restore?$table:$archive;
                $columns=$pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_COLUMN);
                $archiveColumns=$pdo->query("SHOW COLUMNS FROM `$archive`")->fetchAll(PDO::FETCH_COLUMN);
                if($columns!==$archiveColumns)throw new RuntimeException('Структура архива не совпадает с журналом '.$spec['title'].'. Перенос отменён.');
                $st=$pdo->prepare("SELECT id FROM `$src` WHERE year=? FOR UPDATE");$st->execute([$year]);$ids=$st->fetchAll(PDO::FETCH_COLUMN);if(!$ids)continue;
                $st=$pdo->prepare("SELECT s.id FROM `$src` s JOIN `$dst` d ON d.id=s.id OR (d.reg_no=s.reg_no AND d.year=s.year) WHERE s.year=? LIMIT 1 FOR UPDATE");$st->execute([$year]);
                if($st->fetchColumn())throw new RuntimeException('Конфликт номера или ID в журнале «'.$spec['title'].'». Ничего не перенесено; сначала сравните конфликтующие документы.');
                $quoted=implode(',',array_map(fn($c)=>"`$c`",$columns));
                $st=$pdo->prepare("INSERT INTO `$dst` ($quoted) SELECT $quoted FROM `$src` WHERE year=?");$st->execute([$year]);
                if($st->rowCount()!==count($ids))throw new RuntimeException('Количество перенесённых документов не совпало.');
                $st=$pdo->prepare("DELETE FROM `$src` WHERE year=?");$st->execute([$year]);
                if($st->rowCount()!==count($ids))throw new RuntimeException('Количество исходных документов изменилось.');
                $count+=count($ids);
            }
            logAction($uid,$restore?'RESTORE':'ARCHIVE','system',null,($restore?'Восстановлен':'Архивирован')." год $year: $count документов");
            $commitAttempted=true;
            if(!$pdo->commit())throw new RuntimeException('Не получено подтверждение переноса.');
            return $count;
        }catch(Throwable $e){
            $rollbackConfirmed=false;
            try{if($pdo->inTransaction())$rollbackConfirmed=$pdo->rollBack();}
            catch(Throwable $rollbackError){error_log('SDO archive rollback could not be confirmed: '.$rollbackError->getMessage());}
            if($commitAttempted&&!$rollbackConfirmed){error_log('SDO archive outcome uncertain for year '.$year.': '.$e->getMessage());throw new RuntimeException('Не удалось подтвердить результат переноса. Обновите архив и журналы, чтобы проверить расположение документов перед повторной операцией.',0,$e);}
            if($e instanceof PDOException){error_log('SDO archive failed: '.$e->getMessage());throw new RuntimeException('Перенос отменён из-за ошибки базы данных. Документы сохранены в исходном состоянии.');}
            throw $e;
        }
    });
}

