<?php
require_once __DIR__.'/date_functions.php';
/** Deadlines are dates, compared at midnight in the application's timezone. */
function getDeadlineStatus($dueDate,$isCompleted=false){
    if(!$dueDate||$isCompleted)return ['class'=>'deadline-normal','badge'=>'','text'=>''];
    try{$due=new DateTimeImmutable(formatDateForDatabase($dueDate));}catch(InvalidArgumentException $e){return ['class'=>'deadline-normal','badge'=>'','text'=>'Некорректная дата'];}
    $days=(int)(new DateTimeImmutable('today'))->diff($due)->format('%r%a');
    if($days<0)return ['class'=>'deadline-overdue','badge'=>'overdue','text'=>'Просрочено на '.abs($days).' дн.'];
    if($days<=1)return ['class'=>'deadline-urgent','badge'=>'urgent','text'=>$days===0?'Сегодня':'Завтра'];
    if($days<=3)return ['class'=>'deadline-warning','badge'=>'warning','text'=>"Через $days дн."];
    return ['class'=>'deadline-normal','badge'=>'','text'=>"Через $days дн."];
}
function formatDeadlineCell($dueDate,$isCompleted=false){
    if(!$dueDate)return '-';$status=getDeadlineStatus($dueDate,$isCompleted);
    $html=htmlspecialchars(formatDateForDisplay($dueDate),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
    if($status['badge'])$html.=' <span class="deadline-badge '.$status['badge'].'">'.$status['text'].'</span>';
    return $html;
}
function getDeadlineRowClass($dueDate,$isCompleted=false){return getDeadlineStatus($dueDate,$isCompleted)['class'];}
function sdoDeadlineRows(PDO $pdo,bool $overdue,int $daysAhead,int $limit):array{
    $limit=max(1,min(1000,$limit));$daysAhead=max(0,min(3650,$daysAhead));$queries=[];$params=[];
    // Only these journals have due_date. Completion uses the shared statuses table.
    foreach(['incoming','incoming_dtszn'] as $table){
        $range=$overdue?'d.due_date < CURDATE()':"d.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL $daysAhead DAY)";
        $queries[]="SELECT '$table' AS type,d.id,d.reg_no AS registration_number,d.content AS subject,d.due_date,COALESCE(s.name,'') AS status FROM `$table` d LEFT JOIN statuses s ON s.id=d.status_id WHERE $range AND COALESCE(s.is_completed,0)=0";
    }
    return $pdo->query(implode(' UNION ALL ',$queries)." ORDER BY due_date,id LIMIT $limit")->fetchAll(PDO::FETCH_ASSOC);
}
function getUpcomingDeadlines($pdo,$daysAhead=7,$limit=10){return sdoDeadlineRows($pdo,false,(int)$daysAhead,(int)$limit);}
function getOverdueItems($pdo,$limit=10){return sdoDeadlineRows($pdo,true,0,(int)$limit);}
function getDeadlineStatistics($pdo){
    $stats=['overdue'=>0,'urgent'=>0,'warning'=>0,'normal'=>0];
    foreach(['incoming','incoming_dtszn'] as $table){
        $sql="SELECT SUM(d.due_date<CURDATE()) AS overdue,SUM(d.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 1 DAY)) AS urgent,SUM(d.due_date BETWEEN DATE_ADD(CURDATE(),INTERVAL 2 DAY) AND DATE_ADD(CURDATE(),INTERVAL 3 DAY)) AS warning,SUM(d.due_date BETWEEN DATE_ADD(CURDATE(),INTERVAL 4 DAY) AND DATE_ADD(CURDATE(),INTERVAL 7 DAY)) AS normal FROM `$table` d LEFT JOIN statuses s ON s.id=d.status_id WHERE d.due_date IS NOT NULL AND COALESCE(s.is_completed,0)=0";
        $row=$pdo->query($sql)->fetch(PDO::FETCH_ASSOC);foreach($stats as $key=>$value)$stats[$key]+=(int)$row[$key];
    }
    return $stats;
}

