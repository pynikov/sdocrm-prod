<?php
// incoming_dtszn_list.php - List of incoming documents from DTSZN

// Handle Print view first, before any HTML output
require_once __DIR__ . '/../auth.php';
$PAGE_TITLE = getJournalLabel('incoming_dtszn');
ensureLoggedIn();
$isPrint = isset($_GET['print']);
require_once __DIR__ . '/../includes/date_functions.php';
require_once __DIR__ . '/../includes/attachment_display.php';
require_once __DIR__ . '/../includes/pagination.php';
require_once __DIR__ . '/../includes/deadline_helper.php';

ensureLoggedIn();
$isEditor = in_array($currentUser['role'], ['editor', 'admin'], true);

// Handle deletion (only for editors and admins)
if (isset($_POST['delete'])) {
    ensureMinRole('editor');
    requireCsrf();
    require_once __DIR__ . '/../includes/document_service.php';
    $deleteId = filter_var($_POST['delete'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if ($deleteId === false) { requestError(400, 'Некорректный идентификатор документа.'); }
    try {
        sdoDeleteDocument($pdo, 'incoming_dtszn', (int)$deleteId, (int)$currentUser['id']);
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
    header('Location: incoming_dtszn_list.php');
    exit;
}

// Build filter conditions based on GET parameters
$conditions = [];
$params = [];
$yearFilter = $_GET['year'] ?? '';
if ($yearFilter !== '') {
    $yearFilter = filter_var($yearFilter, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1901,'max_range'=>2155]]);
    if ($yearFilter === false) { requestError(422, 'Выберите год от 1901 до 2155.'); }
    $conditions[] = 'inc.year = :year';
    $params[':year'] = $yearFilter;
}

if (isset($_GET['record_id'])) {
    $recordId = filter_var($_GET['record_id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>2147483647]]);
    if ($recordId === false) { requestError(422, 'Некорректный идентификатор документа.'); }
    $conditions[] = 'inc.id = :recordId';
    $params[':recordId'] = $recordId;
}

$searchTerm = trim($_GET['search'] ?? "");
if ($searchTerm !== "") {
    $conditions[] = "(inc.content LIKE :searchlike OR cp.name LIKE :searchlike2)";
    $params[':searchlike'] = "%$searchTerm%";
    $params[':searchlike2'] = "%$searchTerm%";
}
// Status filter
$statusFilter = $_GET['status_id'] ?? "";
if ($statusFilter !== "" && is_numeric($statusFilter)) {
    $conditions[] = "inc.status_id = :statusId";
    $params[':statusId'] = $statusFilter;
}
// Responsible filter (text search)
$respFilter = trim($_GET['responsible'] ?? "");
if ($respFilter !== "") {
    $conditions[] = "r.name LIKE :respName";
    $params[':respName'] = "%$respFilter%";
}

// Deadline filter
$deadlineFilter = $_GET['deadline'] ?? "";
if ($deadlineFilter !== "") {
    $today = date('Y-m-d');
    switch ($deadlineFilter) {
        case '1':
            $conditions[] = "inc.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND COALESCE(s.is_completed,0)=0";
            break;
        case '3':
            $conditions[] = "inc.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY) AND COALESCE(s.is_completed,0)=0";
            break;
        case '7':
            $conditions[] = "inc.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND COALESCE(s.is_completed,0)=0";
            break;
        case '14':
            $conditions[] = "inc.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 14 DAY) AND COALESCE(s.is_completed,0)=0";
            break;
    }
}

// Date range filters
$fromDate = $_GET['from_date'] ?? "";
$toDate = $_GET['to_date'] ?? "";
if ($fromDate !== "") {
    $conditions[] = "inc.reg_date >= :fromDate";
    $params[':fromDate'] = filterDate($fromDate);
}
if ($toDate !== "") {
    $conditions[] = "inc.reg_date <= :toDate";
    $params[':toDate'] = filterDate($toDate);
}

// Get pagination parameters
$currentPage = getCurrentPage();
$limit = getPaginationLimit();
$offset = getPaginationOffset($currentPage, $limit);

// Count total records for pagination
$countSql = "SELECT COUNT(*) FROM incoming_dtszn inc
        LEFT JOIN counterparties cp ON inc.counterparty_id = cp.id
        LEFT JOIN responsibles r ON inc.responsible_id = r.id
        LEFT JOIN statuses s ON inc.status_id = s.id";
if ($conditions) {
    $countSql .= " WHERE " . implode(" AND ", $conditions);
}
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$totalPages = getTotalPages($totalRecords, $limit);
$currentPage = min($currentPage, max(1, (int)$totalPages));
$offset = getPaginationOffset($currentPage, $limit);

// Construct query with pagination
$sql = "SELECT inc.*, cp.name AS ctr_name, r.name AS resp_name, s.name as status_name, s.color as status_color, COALESCE(s.is_completed,0) as status_completed
        FROM incoming_dtszn inc
        LEFT JOIN counterparties cp ON inc.counterparty_id = cp.id
        LEFT JOIN responsibles r ON inc.responsible_id = r.id
        LEFT JOIN statuses s ON inc.status_id = s.id";
if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY inc.year DESC, inc.reg_no DESC, inc.id DESC";
if (!$isPrint) { $sql .= " LIMIT $limit OFFSET $offset"; }
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$docs = $stmt->fetchAll();

// Fetch lookup lists for filters
$allStatuses = $pdo->query("SELECT id, name FROM statuses ORDER BY name")->fetchAll();

// CSV export disabled

// Print view handled at the beginning of the file
require_once __DIR__ . '/../header.php';
?>
<div class="print-branding"><strong><?= h(appSetting('organization_name')) ?></strong><span><?= h(appSetting('app_name')) ?></span><?php if(appSetting('organization_contacts')!==''): ?><span><?= nl2br(h(appSetting('organization_contacts'))) ?></span><?php endif ?></div>
<div class="page-header"><div><h2 class="page-title"><?= h($PAGE_TITLE) ?></h2><p class="page-description">Найдено записей: <?= (int)$totalRecords ?><?php if ($yearFilter !== ''): ?> · Год: <?= (int)$yearFilter ?><?php endif ?><?php if (isset($recordId)): ?> · Выбрана отдельная запись<?php endif ?></p></div><div class="page-actions">
<?php if ($isEditor): ?><a href="incoming_dtszn_form.php" class="btn">Добавить документ</a><?php endif; ?>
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
        <label for="responsible">Исполнитель:</label>
        <input type="text" name="responsible" id="responsible" value="<?= h($respFilter) ?>" placeholder="Поиск по исполнителю...">
    </div>
    <div class="form-group">
        <label for="deadline">Срок исполнения:</label>
        <select name="deadline" id="deadline">
            <option value="">(Все)</option>
            <option value="1" <?= ($deadlineFilter === '1') ? 'selected' : '' ?>>До 1 дня</option>
            <option value="3" <?= ($deadlineFilter === '3') ? 'selected' : '' ?>>До 3 дней</option>
            <option value="7" <?= ($deadlineFilter === '7') ? 'selected' : '' ?>>До 7 дней</option>
            <option value="14" <?= ($deadlineFilter === '14') ? 'selected' : '' ?>>До 14 дней</option>
        </select>
    </div>
    <div class="form-group">
        <label for="from_date">Дата с:</label>
        <input type="date" name="from_date" id="from_date" value="<?= h(formatDateForDatabase($fromDate)) ?>" >
    </div>
    <div class="form-group">
        <label for="to_date">по:</label>
        <input type="date" name="to_date" id="to_date" value="<?= h(formatDateForDatabase($toDate)) ?>" >
    </div>
    <div class="filter-actions">
    <button type="submit" class="btn">Фильтр</button>
    <a class="btn btn-secondary" href="incoming_dtszn_list.php">Очистить</a>
    </div>


</form>

<table class="journal-table journal-incoming_dtszn">
<thead>
    <tr>
        <th>№</th>
        <th>Дата</th>
        <th>От кого поступил</th>
        <th>Исх. № и дата</th>
        <th>Краткое содержание</th>
        <th>Исполнитель</th>
        <th>Срок</th>
        <th>Отметка исполнения</th>
        <th>Вложения</th>
        <th>Статус</th>
        <?php if ($isEditor): ?><th class="table-actions">Действия</th><?php endif; ?>
    </tr>
</thead>
<tbody>
    <?php foreach($docs as $row): 
        $extInfo = "";
        if ($row['ext_number'] || $row['ext_date']) {
            $extInfo = h($row['ext_number']) . ($row['ext_number'] && $row['ext_date'] ? " от " : "") . ($row['ext_date'] ? formatDate($row['ext_date']) : "");
        }
    ?>
    <tr>
        <td><?= h($row['reg_no']) ?>/<?= h($row['year']) ?></td>
        <td><?= formatDate($row['reg_date']) ?></td>
        <td><?= h($row['ctr_name']) ?></td>
        <td><?= $extInfo ?></td>
        <td><?= h($row['content']) ?></td>
        <td><?= h($row['resp_name']) ?></td>
        <td><?= formatDeadlineCell($row['due_date'], (bool)$row['status_completed']) ?></td>
        <td><?= h($row['execution_note']) ?></td>
        <td><?= renderAttachmentColumn($pdo, 'incoming_dtszn', $row['id']) ?></td>
        <td><?= $row['status_id'] ? renderStatusLabel($row['status_id']) : "" ?></td>
        <?php if ($isEditor): ?>
        <td class="table-actions">
            <a href="incoming_dtszn_form.php?id=<?= $row['id'] ?>">✎</a>
            <?= postDeleteForm('incoming_dtszn_list.php', (int)$row['id']) ?>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($docs)): ?>
    <tr><td colspan="<?= $isEditor ? 11 : 10 ?>">Нет записей</td></tr>
    <?php endif; ?>
</tbody>
</table>

<?php
// Display pagination
if (!$isPrint && $totalPages > 1) {
    $queryParams = $_GET;
    unset($queryParams['page']); // Remove page parameter to avoid duplication
    echo renderPagination($currentPage, $totalPages, 'incoming_dtszn_list.php', $queryParams, $totalRecords);
}
?>



<?php renderAttachmentAssets(); ?>
<?php if ($isPrint): ?><script>document.body.classList.add('print-view'); window.addEventListener('load', function () { window.print(); });</script><?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>

