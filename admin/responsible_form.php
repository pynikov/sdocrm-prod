<?php
// responsible_form.php - Form to add or edit a responsible person
$PAGE_TITLE = "Исполнитель";
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';

ensureRole('admin');

$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = $editId > 0;
$responsible = ['name'=>'','position'=>'','contact_info'=>'','status'=>'active'];
if ($editing) {
    $st = $pdo->prepare("SELECT * FROM responsibles WHERE id=?");
    $st->execute([$editId]);
    $responsible = $st->fetch(PDO::FETCH_ASSOC);
    if (!$responsible) { requestError(404, 'Запись не найдена.'); }
}

$editSnapshot = $editing ? dictionarySnapshot($responsible) : '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id !== $editId) { requestError(400, 'Не совпадает идентификатор записи.'); }
    $name = trim($_POST['name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $contact_info = trim($_POST['contact_info'] ?? '');
    $status = $_POST['status'] ?? 'active';
    
    $responsible = ['name'=>$name, 'position'=>$position, 'contact_info'=>$contact_info, 'status'=>$status];
    if (!in_array($status, ['active', 'inactive'], true)) { $errors[] = 'Некорректный статус исполнителя.'; }
    if (mb_strlen($position) > 255) { $errors[] = 'Должность слишком длинная.'; }
    if (mb_strlen($name) > 100) { $errors[] = 'Название или ФИО слишком длинное (максимум 100 символов).'; }
    if (strlen($contact_info) > 60000) { $errors[] = 'Контактная информация слишком длинная.'; }
    if ($name === '') $errors[] = "ФИО не может быть пустым.";
    
    if ($name !== '') {
        // Check uniqueness
        $st = $pdo->prepare("SELECT id FROM responsibles WHERE name=?".($id?" AND id<>$id": ""));
        $st->execute([$name]);
        if ($st->fetch()) {
            $errors[] = "Исполнитель с таким ФИО уже существует.";
        }
    }
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            requireLockedActorRole($pdo, (int)$currentUser['id'], 'admin');
            if ($id) {
                $existing = $pdo->prepare('SELECT * FROM responsibles WHERE id=? FOR UPDATE');
                $existing->execute([$id]);
                $lockedRow = $existing->fetch(PDO::FETCH_ASSOC);
                if (!$lockedRow) { throw new RuntimeException('Запись была удалена другим пользователем. Обновите страницу.'); }
                if (!is_string($_POST['snapshot'] ?? null) || !hash_equals(dictionarySnapshot($lockedRow), $_POST['snapshot'])) { throw new RuntimeException('Запись изменена другим пользователем. Ваш ввод сохранён; откройте актуальную запись в новой вкладке и сравните изменения.'); }
                $stmt = $pdo->prepare("UPDATE responsibles SET name=?, position=?, contact_info=?, status=? WHERE id=?");
                $result = $stmt->execute([$name, $position, $contact_info, $status, $id]);
                if ($result) {
                    logAction($currentUser['id'], 'UPDATE', 'responsible', $id, "Updated responsible $name");
                } else {
                    $errors[] = "Ошибка при обновлении данных";
                }
            } else {
                $stmt = $pdo->prepare("INSERT INTO responsibles (name, position, contact_info, status) VALUES (?, ?, ?, ?)");
                $result = $stmt->execute([$name, $position, $contact_info, $status]);
                if ($result) {
                    $newId = $pdo->lastInsertId();
                    logAction($currentUser['id'], 'CREATE', 'responsible', $newId, "Created responsible $name");
                } else {
                    $errors[] = "Ошибка при создании записи";
                }
            }
            
            if (empty($errors)) {
                $pdo->commit();
                header("Location: responsibles.php");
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
<header class="page-header"><div><h2 class="page-title"><?= $editing ? "Редактировать исполнителя" : "Новый исполнитель" ?></h2><p class="page-description">Заполните данные сотрудника и его контактную информацию.</p></div></header>
<?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach($errors as $e) echo "<li>".h($e)."</li>"; ?></ul></div><?php endif; ?>
<form method="post" class="panel journal-form">
    <?= csrfField() ?>
    <input type="hidden" name="snapshot" value="<?= h(isset($_POST['snapshot']) ? (string)$_POST['snapshot'] : $editSnapshot) ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editId ?>"><?php endif; ?>
    <div class="form-group">
        <label for="name">ФИО:</label>
        <input type="text" name="name" id="name" value="<?= h($responsible['name']) ?>" required>
    </div>
    <div class="form-group">
        <label for="position">Должность:</label>
        <input type="text" name="position" id="position" value="<?= h($responsible['position']) ?>">
    </div>
    <div class="form-group">
        <label for="contact_info">Контактная информация:</label>
        <textarea name="contact_info" id="contact_info" rows="3" placeholder="Телефон, email, кабинет и т.д."><?= h($responsible['contact_info']) ?></textarea>
    </div>
    <div class="form-group">
        <label for="status">Статус сотрудника:</label>
        <select name="status" id="status">
            <option value="active" <?= ($responsible['status'] ?? 'active') == 'active' ? 'selected' : '' ?>>Действующий</option>
            <option value="inactive" <?= ($responsible['status'] ?? 'active') == 'inactive' ? 'selected' : '' ?>>Уволенный</option>
        </select>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn"><?= $editing ? "Сохранить" : "Создать" ?></button>
        <a href="responsibles.php" class="btn btn-secondary">Отмена</a>
    </div>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>