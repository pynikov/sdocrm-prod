<?php
require_once __DIR__ . '/../auth.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function calendarResponse(array $data, int $status = 200): void {
    http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit;
}
function calendarTaskRevision(array $task, int $ownerId): string {
    $snapshot=['id'=>(int)$task['id'],'user_id'=>$ownerId,'task_date'=>(string)$task['task_date'],'title'=>(string)$task['title'],'description'=>(string)($task['description']??'')];
    return hash_hmac('sha256',json_encode($snapshot,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE),csrfToken());
}
if (!$currentUser) calendarResponse(['error'=>'Необходим вход в систему.'],401);
$userId = (int)$currentUser['id'];
$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET','POST','PUT','DELETE'], true)) {
    header('Allow: GET, POST, PUT, DELETE'); calendarResponse(['error'=>'Метод не поддерживается.'],405);
}
try {
    if ($method === 'GET') {
        $year = filter_var($_GET['year'] ?? date('Y'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1900,'max_range'=>2100]]);
        $month = filter_var($_GET['month'] ?? date('n'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>12]]);
        if (!$year || !$month) calendarResponse(['error'=>'Некорректный год или месяц.'],422);
        $start = new DateTimeImmutable(sprintf('%04d-%02d-01',$year,$month));
        $stmt = $pdo->prepare('SELECT id, task_date, title, description FROM calendar_tasks WHERE user_id=? AND task_date>=? AND task_date<? ORDER BY task_date,id');
        $stmt->execute([$userId,$start->format('Y-m-d'),$start->modify('+1 month')->format('Y-m-d')]);
        $tasks=$stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach($tasks as &$task){$task['revision']=calendarTaskRevision($task,$userId);}unset($task);
        calendarResponse(['tasks'=>$tasks]);
    }
    requireCsrf();
    $raw = file_get_contents('php://input');
    if (strlen($raw)>65536) calendarResponse(['error'=>'Слишком большой запрос.'],413);
    $input = json_decode($raw,true);
    if (!is_array($input) || json_last_error()!==JSON_ERROR_NONE) calendarResponse(['error'=>'Некорректный JSON.'],400);
    if ($method !== 'POST') {
        $id = filter_var($input['id'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        if (!$id) calendarResponse(['error'=>'Некорректный номер задачи.'],422);
    }
    // Finish input validation before acquiring any transactional actor/object locks.
    if ($method !== 'DELETE') {
        $date=$input['task_date']??null; $title=$input['title']??null; $description=$input['description']??'';
        if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date)) calendarResponse(['error'=>'Укажите дату в формате ГГГГ-ММ-ДД.'],422);
        $parsed=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
        if (!$parsed || $parsed->format('Y-m-d')!==$date || $date<'1900-01-01' || $date>'2100-12-31') calendarResponse(['error'=>'Дата не существует или находится вне допустимого диапазона.'],422);
        if (!is_string($title) || trim($title)==='' || mb_strlen(trim($title))>255) calendarResponse(['error'=>'Название должно содержать от 1 до 255 символов.'],422);
        if (!is_string($description) || mb_strlen($description)>10000) calendarResponse(['error'=>'Описание должно содержать не больше 10000 символов.'],422);
    }
    // Every authenticated role may edit its own personal tasks; the fence blocks queued revoked sessions.
    $pdo->beginTransaction();
    requireLockedActorRole($pdo,$userId,'observer');
    if ($method !== 'POST') {
        $stmt=$pdo->prepare('SELECT id, task_date, title, description FROM calendar_tasks WHERE id=? AND user_id=? FOR UPDATE');
        $stmt->execute([$id,$userId]);
        $currentTask=$stmt->fetch(PDO::FETCH_ASSOC);
        if (!$currentTask) {
            $pdo->rollBack();
            calendarResponse(['error'=>'Задача не найдена.'],404);
        }
        if (!is_string($input['revision']??null) || !hash_equals(calendarTaskRevision($currentTask,$userId),$input['revision'])) {
            $pdo->rollBack();
            calendarResponse(['error'=>'Задача изменена в другой вкладке. Ваши изменения не сохранены. Обновите список и откройте актуальную задачу.'],409);
        }
    }
    if ($method === 'DELETE') {
        $stmt=$pdo->prepare('DELETE FROM calendar_tasks WHERE id=? AND user_id=?');$stmt->execute([$id,$userId]);
        $pdo->commit();
        calendarResponse(['success'=>true]);
    }
    if ($method === 'POST') {
        $stmt=$pdo->prepare('INSERT INTO calendar_tasks (user_id,task_date,title,description) VALUES (?,?,?,?)');
        $stmt->execute([$userId,$date,trim($title),$description]);$id=(int)$pdo->lastInsertId();
    } else {
        $stmt=$pdo->prepare('UPDATE calendar_tasks SET task_date=?,title=?,description=? WHERE id=? AND user_id=?');
        $stmt->execute([$date,trim($title),$description,$id,$userId]);
    }
    $revision=calendarTaskRevision(['id'=>$id,'task_date'=>$date,'title'=>trim($title),'description'=>$description],$userId);
    $pdo->commit();
    calendarResponse(['success'=>true,'id'=>$id,'revision'=>$revision],$method==='POST'?201:200);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($e instanceof ActorAuthorizationException) calendarResponse(['error'=>$e->getMessage()],$e->statusCode());
    error_log('Calendar request failed: '.$e->getMessage());
    calendarResponse(['error'=>'Не удалось выполнить запрос. Попробуйте позже.'],500);
}
