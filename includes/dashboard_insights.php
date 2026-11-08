<?php
/** Work requiring attention, across all years. Never uses labels as SQL identifiers. */
function getDashboardInsights(PDO $pdo): array {
    global $BASE_URL;
    $result = ['overdue_count'=>0,'due_soon_count'=>0,'unassigned_count'=>0,'items'=>[],'available'=>true];
    try {
        $counts = [];
        $rows = [];
        foreach (['incoming','incoming_dtszn'] as $journal) {
            $counts[] = "SELECT SUM(d.due_date<CURDATE()) AS overdue_count, SUM(d.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 7 DAY)) AS due_soon_count, SUM(d.responsible_id IS NULL) AS unassigned_count FROM `$journal` d LEFT JOIN statuses s ON s.id=d.status_id WHERE COALESCE(s.is_completed,0)=0";
            $rows[] = "SELECT '$journal' AS journal,d.id,d.reg_no,d.year,d.content AS subject,d.due_date,(d.due_date<CURDATE()) AS is_overdue FROM `$journal` d LEFT JOIN statuses s ON s.id=d.status_id WHERE COALESCE(s.is_completed,0)=0 AND d.due_date IS NOT NULL AND d.due_date<=DATE_ADD(CURDATE(),INTERVAL 7 DAY)";
        }
        foreach ($pdo->query(implode(' UNION ALL ', $counts))->fetchAll(PDO::FETCH_ASSOC) as $row) {
            foreach (['overdue_count','due_soon_count','unassigned_count'] as $key) $result[$key]+=(int)($row[$key]??0);
        }
        $result['items']=$pdo->query(implode(' UNION ALL ', $rows).' ORDER BY due_date,journal,reg_no LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result['items'] as &$row) {
            $row['is_overdue']=(bool)$row['is_overdue'];
            $row['url']=rtrim((string)($BASE_URL??''),'/').'/journals/'.$row['journal'].'_list.php?'.http_build_query(['record_id'=>(int)$row['id']]);
        }
        unset($row);
    } catch (PDOException $error) {
        error_log('Dashboard attention data unavailable: '.$error->getCode());
        $result=['overdue_count'=>0,'due_soon_count'=>0,'unassigned_count'=>0,'items'=>[],'available'=>false];
    }
    return $result;
}
