<?php
// responsibles.php - Manage responsible executors list
$PAGE_TITLE = "Справочник исполнителей";
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';

ensureRole('admin');

// Handle delete
$deleteError = '';
if (isset($_POST['delete'])) {
    $delId = (int)$_POST['delete'];
    require_once __DIR__ . '/../includes/document_service.php';
    try {
        sdoDocumentLock($pdo, function () use ($pdo, $delId, $currentUser) {
            $pdo->beginTransaction();
            try {
                requireLockedActorRole($pdo, (int)$currentUser['id'], 'admin');
                if (hasDocumentReference('responsible_id', $delId, ['incoming', 'incoming_dtszn', 'internal_docs'])) { throw new RuntimeException('Нельзя удалить: запись используется в документах или архиве.'); }
                $pdo->prepare('DELETE FROM responsibles WHERE id=?')->execute([$delId]);
                logAction($currentUser['id'], 'DELETE', 'responsible', $delId, 'Удалена запись справочника');
                $pdo->commit();
            } catch (Throwable $e) { if ($pdo->inTransaction()) { $pdo->rollBack(); } throw $e; }
        });
        header('Location: responsibles.php');
        exit;
    } catch (Throwable $e) {
        if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
        error_log('Dictionary delete failed: ' . $e->getMessage());
        $deleteError = $e instanceof RuntimeException && !($e instanceof PDOException) ? $e->getMessage() : 'Не удалось удалить запись: имеются связанные данные.';
    }
}

// Filters
$nameFilter = trim($_GET['name'] ?? '');
$positionFilter = trim($_GET['position'] ?? '');
$statusFilter = $_GET['status'] ?? '';

// Build query with filters
$conditions = [];
$params = [];

if ($nameFilter !== '') {
    $conditions[] = "name LIKE :name";
    $params[':name'] = "%$nameFilter%";
}

if ($positionFilter !== '') {
    $conditions[] = "position LIKE :position";
    $params[':position'] = "%$positionFilter%";
}

if ($statusFilter !== '') {
    $conditions[] = "status = :status";
    $params[':status'] = $statusFilter;
}

$whereClause = $conditions ? "WHERE " . implode(" AND ", $conditions) : "";
$sql = "SELECT * FROM responsibles $whereClause ORDER BY name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$responsibles = $stmt->fetchAll();
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title">Исполнители</h2><p class="page-description">Сотрудники и ответственные за документы.</p></div><div class="page-actions"><a href="responsible_form.php" class="btn">Добавить исполнителя</a></div></header>
<?php if ($deleteError): ?><div class="alert alert-error"><?= h($deleteError) ?></div><?php endif; ?>
<!-- Filters -->
<form method="get" class="filters">
    <div class="form-group">
        <label for="name">ФИО:</label>
        <input type="text" name="name" id="name" value="<?= h($nameFilter) ?>" placeholder="Поиск по ФИО...">
    </div>
    <div class="form-group">
        <label for="position">Должность:</label>
        <input type="text" name="position" id="position" value="<?= h($positionFilter) ?>" placeholder="Поиск по должности...">
    </div>
    <div class="form-group">
        <label for="status">Статус:</label>
        <select name="status" id="status">
            <option value="">(Все)</option>
            <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Действующие</option>
            <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Уволенные</option>
        </select>
    </div>
    <div class="form-group">
        <div>
            <button type="submit" class="btn">🔍 Найти</button>
            <button type="button" class="btn btn-secondary" onclick="clearFilters()">✕ Сбросить</button>
        </div>
    </div>
</form>

<div class="table-scroll"><table>
<tr><th>ФИО</th><th>Должность</th><th>Контактная информация</th><th>Статус</th><th>Действия</th></tr>
<?php foreach($responsibles as $resp): ?>
<tr>
    <td><?= h($resp['name']) ?></td>
    <td><?= h($resp['position'] ?? '') ?></td>
    <td><?= h($resp['contact_info'] ?? '') ?></td>
    <td>
        <?php if (($resp['status'] ?? 'active') === 'active'): ?>
            <span class="status-badge status-active">Действующий</span>
        <?php else: ?>
            <span class="status-badge status-inactive">Уволенный</span>
        <?php endif; ?>
    </td>
    <td class="table-actions">
        <a href="responsible_form.php?id=<?= $resp['id'] ?>" title="Редактировать">Редактировать</a>
        <?= postDeleteForm('responsibles.php', (int)$resp['id']) ?>
    </td>
</tr>
<?php endforeach; ?>
</table></div>

<script>
function clearFilters() {
    document.getElementById('name').value = '';
    document.getElementById('position').value = '';
    document.getElementById('status').value = '';
    document.querySelector('form[method=get]').submit();
}
</script>
<?php require_once __DIR__ . '/../footer.php'; ?>