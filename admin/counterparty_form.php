<?php
// counterparty_form.php - Form to add or edit a counterparty
$PAGE_TITLE = "Контрагент";
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';

ensureRole('admin');

$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = $editId > 0;
$counterparty = ['name'=>'','inn'=>'','contact_info'=>''];

if ($editing) {
    $st = $pdo->prepare("SELECT * FROM counterparties WHERE id=?");
    $st->execute([$editId]);
    $counterparty = $st->fetch(PDO::FETCH_ASSOC);
    if (!$counterparty) { requestError(404, 'Запись не найдена.'); }
}

$editSnapshot = $editing ? dictionarySnapshot($counterparty) : '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id !== $editId) { requestError(400, 'Не совпадает идентификатор записи.'); }
    $name = trim($_POST['name'] ?? '');
    $inn = trim($_POST['inn'] ?? '');
    $contact_info = trim($_POST['contact_info'] ?? '');
    
    $counterparty = ['name'=>$name, 'inn'=>$inn, 'contact_info'=>$contact_info];
    if ($inn !== '' && !preg_match('/^(?:[0-9]{10}|[0-9]{12})$/D', $inn)) { $errors[] = 'ИНН должен содержать 10 или 12 цифр.'; }
    if (mb_strlen($name) > 255) { $errors[] = 'Название или ФИО слишком длинное (максимум 255 символов).'; }
    if (strlen($contact_info) > 60000) { $errors[] = 'Контактная информация слишком длинная.'; }
    if ($name === '') $errors[] = "Название не может быть пустым.";
    
    if ($name !== '') {
        // Check uniqueness
        $st = $pdo->prepare("SELECT id FROM counterparties WHERE name=?".($id?" AND id<>$id": ""));
        $st->execute([$name]);
        if ($st->fetch()) {
            $errors[] = "Контрагент с таким названием уже существует.";
        }
    }
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            requireLockedActorRole($pdo, (int)$currentUser['id'], 'admin');
            if ($id) {
                $existing = $pdo->prepare('SELECT * FROM counterparties WHERE id=? FOR UPDATE');
                $existing->execute([$id]);
                $lockedRow = $existing->fetch(PDO::FETCH_ASSOC);
                if (!$lockedRow) { throw new RuntimeException('Запись была удалена другим пользователем. Обновите страницу.'); }
                if (!is_string($_POST['snapshot'] ?? null) || !hash_equals(dictionarySnapshot($lockedRow), $_POST['snapshot'])) { throw new RuntimeException('Запись изменена другим пользователем. Ваш ввод сохранён; откройте актуальную запись в новой вкладке и сравните изменения.'); }
                $stmt = $pdo->prepare("UPDATE counterparties SET name=?, inn=?, contact_info=? WHERE id=?");
                $result = $stmt->execute([$name, $inn !== '' ? $inn : null, $contact_info, $id]);
                if ($result) {
                    logAction($currentUser['id'], 'UPDATE', 'counterparty', $id, "Updated counterparty $name");
                } else {
                    $errors[] = "Ошибка при обновлении данных";
                }
            } else {
                $stmt = $pdo->prepare("INSERT INTO counterparties (name, inn, contact_info) VALUES (?, ?, ?)");
                $result = $stmt->execute([$name, $inn !== '' ? $inn : null, $contact_info]);
                if ($result) {
                    $newId = $pdo->lastInsertId();
                    logAction($currentUser['id'], 'CREATE', 'counterparty', $newId, "Created counterparty $name");
                } else {
                    $errors[] = "Ошибка при создании записи";
                }
            }
            
            if (empty($errors)) {
                $pdo->commit();
                header("Location: counterparties.php");
                exit();
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
        error_log('Admin save failed: ' . $e->getMessage());
            $errors[] = $e instanceof RuntimeException && !($e instanceof PDOException) ? $e->getMessage() : 'Не удалось сохранить данные. Проверьте поля и повторите попытку.';
        }
    }
}
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title"><?= $editing ? "Редактировать контрагента" : "Новый контрагент" ?></h2><p class="page-description">Заполните название, реквизиты и контактную информацию.</p></div></header>
<?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach($errors as $e) echo "<li>".h($e)."</li>"; ?></ul></div><?php endif; ?>

<form method="post" class="panel journal-form">
    <?= csrfField() ?>
    <input type="hidden" name="snapshot" value="<?= h(isset($_POST['snapshot']) ? (string)$_POST['snapshot'] : $editSnapshot) ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editId ?>"><?php endif; ?>
    <div class="form-group">
        <label for="name">Название организации:</label>
        <input type="text" name="name" id="name" value="<?= h($counterparty['name']) ?>" required>
    </div>
    <div class="form-group">
        <label for="inn">ИНН:</label>
        <input type="text" name="inn" id="inn" value="<?= h($counterparty['inn']) ?>" placeholder="(необязательно)">
    </div>
    <div class="form-group">
        <label for="contact_info">Контактная информация:</label>
        <textarea name="contact_info" id="contact_info" rows="3" placeholder="Адрес, телефон, email, контактное лицо и т.д."><?= h($counterparty['contact_info']) ?></textarea>
    </div>
    <div class="form-group">
        <div class="form-actions">
            <button type="submit" class="btn"><?= $editing ? "Сохранить" : "Создать" ?></button>
            <a href="counterparties.php" class="btn btn-secondary">Отмена</a>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/../footer.php'; ?>