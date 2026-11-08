<?php
// statuses.php - Manage status definitions
//
// Allows administrators to add, edit and delete statuses used across
// journals.  Each status has a name and a colour for display.  A
// status cannot be deleted if it is referenced by any record in the
// system.  Only admins may access this page.

$PAGE_TITLE = "Справочник статусов";
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';

ensureRole('admin');
class StatusRevisionConflictException extends RuntimeException {}
function statusAdministrationSnapshot(array $row): string {
    $values=['id'=>(int)$row['id'],'name'=>(string)$row['name'],'color'=>(string)$row['color'],'is_completed'=>(int)$row['is_completed']];
    return hash_hmac('sha256',json_encode($values,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE),csrfToken());
}
function requireStatusSnapshot(array $row): void {
    if(!is_string($_POST['snapshot']??null) || !hash_equals(statusAdministrationSnapshot($row),$_POST['snapshot'])) {
        throw new StatusRevisionConflictException('Статус изменён другим администратором. Действие отменено. Обновите страницу и сравните название, цвет и отметку завершения.');
    }
}


$saveError = '';
$statusDraft = null;
$newStatus = ['name'=>'', 'color'=>'#3b82f6', 'is_completed'=>0];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete'])) {
    $action = $_POST['action'] ?? '';
    $name = trim((string)($_POST['name'] ?? ''));
    $color = $_POST['color'] ?? '';
    $isCompleted = (string)($_POST['is_completed'] ?? '0');
    $statusDraft = ['id'=>(int)($_POST['id'] ?? 0), 'name'=>$name, 'color'=>$color, 'is_completed'=>$isCompleted==='1'?1:0];
    if ($action === 'add') { $newStatus = $statusDraft; }
    if (!in_array($isCompleted, ['0','1'], true)) { $saveError = 'Некорректная отметка завершения.'; }
    if (!is_string($color) || !preg_match('/^#[0-9A-Fa-f]{6}$/D', $color)) { $saveError = 'Цвет должен иметь формат #RRGGBB.'; }
    if ($name === '' || mb_strlen($name) > 50) { $saveError = 'Название статуса должно содержать от 1 до 50 символов.'; }
    if (!in_array($action, ['add', 'update'], true)) { requestError(400, 'Неизвестное действие.'); }
    if ($saveError === '') {
    try {
        $pdo->beginTransaction();
            requireLockedActorRole($pdo, (int)$currentUser['id'], 'admin');
        if ($action === 'add') {
            $pdo->prepare('INSERT INTO statuses (name, color, is_completed) VALUES (?, ?, ?)')->execute([$name, $color, (int)$isCompleted]);
            $id = (int)$pdo->lastInsertId();
        } else {
            $id = (int)($_POST['id'] ?? 0);
            $st = $pdo->prepare('SELECT id,name,color,is_completed FROM statuses WHERE id=? FOR UPDATE'); $st->execute([$id]);
            $storedStatus=$st->fetch(PDO::FETCH_ASSOC);
            if (!$storedStatus) { throw new StatusRevisionConflictException('Статус больше не существует. Действие отменено.'); }
            requireStatusSnapshot($storedStatus);
            $pdo->prepare('UPDATE statuses SET name=?, color=?, is_completed=? WHERE id=?')->execute([$name, $color, (int)$isCompleted, $id]);
        }
        logAction($currentUser['id'], $action === 'add' ? 'CREATE' : 'UPDATE', 'statuses', $id, 'Изменён статус');
        $pdo->commit();
        header('Location: statuses.php'); exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
        error_log('Status save: ' . $e->getMessage());
        if($e instanceof StatusRevisionConflictException){http_response_code(409);$saveError=$e->getMessage();}
        else $saveError = 'Не удалось сохранить статус. Проверьте, что название уникально.';
    }
    }
}

