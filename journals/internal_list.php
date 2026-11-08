<?php
// internal_list.php - List of internal documents
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Handle Print view first, before any HTML output
require_once __DIR__ . '/../auth.php';
$PAGE_TITLE = getJournalLabel('internal');
require_once __DIR__ . '/../includes/date_functions.php';
ensureLoggedIn();
$isPrint = isset($_GET['print']);
require_once __DIR__ . '/../includes/attachment_display.php';
require_once __DIR__ . '/../includes/pagination.php';

ensureLoggedIn();
$isEditor = in_array($currentUser['role'], ['editor', 'admin'], true);

// Handle deletion (only editors/admins)
if (isset($_POST['delete'])) {
    ensureMinRole('editor');
    requireCsrf();
    require_once __DIR__ . '/../includes/document_service.php';
    $deleteId = filter_var($_POST['delete'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if ($deleteId === false) { requestError(400, 'Некорректный идентификатор документа.'); }
    try {
        sdoDeleteDocument($pdo, 'internal', (int)$deleteId, (int)$currentUser['id']);
    } catch (ActorAuthorizationException $e) {
        requestError($e->statusCode(), $e->getMessage());
    } catch (PDOException $e) {
        error_log('Document delete failed: ' . $e->getMessage());
        requestError(500, 'Не удалось удалить документ. Изменения отменены.');
    } catch (RuntimeException $e) {
        requestError(409, $e->getMessage());
    } catch (InvalidArgumentException $e) {
        requestError(400, $e->getMessage());
    }
    header('Location: internal_list.php');
    exit;
}

// Build filters
$conditions = [];
$params = [];
if (isset($_GET['record_id'])) {
    $recordId = filter_var($_GET['record_id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>2147483647]]);
    if ($recordId === false) { requestError(422, 'Некорректный идентификатор документа.'); }
    $conditions[] = 'doc.id = :recordId';
    $params[':recordId'] = $recordId;
}

$yearFilter = $_GET['year'] ?? '';
if ($yearFilter !== '') {
    $yearFilter = filter_var($yearFilter, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1901,'max_range'=>2155]]);
    if ($yearFilter === false) { requestError(422, 'Выберите год от 1901 до 2155.'); }
    $conditions[] = 'doc.year = :year';
    $params[':year'] = $yearFilter;
}

$searchTerm = trim($_GET['search'] ?? "");
if ($searchTerm !== "") {
    $conditions[] = "(doc.content LIKE :searchlike OR r.name LIKE :searchlike2)";
    $params[':searchlike'] = "%$searchTerm%";
    $params[':searchlike2'] = "%$searchTerm%";
}
$statusFilter = $_GET['status_id'] ?? "";
if ($statusFilter !== "" && is_numeric($statusFilter)) {
    $conditions[] = "doc.status_id = :statusId";
    $params[':statusId'] = $statusFilter;
}
$respFilter = trim($_GET['responsible_id'] ?? "");
if ($respFilter !== "") {
    $conditions[] = "r.name LIKE :respFilter";
    $params[':respFilter'] = "%$respFilter%";
}
$fromDate = $_GET['from_date'] ?? "";
$toDate = $_GET['to_date'] ?? "";
if ($fromDate !== "") {
    $conditions[] = "doc.reg_date >= :fromDate";
    $params[':fromDate'] = filterDate($fromDate);
}
if ($toDate !== "") {
    $conditions[] = "doc.reg_date <= :toDate";
    $params[':toDate'] = filterDate($toDate);
}

// Get pagination parameters
$currentPage = getCurrentPage();
$limit = getPaginationLimit();
$offset = getPaginationOffset($currentPage, $limit);

// Count total records for pagination
$countSql = "SELECT COUNT(*) FROM internal_docs doc
        LEFT JOIN responsibles r ON doc.responsible_id = r.id
        LEFT JOIN statuses s ON doc.status_id = s.id";
if ($conditions) {
    $countSql .= " WHERE " . implode(" AND ", $conditions);
}
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$totalPages = getTotalPages($totalRecords, $limit);
$currentPage = min($currentPage, max(1, (int)$totalPages));
$offset = getPaginationOffset($currentPage, $limit);

// Query documents with pagination
$sql = "SELECT doc.*, r.name AS resp_name, s.name as status_name, s.color as status_color, COALESCE(s.is_completed,0) as status_completed
        FROM internal_docs doc
        LEFT JOIN responsibles r ON doc.responsible_id = r.id
        LEFT JOIN statuses s ON doc.status_id = s.id";
if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY doc.year DESC, doc.reg_no DESC, doc.id DESC";
if (!$isPrint) { $sql .= " LIMIT $limit OFFSET $offset"; }
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$docs = $stmt->fetchAll();

// Lookup lists
$allStatuses = $pdo->query("SELECT id, name FROM statuses ORDER BY name")->fetchAll();
$allResponsibles = $pdo->query("SELECT id, name FROM responsibles ORDER BY name")->fetchAll();

// CSV export disabled

// Print view handled at the beginning of the file
require_once __DIR__ . '/../header.php';
?>
<div class="print-branding"><strong><?= h(appSetting('organization_name')) ?></strong><span><?= h(appSetting('app_name')) ?></span><?php if(appSetting('organization_contacts')!==''): ?><span><?= nl2br(h(appSetting('organization_contacts'))) ?></span><?php endif ?></div>
<div class="page-header"><div><h2 class="page-title"><?= h($PAGE_TITLE) ?></h2><p class="page-description">Найдено записей: <?= (int)$totalRecords ?><?php if ($yearFilter !== ''): ?> · Год: <?= (int)$yearFilter ?><?php endif ?><?php if (isset($recordId)): ?> · Выбрана отдельная запись<?php endif ?></p></div><div class="page-actions">
<?php if ($isEditor): ?><a href="internal_form.php" class="btn">Добавить документ</a><?php endif; ?>
<a href="?<?= h(http_build_query(array_merge($_GET, ['print'=>'1']))) ?>" class="btn btn-secondary" target="_blank" rel="noopener">Печать</a>
</div></div>

<form method="get" class="filter-form journal-filters">
<?php if (isset($recordId)): ?><input type="hidden" name="record_id" value="<?= (int)$recordId ?>"><?php endif ?>
<?php if ($yearFilter !== ''): ?><input type="hidden" name="year" value="<?= (int)$yearFilter ?>"><?php endif ?>
    <div class="form-group">
        <label for="search">Поиск:</label>
        <input type="text" name="search" id="search" value="<?= h($searchTerm) ?>" placeholder="Поиск...">
    </div>
    <div class="form-group">
        <label for="status_id">Статус:</label>
        <select name="status_id" id="status_id">
            <option value="">(Все)</option>
            <?php foreach ($allStatuses as $st): ?>
            <option value="<?= $st['id'] ?>" <?= ($statusFilter !== "" && $statusFilter == $st['id']) ? 'selected' : '' ?>>
                <?= h($st['name']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="responsible_id">Исполнитель:</label>
        <input type="text" name="responsible_id" id="responsible_id" value="<?= h($respFilter) ?>" placeholder="Поиск по исполнителю...">
    </div>
    <div class="form-group">
        <label for="from_date">Дата с:</label>
        <input type="date" name="from_date" id="from_date" value="<?= h(formatDateForDatabase($fromDate)) ?>">
    </div>
    <div class="form-group">
        <label for="to_date">по:</label>
        <input type="date" name="to_date" id="to_date" value="<?= h(formatDateForDatabase($toDate)) ?>">
    </div>
    <div class="filter-actions">
    <button type="submit" class="btn">Фильтр</button>
    <a class="btn btn-secondary" href="internal_list.php">Очистить</a>
    </div>


</form>

<table class="journal-table journal-internal">
<thead>
    <tr>
        <th>№</th>
        <th>Дата</th>
        <th>Краткое содержание</th>
        <th>Исполнитель</th>
        <th>Статус</th>
        <th>📎</th>
        <?php if ($isEditor): ?><th class="table-actions">Действия</th><?php endif; ?>
    </tr>
</thead>
<tbody>
    <?php foreach($docs as $row): ?>
    <tr>
        <td><?= h($row['reg_no']) ?>/<?= h($row['year']) ?></td>
        <td><?= formatDate($row['reg_date']) ?></td>
        <td><?= h($row['content']) ?></td>
        <td><?= h($row['resp_name']) ?></td>
        <td><?= $row['status_id'] ? renderStatusLabel($row['status_id']) : "" ?></td>
        <td><?= renderAttachmentColumn($pdo, 'internal', $row['id']) ?></td>
        <?php if ($isEditor): ?>
        <td class="table-actions">
            <a href="internal_form.php?id=<?= $row['id'] ?>">✎</a>
            <?= postDeleteForm('internal_list.php', (int)$row['id']) ?>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($docs)): ?>
    <tr><td colspan="<?= $isEditor ? 7 : 6 ?>">Нет записей</td></tr>
    <?php endif; ?>
</tbody>
</table>

<?php
// Display pagination
if (!$isPrint && $totalPages > 1) {
    $queryParams = $_GET;
    unset($queryParams['page']); // Remove page parameter to avoid duplication
    echo renderPagination($currentPage, $totalPages, 'internal_list.php', $queryParams, $totalRecords);
}
?>

<?php renderAttachmentAssets(); ?>



<?php if ($isPrint): ?><script>document.body.classList.add('print-view'); window.addEventListener('load', function () { window.print(); });</script><?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>

