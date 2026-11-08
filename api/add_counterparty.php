<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
header('Content-Type: application/json; charset=UTF-8');
ensureMinRole('editor');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { requestError(405, 'Метод не поддерживается'); }
$name = trim((string)($_POST['name'] ?? ''));
$contact = trim((string)($_POST['contact_info'] ?? ''));
if ($name === '' || mb_strlen($name)>255 || strlen($contact)>60000) { requestError(422, 'Проверьте название/ФИО и длину контактной информации'); }

try {
    $pdo->beginTransaction();
    requireLockedActorRole($pdo, (int)$currentUser['id'], 'editor');
    $st = $pdo->prepare('SELECT id FROM counterparties WHERE name=?'); $st->execute([$name]);
    if ($st->fetchColumn()) { $pdo->rollBack(); requestError(409, 'Запись с таким названием/ФИО уже существует'); }
    $pdo->prepare('INSERT INTO counterparties (name, contact_info) VALUES (?, ?)')->execute([$name, $contact]);
    $id = (int)$pdo->lastInsertId();
    logAction($currentUser['id'], 'CREATE', 'counterparties', $id, 'Добавлена запись через форму документа');
    $pdo->commit();
    http_response_code(201);
    echo json_encode(['success'=>true, 'id'=>$id, 'name'=>$name, 'message'=>'Запись добавлена'], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
    error_log('Quick add failed: ' . $e->getMessage());
    if ($e instanceof PDOException && $e->getCode() === '23000') { requestError(409, 'Запись уже существует. Обновите список.'); }
    requestError(500, 'Не удалось добавить запись');
}
