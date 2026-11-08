<?php
// users.php - List and manage user accounts (admin only)
$PAGE_TITLE = "Пользователи";
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';

ensureRole('admin');

// Handle delete user (except self)
$deleteError = '';
if (isset($_POST['delete'])) {
    $delId = (int)$_POST['delete'];
    require_once __DIR__ . '/../includes/document_service.php';
    try {
        sdoDocumentLock($pdo, function () use ($pdo, $delId, $currentUser) {
            $pdo->beginTransaction();
            try {
                $admins = $pdo->query("SELECT id FROM users WHERE role='admin' ORDER BY id FOR UPDATE")->fetchAll(PDO::FETCH_COLUMN);
                requireLockedActorRole($pdo, (int)$currentUser['id'], 'admin');
                if ($delId === (int)$currentUser['id']) { throw new RuntimeException('Нельзя удалить собственную учётную запись.'); }
                if (in_array($delId, array_map('intval', $admins), true) && count($admins) <= 1) { throw new RuntimeException('Нельзя удалить последнего администратора.'); }
                $st = $pdo->prepare('SELECT username FROM users WHERE id=? FOR UPDATE'); $st->execute([$delId]);
                $deletedUsername = $st->fetchColumn();
                if ($deletedUsername === false) { throw new RuntimeException('Пользователь уже удалён. Обновите страницу.'); }
                // LIKE archives have no foreign keys; mirror active ON DELETE SET NULL before deleting the user.
                foreach (sdoJournals() as $spec) {
                    $archive = $spec['table'] . '_archive';
                    if (!sdoArchiveExists($pdo, $archive)) { continue; }
                    foreach (['created_by', 'updated_by'] as $column) {
                        $pdo->prepare("UPDATE `$archive` SET `$column`=NULL WHERE `$column`=?")->execute([$delId]);
                    }
                }
                // Preserve readable historical identities even in older rows without a username snapshot.
                $pdo->prepare("UPDATE audit_log SET username=? WHERE user_id=? AND (username IS NULL OR username='')")->execute([$deletedUsername, $delId]);
                $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$delId]);
                logAction($currentUser['id'], 'DELETE', 'users', $delId, 'Удалён пользователь ' . $deletedUsername . '; архивные ссылки на автора очищены');
                $pdo->commit();
            } catch (Throwable $e) { if ($pdo->inTransaction()) { $pdo->rollBack(); } throw $e; }
        });
        header('Location: users.php');
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        if ($e instanceof ActorAuthorizationException) { requestError($e->statusCode(), $e->getMessage()); }
        error_log('User delete: ' . $e->getMessage());
        $deleteError = $e instanceof RuntimeException && !($e instanceof PDOException) ? $e->getMessage() : 'Нельзя удалить пользователя: имеются связанные данные.';
    }
}

// Fetch users list
$users = $pdo->query("SELECT id, username, name, role FROM users ORDER BY name")->fetchAll();
require_once __DIR__ . '/../header.php';
?>
<header class="page-header"><div><h2 class="page-title">Пользователи</h2><p class="page-description">Учётные записи сотрудников и роли доступа.</p></div><div class="page-actions"><a href="user_form.php" class="btn">Добавить пользователя</a></div></header>
<?php if ($deleteError): ?><div class="alert alert-error"><?= h($deleteError) ?></div><?php endif; ?>
<div class="table-scroll"><table>
<tr><th>Имя пользователя</th><th>ФИО</th><th>Роль</th><th>Действия</th></tr>
<?php foreach($users as $u): ?>
<tr>
    <td><?= h($u['username']) ?></td>
    <td><?= h($u['name']) ?></td>
    <td><?= h($ROLE_NAMES[$u['role']]) ?></td>
    <td class="table-actions">
        <a href="user_form.php?id=<?= $u['id'] ?>">Редактировать</a>
        <?php if ($u['id'] != $currentUser['id']): ?>
        <?= postDeleteForm('users.php', (int)$u['id']) ?>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table></div>
<?php require_once __DIR__ . '/../footer.php'; ?>