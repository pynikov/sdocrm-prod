<?php
// counterparties.php - Manage counterparties (organisations)
//
// Admin page for creating and removing records in the `counterparties`
// table.  Before a counterparty can be deleted the system checks
// whether it is referenced by any journal.  Only administrators can
// access this page.

$PAGE_TITLE = "Справочник контрагентов";
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';

ensureRole('admin');

// Filters
$nameFilter = trim($_GET['name'] ?? '');
$innFilter = trim($_GET['inn'] ?? '');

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
                if (hasDocumentReference('counterparty_id', $delId, ['incoming', 'incoming_dtszn', 'outgoing', 'correspondence'])) { throw new RuntimeException('Нельзя удалить: запись используется в документах или архиве.'); }
                $pdo->prepare('DELETE FROM counterparties WHERE id=?')->execute([$delId]);
                logAction($currentUser['id'], 'DELETE', 'counterparty', $delId, 'Удалена запись справочника');
                $pdo->commit();
            } catch (Throwable $e) { if ($pdo->inTransaction()) { $pdo->rollBack(); } throw $e; }
        });
        header('Location: counterparties.php');
        exit;
    } catch (Throwable $e) {
        if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
        error_log('Dictionary delete failed: ' . $e->getMessage());
        $deleteError = $e instanceof RuntimeException && !($e instanceof PDOException) ? $e->getMessage() : 'Не удалось удалить запись: имеются связанные данные.';
    }
}

// Build query with filters
$whereConditions = [];
$params = [];

if ($nameFilter !== '') {
    $whereConditions[] = "name LIKE ?";
    $params[] = "%$nameFilter%";
}

if ($innFilter !== '') {
    $whereConditions[] = "inn LIKE ?";
    $params[] = "%$innFilter%";
}

$whereClause = '';
if (!empty($whereConditions)) {
    $whereClause = ' WHERE ' . implode(' AND ', $whereConditions);
}

// Fetch counterparties with filters
$query = "SELECT * FROM counterparties" . $whereClause . " ORDER BY name";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$counterparties = $stmt->fetchAll();
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title">Контрагенты</h2><p class="page-description">Организации и контакты для работы с документами.</p></div><div class="page-actions"><a href="counterparty_form.php" class="btn">Добавить контрагента</a></div></header>
<?php if ($deleteError): ?><div class="alert alert-error"><?= h($deleteError) ?></div><?php endif; ?>

<!-- Filters -->
<form method="get" class="filters">
    <div class="form-group">
        <label for="name">Название:</label>
        <input type="text" name="name" id="name" value="<?= h($nameFilter) ?>" placeholder="Поиск по названию...">
    </div>
    <div class="form-group">
        <label for="inn">ИНН:</label>
        <input type="text" name="inn" id="inn" value="<?= h($innFilter) ?>" placeholder="Поиск по ИНН...">
    </div>
    <div class="form-group">
        <div>
            <button type="submit" class="btn">🔍 Найти</button>
            <button type="button" class="btn btn-secondary" onclick="clearFilters()">✕ Сбросить</button>
        </div>
    </div>
</form>

<div class="table-scroll"><table>
<tr><th>Название</th><th>ИНН</th><th>Контактная информация</th><th>Действия</th></tr>
<?php foreach ($counterparties as $ctr): ?>
<tr>
    <td><?= h($ctr['name']) ?></td>
    <td><?= h($ctr['inn']) ?></td>
    <td><?= h($ctr['contact_info']) ?></td>
    <td class="table-actions">
        <a href="counterparty_form.php?id=<?= $ctr['id'] ?>" class="edit-link">Редактировать</a>
        <?= postDeleteForm('counterparties.php', (int)$ctr['id']) ?>
    </td>
</tr>
<?php endforeach; ?>
</table></div>

<script>
function clearFilters() {
    window.location.href = 'counterparties.php';
}
</script>

<?php require_once __DIR__ . '/../footer.php'; ?>