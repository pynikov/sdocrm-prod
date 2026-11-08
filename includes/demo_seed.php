<?php
declare(strict_types=1);
/** Synthetic business records for an explicitly selected NEW training installation.
 * Caller owns transaction, fresh-schema initialization, credentials and public-demo markers.
 */
function sdoSeedDemoData(PDO $pdo, int $adminId, string $root, string $storage): array {
    if (!$pdo->inTransaction() || $adminId < 1) throw new RuntimeException('Учебное наполнение требует транзакцию новой установки.');
    $map=['appeals'=>'appeals','incoming'=>'incoming','incoming_dtszn'=>'incoming_dtszn','internal'=>'internal_docs','outgoing'=>'outgoing','correspondence'=>'correspondence','orders'=>'orders'];
    foreach (array_merge(array_values($map),array_map(static fn($t)=>$t.'_archive',array_values($map)),['attachments','responsibles','counterparties','calendar_tasks','audit_log','saved_filters']) as $table) {
        if ((int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn()!==0) throw new RuntimeException('Учебный пример создаётся только в новой пустой установке.');
    }
    $app=realpath($root);$private=realpath($storage);
    if(!$app||!$private||$private===$app||str_starts_with($private.DIRECTORY_SEPARATOR,$app.DIRECTORY_SEPARATOR)||is_link($storage)) throw new RuntimeException('Для учебных файлов нужно отдельное приватное хранилище.');
    $upload=$private.'/uploads';
    if(!is_dir($upload)&&!mkdir($upload,0700))throw new RuntimeException('Не удалось создать учебное хранилище.');
    if(is_link($upload)||realpath($upload)!==$upload)throw new RuntimeException('Небезопасное учебное хранилище.');
    $created=[];$summary=['documents'=>0,'archived_documents'=>0,'attachments'=>0,'tasks'=>0,'created_files'=>[]];
    $insert=static function(string $table,array $values)use($pdo):int{
        $columns=array_column($pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_ASSOC),'Field');
        $values=array_intersect_key($values,array_flip($columns));
        $fields=implode(',',array_map(static fn($v)=>'`'.$v.'`',array_keys($values)));
        $pdo->prepare('INSERT INTO `'.$table.'` ('.$fields.') VALUES ('.implode(',',array_fill(0,count($values),'?')).')')->execute(array_values($values));
        return isset($values['id'])?(int)$values['id']:(int)$pdo->lastInsertId();
    };
    try {
        $parties=[];
        foreach(['Учебная компания «Меридиан»','Демо-партнёр «Контур»','Учебный центр «Горизонт»','Демо-поставщик «Вектор»','Учебная служба «Спектр»','Демо-компания «Атлас»'] as $i=>$name) {
            $parties[]=$insert('counterparties',['name'=>$name,'inn'=>null,'contact_info'=>'Вымышленная организация. Контакт: office'.($i+1).'@example.invalid']);
        }
        $people=[];
        foreach([['Анна Демонстрационная','Делопроизводитель'],['Михаил Учебный','Руководитель отдела'],['Елена Примерова','Специалист'],['Иван Макетов','Секретарь'],['Ольга Тестовая','Архивариус'],['Сергей Образцов','Координатор']] as $i=>$person){
            $people[]=$insert('responsibles',['name'=>$person[0],'position'=>$person[1],'contact_info'=>'Учебный контакт: employee'.($i+1).'@example.invalid','status'=>$i===5?'inactive':'active']);
        }
        $statuses=$pdo->query('SELECT id,is_completed FROM statuses ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        if(count($statuses)<3)throw new RuntimeException('Сначала создайте стандартные статусы новой установки.');
        $completedStatus=null;foreach($statuses as $status)if(!empty($status['is_completed'])){$completedStatus=(int)$status['id'];break;}
        if($completedStatus===null)throw new RuntimeException('Нужен завершённый статус для учебного архива.');
        $today=new DateTimeImmutable('today');$now=$today->format('Y-m-d').' 10:00:00';
        $subjects=['Запрос документов для заключения договора','Согласование графика поставки','Подготовка ответа на обращение','Организация рабочего совещания','Проверка комплектности документов','Изменение контактных данных','Направление отчёта о выполнении работ','Согласование плана мероприятий','Получение закрывающих документов','Обновление регламента документооборота','Ответ на запрос учебного партнёра','Передача материалов в архив'];
        $attach=static function(string $journal,int $id,string $date,bool $versioned=false)use($pdo,$insert,$upload,$adminId,&$created,&$summary):void {
            $dir=$upload.'/'.$journal;if(!is_dir($dir)&&!mkdir($dir,0700))throw new RuntimeException('Не удалось создать папку учебных файлов.');
            if(is_link($dir)||realpath($dir)!==$dir)throw new RuntimeException('Небезопасная папка вложений.');
            $group=null;
            for($version=1;$version<=($versioned?2:1);$version++){
                $stored='training-'.$id.'-v'.$version.'.txt';$path=$dir.'/'.$stored;
                $h=fopen($path,'xb');if(!$h)throw new RuntimeException('Учебный файл уже существует.');$created[]=$path;
                try{if(!chmod($path,0600))throw new RuntimeException('Не удалось закрыть учебный файл.');$bytes="SDOCRM — учебный документ\nТолько вымышленные данные. Не является рабочим или юридическим документом.\nЖурнал: $journal\nЗапись: $id\nВерсия: $version\n";if(fwrite($h,$bytes)!==strlen($bytes)||!fflush($h))throw new RuntimeException('Не удалось записать учебный файл.');}finally{fclose($h);}
                $attachment=$insert('attachments',['journal'=>$journal,'record_id'=>$id,'group_id'=>$group,'orig_name'=>'Учебный документ '.$id.'.txt','stored_name'=>$stored,'version'=>$version,'uploaded_by'=>$adminId,'uploaded_at'=>$date]);
                if($group===null){$group=$attachment;$pdo->prepare('UPDATE attachments SET group_id=? WHERE id=?')->execute([$group,$attachment]);}
                $summary['attachments']++;
            }
        };
        foreach($map as $journal=>$table){
            for($i=1;$i<=28;$i++){
                $date=$today->modify('-'.(($i-1)*11).' days');$completed=!empty($statuses[($i-1)%count($statuses)]['is_completed']);
                $text=$subjects[($i-1)%count($subjects)].'. Учебная запись № '.$i.'. Все участники и обстоятельства вымышлены.';
                $row=['reg_no'=>$i,'year'=>(int)$date->format('Y'),'reg_date'=>$date->format('Y-m-d'),'order_date'=>$date->format('Y-m-d'),'counterparty_id'=>$parties[($i-1)%count($parties)],'ext_number'=>'ДЕМО-'.sprintf('%03d',$i),'ext_date'=>$date->format('Y-m-d'),'applicant_info'=>'Учебный заявитель № '.$i.' · applicant'.$i.'@example.invalid','content'=>$text,'subject'=>$text,'resolution'=>'Учебная резолюция: рассмотреть и подготовить ответ.','responsible_id'=>$i%5===0?null:$people[($i-1)%5],'due_date'=>$today->modify(($i%4===0?'+3':($i%4===1?'-4':($i%4===2?'+10':'-1'))).' days')->format('Y-m-d'),'execution_note'=>$completed?'Учебное поручение выполнено.':'','status_id'=>(int)$statuses[($i-1)%count($statuses)]['id'],'created_by'=>$adminId,'updated_by'=>$adminId,'created_at'=>$date->format('Y-m-d').' 10:00:00','updated_at'=>$date->format('Y-m-d').' 10:00:00'];
                $id=$insert($table,$row);$summary['documents']++;
                if($i%4===0)$attach($journal,$id,$date->format('Y-m-d').' 10:00:00',$i===4);
            }
            for($i=1;$i<=5;$i++){
                $date=$today->modify('-1 year')->modify('-'.$i.' days');
                $row=['id'=>1000+$i,'reg_no'=>$i,'year'=>(int)$date->format('Y'),'reg_date'=>$date->format('Y-m-d'),'order_date'=>$date->format('Y-m-d'),'counterparty_id'=>$parties[$i%count($parties)],'ext_number'=>'АРХ-ДЕМО-'.$i,'ext_date'=>$date->format('Y-m-d'),'applicant_info'=>'Учебный заявитель архива № '.$i,'content'=>'Архивный учебный документ № '.$i.'. Вымышленные данные.','subject'=>'Учебный приказ об организации работы № '.$i,'resolution'=>'Завершено и передано в учебный архив.','responsible_id'=>$people[$i%5],'execution_note'=>'Учебная работа завершена.','status_id'=>(int)$statuses[2]['id'],'created_by'=>$adminId,'updated_by'=>$adminId,'created_at'=>$date->format('Y-m-d').' 10:00:00','updated_at'=>$date->format('Y-m-d').' 10:00:00'];
                $row['status_id']=$completedStatus;
                $id=$insert($table.'_archive',$row);$summary['archived_documents']++;
                if($i===1)$attach($journal,$id,$date->format('Y-m-d').' 10:00:00');
            }
        }
        foreach($pdo->query('SELECT id FROM users ORDER BY id')->fetchAll(PDO::FETCH_COLUMN) as $uid){
            foreach([[-1,'Проверить входящие документы'],[0,'Подготовить ответы по обращениям'],[0,'Уточнить исполнителей по документам'],[2,'Согласовать план работы'],[7,'Подготовить документы к архивированию']] as $task){
                $insert('calendar_tasks',['user_id'=>(int)$uid,'task_date'=>$today->modify(($task[0]>=0?'+':'').$task[0].' days')->format('Y-m-d'),'title'=>$task[1],'description'=>'Учебная задача. В публичной демонстрации изменение недоступно.']);$summary['tasks']++;
            }
        }
        $insert('audit_log',['user_id'=>$adminId,'username'=>'Учебный администратор','action'=>'CREATE','table_name'=>'incoming','record_id'=>1,'old_values'=>null,'new_values'=>json_encode(['note'=>'Учебный пример истории. Посетительские действия здесь не записываются.'],JSON_UNESCAPED_UNICODE),'ip_address'=>'192.0.2.10','user_agent'=>'Учебный пример','created_at'=>$now]);
        $insert('saved_filters',['user_id'=>$adminId,'journal'=>'appeals','name'=>'Все учебные обращения','criteria'=>'{"year":""}']);
        $summary['created_files']=$created;return $summary;
    }catch(Throwable $e){foreach($created as $path)if(is_file($path)&&!is_link($path))@unlink($path);throw $e;}
}
