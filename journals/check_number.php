<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../includes/document_service.php';
ensureLoggedIn();
header('Content-Type: application/json; charset=UTF-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { requestError(405, 'Метод не поддерживается'); }
$journal = (string)($_POST['journal'] ?? '');
try { $definition = sdoJournal($journal); } catch (Throwable $e) { requestError(400, 'Неизвестный журнал'); }
$year = filter_var($_POST['year'] ?? 0, FILTER_VALIDATE_INT);
$number = trim((string)($_POST['reg_no'] ?? ''));
if (!$year || $year < 1901 || $year > 2155 || mb_strlen($number)>50) { requestError(422, 'Некорректный год или регистрационный номер'); }
$table = $definition['table'];
$tables = [$table];
if (sdoArchiveExists($pdo, $table . '_archive')) { $tables[] = $table . '_archive'; }
try {
    $exists = false;
    $max = 0;
    foreach ($tables as $candidate) {
        if ($number !== '') {
            $st = $pdo->prepare("SELECT id FROM `$candidate` WHERE reg_no=? AND year=? LIMIT 1");
            $st->execute([$number, $year]);
            $exists = $exists || (bool)$st->fetchColumn();
        }
        $st = $pdo->prepare("SELECT MAX(CAST(reg_no AS UNSIGNED)) FROM `$candidate` WHERE year=? AND reg_no REGEXP '^[0-9]+$'");
        $st->execute([$year]);
        $max = max($max, (int)$st->fetchColumn());
    }
    echo json_encode(['exists'=>$exists, 'suggested_next'=>$max < 2147483647 ? $max + 1 : null]);
} catch (Throwable $e) {
    error_log('Check registration number: ' . $e->getMessage());
    requestError(500, 'Не удалось проверить регистрационный номер');
}
