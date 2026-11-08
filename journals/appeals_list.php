<?php
// appeals_list.php - List of citizen appeals with filters, search, and actions

// Handle Print view first, before any HTML output
require_once __DIR__ . '/../auth.php';
$PAGE_TITLE = getJournalLabel('appeals');
ensureLoggedIn();
$isPrint = isset($_GET['print']);

$filterFields = ['search','status_id','from_date','to_date','year','reg_no','author','deadline','created_by','record_id'];
if (isset($_POST['save_filter'])) {
    $filterName = trim((string)($_POST['name'] ?? ''));
    if ($filterName === '' || mb_strlen($filterName) > 100) { requestError(422, 'Название фильтра должно содержать от 1 до 100 символов.'); }
    $criteria = [];
    foreach ($filterFields as $field) { if (isset($_POST[$field]) && is_scalar($_POST[$field]) && ($_POST[$field] !== '' || $field === 'year')) { $criteria[$field] = (string)$_POST[$field]; } }
    $pdo->prepare("INSERT INTO saved_filters (user_id, journal, name, criteria) VALUES (?, 'appeals', ?, ?)")->execute([$currentUser['id'], $filterName, json_encode($criteria, JSON_UNESCAPED_UNICODE)]);
    header('Location: appeals_list.php?' . http_build_query(array_merge($criteria, ['saved' => 1])));
    exit;
}
if (isset($_GET['filter_id'])) {
    $st = $pdo->prepare("SELECT criteria FROM saved_filters WHERE id=? AND user_id=? AND journal='appeals'");
    $st->execute([(int)$_GET['filter_id'], $currentUser['id']]);
    $criteria = json_decode($st->fetchColumn() ?: '{}', true);
    if (!is_array($criteria)) { $criteria = []; }
    $criteria = array_intersect_key($criteria, array_flip($filterFields));
    header('Location: appeals_list.php?' . http_build_query($criteria));
    exit;
}

require_once __DIR__ . '/../includes/date_functions.php';
require_once __DIR__ . '/../includes/attachment_display.php';
ensureLoggedIn();

require_once __DIR__ . '/../includes/deadline_helper.php';
require_once __DIR__ . '/../includes/pagination.php';
$minRole = 'observer'; // observers can view
// If user is observer, they shouldn't see edit buttons; if editor or admin, can add/edit
$isEditor = in_array($currentUser['role'], ['editor', 'admin'], true);