// Handle deletion via GET
$deleteError = '';
if (isset($_POST['delete'])) {
    $delId = (int)$_POST['delete'];
    require_once __DIR__ . '/../includes/document_service.php';
    try {
        sdoDocumentLock($pdo, function () use ($pdo, $delId, $currentUser) {
            $pdo->beginTransaction();
            try {
                requireLockedActorRole($pdo, (int)$currentUser['id'], 'admin');
                $st=$pdo->prepare('SELECT id,name,color,is_completed FROM statuses WHERE id=? FOR UPDATE');$st->execute([$delId]);
                $storedStatus=$st->fetch(PDO::FETCH_ASSOC);
                if(!$storedStatus)throw new StatusRevisionConflictException('Статус уже удалён. Обновите страницу.');
                requireStatusSnapshot($storedStatus);
                if (hasDocumentReference('status_id', $delId, ['appeals', 'incoming', 'incoming_dtszn', 'internal_docs'])) { throw new RuntimeException('Нельзя удалить: запись используется в документах или архиве.'); }
                $pdo->prepare('DELETE FROM statuses WHERE id=?')->execute([$delId]);
                logAction($currentUser['id'], 'DELETE', 'status', $delId, 'Удалена запись справочника');
                $pdo->commit();
            } catch (Throwable $e) { if ($pdo->inTransaction()) { $pdo->rollBack(); } throw $e; }
        });
        header('Location: statuses.php');
        exit;
    } catch (Throwable $e) {
        if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
        if($e instanceof StatusRevisionConflictException){requestError(409,$e->getMessage());}
        error_log('Dictionary delete failed: ' . $e->getMessage());
        $deleteError = $e instanceof RuntimeException && !($e instanceof PDOException) ? $e->getMessage() : 'Не удалось удалить запись: имеются связанные данные.';
    }
}

// Fetch statuses
$statuses = $pdo->query("SELECT * FROM statuses ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title">Статусы документов</h2><p class="page-description">Название и цвет для списков документов. Завершённые статусы исключаются из контроля просрочек, независимо от названия.</p></div></header>
<?php if ($saveError): ?><div class="alert alert-error"><?= h($saveError) ?></div><?php endif; ?>
<?php if ($deleteError): ?><div class="alert alert-error"><?= h($deleteError) ?></div><?php endif; ?>

<!-- Form to add a new status -->
<section class="panel"><h3 class="section-heading">Новый статус</h3><form method="post" class="filter-form">
    <?= csrfField() ?>
    <input type="hidden" name="action" value="add">
    <div class="form-group">
        <label for="newName">Добавить статус:</label>
        <input class="form-control" type="text" name="name" id="newName" value="<?= h($newStatus['name']) ?>" maxlength="50" placeholder="Название" required>
    </div>
    <div class="form-group">
        <label for="newColor">Цвет:</label>
        <input type="color" name="color" id="newColor" value="<?= h(safeStatusColor($newStatus['color'])) ?>">
    </div>
    <div class="form-group"><label for="newCompleted"><input type="checkbox" name="is_completed" id="newCompleted" value="1" <?= $newStatus['is_completed']?'checked':'' ?>> Завершённый статус: не считать документ просроченным</label></div>
    <button type="submit" class="btn">Добавить</button>
</form></section>

<div class="table-scroll"><table>
<tr><th>Название</th><th>Цвет</th><th>Завершение</th><th colspan="2">Действия</th></tr>
<?php foreach ($statuses as $st): $rowSnapshot=statusAdministrationSnapshot($st); if ($saveError && ($_POST['action'] ?? '')==='update' && $statusDraft && (int)$st['id']===$statusDraft['id']) { $st=array_merge($st,$statusDraft); $rowSnapshot=(string)($_POST['snapshot']??''); } ?>
<tr>
    <td>
      <form id="status-<?= (int)$st['id'] ?>" method="post">
      <?= csrfField() ?>
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="snapshot" value="<?= h($rowSnapshot) ?>">
      <input type="hidden" name="id" value="<?= (int)$st['id'] ?>">
      <input type="text" name="name" value="<?= h($st['name']) ?>" maxlength="50" aria-label="Название статуса" required>
      </form>
    </td>
    <td><input form="status-<?= (int)$st['id'] ?>" type="color" name="color" value="<?= h(safeStatusColor($st['color'])) ?>" aria-label="Цвет статуса"></td>
    <td><label><input form="status-<?= (int)$st['id'] ?>" type="checkbox" name="is_completed" value="1" <?= !empty($st['is_completed'])?'checked':'' ?>> Завершённый</label></td>
    <td><button form="status-<?= (int)$st['id'] ?>" type="submit" class="btn">Сохранить</button></td>
    <td><form method="post" action="statuses.php" class="inline-delete-form" onsubmit="return confirm('Удалить статус? Это действие нельзя отменить.')"><?= csrfField() ?><input type="hidden" name="delete" value="<?= (int)$st['id'] ?>"><input type="hidden" name="snapshot" value="<?= h($rowSnapshot) ?>"><button type="submit" class="delete-link">Удалить</button></form></td>
</tr>
<?php endforeach; ?>
</table></div>

<?php require_once __DIR__ . '/../footer.php'; ?>