// Handle deletion (only admin/editor allowed)
if (isset($_POST['delete'])) {
    ensureMinRole('editor');
    requireCsrf();
    require_once __DIR__ . '/../includes/document_service.php';
    $deleteId = filter_var($_POST['delete'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if ($deleteId === false) { requestError(400, 'Некорректный идентификатор документа.'); }
    try {
        sdoDeleteDocument($pdo, 'appeals', (int)$deleteId, (int)$currentUser['id']);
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
    header('Location: appeals_list.php');
    exit;
}

// Build filter conditions based on GET parameters
$conditions = [];
$params = [];
if (isset($_GET['record_id'])) {
    $recordId = filter_var($_GET['record_id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>2147483647]]);
    if ($recordId === false) { requestError(422, 'Некорректный идентификатор документа.'); }
    $conditions[] = 'a.id = :recordId';
    $params[':recordId'] = $recordId;
}


// Full-text search - расширенный поиск по краткому содержанию и автору обращения
$searchTerm = trim($_GET['search'] ?? "");
if ($searchTerm !== "") {
    $conditions[] = "(a.content LIKE :searchlike OR a.applicant_info LIKE :searchlike2)";
    $params[':searchlike'] = "%$searchTerm%";
    $params[':searchlike2'] = "%$searchTerm%";
}

// Фильтр по автору обращения
$authorFilter = trim($_GET['author'] ?? "");
if ($authorFilter !== "") {
    $conditions[] = "a.applicant_info LIKE :authorlike";
    $params[':authorlike'] = "%$authorFilter%";
}

// Фильтр по срокам исполнения (от даты регистрации)
$deadlineFilter = $_GET['deadline'] ?? "";
if ($deadlineFilter !== "") {
    $today = date('Y-m-d');
    switch ($deadlineFilter) {
        case '1':
            $conditions[] = "DATEDIFF(:today1, a.reg_date) BETWEEN 0 AND 1";
            $params[':today1'] = $today;
            break;
        case '3':
            $conditions[] = "DATEDIFF(:today3, a.reg_date) BETWEEN 0 AND 3";
            $params[':today3'] = $today;
            break;
        case '7':
            $conditions[] = "DATEDIFF(:today7, a.reg_date) BETWEEN 0 AND 7";
            $params[':today7'] = $today;
            break;
        case '14':
            $conditions[] = "DATEDIFF(:today14, a.reg_date) BETWEEN 0 AND 14";
            $params[':today14'] = $today;
            break;
    }
}

// Status filter
$statusFilter = $_GET['status_id'] ?? "";
if ($statusFilter !== "" && is_numeric($statusFilter)) {
    $conditions[] = "a.status_id = :statusId";
    $params[':statusId'] = $statusFilter;
}

// Date range filter
$fromDate = $_GET['from_date'] ?? "";
$toDate = $_GET['to_date'] ?? "";
if ($fromDate !== "") {
    $conditions[] = "a.reg_date >= :fromDate";
    $params[':fromDate'] = filterDate($fromDate);
}
if ($toDate !== "") {
    $conditions[] = "a.reg_date <= :toDate";
    $params[':toDate'] = filterDate($toDate);
}

// Year filter - текущий год по умолчанию
$yearFilter = $_GET['year'] ?? (isset($_GET['record_id']) ? '' : date('Y'));
if ($yearFilter !== '') {
    $yearFilter = filter_var($yearFilter, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1901,'max_range'=>2155]]);
    if ($yearFilter === false) { requestError(422, 'Выберите год от 1901 до 2155.'); }
    $conditions[] = 'a.year = :year';
    $params[':year'] = $yearFilter;
}

// Registration number filter
$regNoFilter = trim($_GET['reg_no'] ?? "");
if ($regNoFilter !== "") {
    $conditions[] = "a.reg_no = :regNo";
    $params[':regNo'] = $regNoFilter;
}

// Created by filter
$createdByFilter = $_GET['created_by'] ?? "";
if ($createdByFilter !== "" && is_numeric($createdByFilter)) {
    $conditions[] = "a.created_by = :createdBy";
    $params[':createdBy'] = $createdByFilter;
}

// Get pagination parameters
$currentPage = getCurrentPage();
$limit = getPaginationLimit();
$offset = getPaginationOffset($currentPage, $limit);

// Count total records for pagination
$countSql = "SELECT COUNT(*) FROM appeals a 
        LEFT JOIN statuses s ON a.status_id = s.id";
if ($conditions) {
    $countSql .= " WHERE " . implode(" AND ", $conditions);
}
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$totalPages = getTotalPages($totalRecords, $limit);
$currentPage = min($currentPage, max(1, (int)$totalPages));
$offset = getPaginationOffset($currentPage, $limit);

// Construct SQL query with pagination
$sql = "SELECT a.*, s.name as status_name, s.color as status_color, COALESCE(s.is_completed,0) as status_completed 
        FROM appeals a 
        LEFT JOIN statuses s ON a.status_id = s.id";
if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
// Optional sorting (e.g., latest first)
$sql .= " ORDER BY a.year DESC, a.reg_no DESC, a.id DESC";
if (!$isPrint) { $sql .= " LIMIT $limit OFFSET $offset"; }
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appeals = $stmt->fetchAll();

// Debug: uncomment to see SQL and results
// echo "SQL: " . $sql . "<br>";
// echo "Params: " . print_r($params, true) . "<br>";
// echo "Results: " . print_r($appeals, true) . "<br>";

// Fetch auxiliary data: statuses list for filter and display
$allStatuses = $pdo->query("SELECT id, name FROM statuses ORDER BY name")->fetchAll();

// Получить все годы из базы данных для фильтра
$availableYears = $pdo->query("SELECT DISTINCT year FROM appeals ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);
if ($yearFilter !== '') { $availableYears[] = $yearFilter; }
$availableYears = array_values(array_unique(array_map('intval', $availableYears))); rsort($availableYears);
require_once __DIR__ . '/../header.php';
?>
<div class="print-branding"><strong><?= h(appSetting('organization_name')) ?></strong><span><?= h(appSetting('app_name')) ?></span><?php if(appSetting('organization_contacts')!==''): ?><span><?= nl2br(h(appSetting('organization_contacts'))) ?></span><?php endif ?></div>
<div class="page-header"><div><h2 class="page-title"><?= h($PAGE_TITLE) ?></h2><p class="page-description">Найдено записей: <?= (int)$totalRecords ?><?php if ($yearFilter !== ''): ?> · Год: <?= (int)$yearFilter ?><?php endif ?><?php if (isset($recordId)): ?> · Выбрана отдельная запись<?php endif ?></p></div><div class="page-actions">
<?php if ($isEditor): ?><a href="appeals_form.php" class="btn">Добавить документ</a><?php endif; ?>
<a href="?<?= h(http_build_query(array_merge($_GET, ['print'=>'1']))) ?>" class="btn btn-secondary" target="_blank" rel="noopener">Печать</a>
</div></div>

<!-- Filter and search form -->
<form method="get" class="filter-form journal-filters">
<?php if (isset($recordId)): ?><input type="hidden" name="record_id" value="<?= (int)$recordId ?>"><?php endif ?>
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
        <label for="from_date">Дата с:</label>
        <input type="date" name="from_date" id="from_date" value="<?= h(formatDateForDatabase($fromDate)) ?>" >
    </div>
    <div class="form-group">
        <label for="to_date">по:</label>
        <input type="date" name="to_date" id="to_date" value="<?= h(formatDateForDatabase($toDate)) ?>" >
    </div>
    <div class="form-group">
        <label for="year">Год:</label>
        <select name="year" id="year">
            <option value="">(Все)</option>
            <?php foreach ($availableYears as $year): ?>
            <option value="<?= $year ?>" <?= ($yearFilter !== "" && $yearFilter == $year) ? 'selected' : '' ?>>
                <?= $year ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="reg_no">Рег. номер:</label>
        <input type="text" name="reg_no" id="reg_no" value="<?= h($regNoFilter) ?>" placeholder="Например: 1, 15-А">
    </div>
    <div class="form-group">
        <label for="deadline">Давность регистрации:</label>
        <select name="deadline" id="deadline">
            <option value="">(Все)</option>
            <option value="1" <?= ($deadlineFilter === '1') ? 'selected' : '' ?>>До 1 дня</option>
            <option value="3" <?= ($deadlineFilter === '3') ? 'selected' : '' ?>>До 3 дней</option>
            <option value="7" <?= ($deadlineFilter === '7') ? 'selected' : '' ?>>До 7 дней</option>
            <option value="14" <?= ($deadlineFilter === '14') ? 'selected' : '' ?>>До 14 дней</option>
        </select>
    </div>
    <div class="filter-actions">
    <button type="submit" class="btn">Фильтр</button>
    <a class="btn btn-secondary" href="appeals_list.php?year=">Очистить</a>
    </div>

    <!-- Print button only (CSV export removed) -->

</form>

<?php
// CSV export removed: disabled in current version


?>



<!-- Appeals table -->
<table class="journal-table journal-appeals">
<thead>
    <tr>
        <th>№</th>
        <th>Дата</th>
        <th>Автор обращения (адрес, телефон)</th>
        <th>Краткое содержание</th>
        <th>Резолюция</th>
        <th>Отметка об исполнении</th>
        <th>Вложения</th>
        <th>Статус</th>
        <?php if ($isEditor): ?><th class="table-actions">Действия</th><?php endif; ?>
    </tr>
</thead>
<tbody>
    <?php foreach ($appeals as $row): 
        $deadlineClass = ''; // No deadline field in appeals table
    ?>
    <tr class="<?= $deadlineClass ?>">
        <td><?= h($row['reg_no']) ?>/<?= h($row['year']) ?></td>
        <td><?= formatDate($row['reg_date']) ?></td>
        <td><?= h($row['applicant_info']) ?></td>
        <td><?= h($row['content']) ?></td>
        <td><?= h($row['resolution']) ?></td>
        <td><?= h($row['execution_note']) ?></td>
        <td><?= renderAttachmentColumn($pdo, 'appeals', $row['id']) ?></td>
        <td><?= $row['status_id'] ? renderStatusLabel($row['status_id']) : "" ?></td>
        <?php if ($isEditor): ?>
        <td class="table-actions">
            <a href="appeals_form.php?id=<?= $row['id'] ?>">✎</a>
            <?= postDeleteForm('appeals_list.php', (int)$row['id']) ?>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($appeals)): ?>
    <tr><td colspan="<?= $isEditor ? 9 : 8 ?>">Нет записей</td></tr>
    <?php endif; ?>
</tbody>
</table>

<?php
// Display pagination
if (!$isPrint && $totalPages > 1) {
    $queryParams = $_GET;
    unset($queryParams['page']); // Remove page parameter to avoid duplication
    echo renderPagination($currentPage, $totalPages, 'appeals_list.php', $queryParams, $totalRecords);
}
?>

<?php if (!empty($_GET['saved'])): ?>
<div class="alert alert-success">Фильтр успешно сохранён.</div>
<?php endif; ?>

<?php
// Load saved filters for this user & journal
$savedFilters = [];
if ($currentUser) {
    $st = $pdo->prepare("SELECT id, name FROM saved_filters WHERE user_id = ? AND journal = 'appeals' ORDER BY name");
    $st->execute([$currentUser['id']]);
    $savedFilters = $st->fetchAll();
}
if ($savedFilters):
?>
<div class="page-actions">
    <strong>Сохранённые фильтры:</strong>
    <?php foreach ($savedFilters as $sf): ?>
        <a href="appeals_list.php?filter_id=<?= $sf['id'] ?>" class="btn btn-secondary"><?= h($sf['name']) ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Hidden form for saving current filter -->
<form id="saveFilterForm" method="post" style="display:none;">
    <?= csrfField() ?>
    <input type="hidden" name="save_filter" value="1">
    <input type="hidden" name="name" id="filterNameInput">
    <input type="hidden" name="journal" value="appeals">
    <!-- filter criteria fields will be appended by JS -->
    <input type="hidden" name="return_url" id="returnUrlInput">
</form>



<!-- Save Filter button (visible to all, but mostly useful for the user themselves) -->
<button class="btn btn-secondary" onclick="
    var name = prompt('Сохранить фильтр как (название):');
    if (name) {
        document.getElementById('filterNameInput').value = name;
        // Copy current filter inputs to hidden form
        var filterForm = document.querySelector('form[method=get]');
        var saveForm = document.getElementById('saveFilterForm');
        if (filterForm) {
            var inputs = filterForm.querySelectorAll('input, select');
            inputs.forEach(function(input) {
                if ((input.type === 'text' || input.type === 'date' || input.tagName.toLowerCase() === 'select' || (input.type === 'hidden' && ['year','record_id'].includes(input.name))) && input.name) {
                    var val = input.value;
                    if (val !== null && (val !== '' || input.name === 'year')) {
                        var hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = input.name;
                        hidden.value = val;
                        saveForm.appendChild(hidden);
                    }
                }
            });
        }
        document.getElementById('returnUrlInput').value = window.location.href;
        saveForm.submit();
    }
">Сохранить фильтр</button>

<?php renderAttachmentAssets(); ?>

<?php if ($isPrint): ?><script>document.body.classList.add('print-view'); window.addEventListener('load', function () { window.print(); });</script><?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>

