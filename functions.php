<?php
require_once __DIR__ . '/helpers.php';
function logAction($userId, $action, $objectType, $objectId = null, $details = '') {
    if (function_exists('sdoDemoMode') && sdoDemoMode()) { return; }
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO audit_log (user_id, username, action, table_name, record_id, new_values, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$userId, $_SESSION['username'] ?? 'Система', $action, $objectType, $objectId,
        json_encode(['details' => $details], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
        $_SERVER['REMOTE_ADDR'] ?? '', mb_strcut(mb_convert_encoding((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 'UTF-8', 'UTF-8'), 0, 2000, 'UTF-8')]);
}

function hasDocumentReference(string $column, int $id, array $tables): bool {
    global $pdo;
    $allowed = ['appeals', 'incoming', 'incoming_dtszn', 'internal_docs', 'outgoing', 'correspondence', 'orders'];
    if (!in_array($column, ['status_id', 'responsible_id', 'counterparty_id'], true)) { throw new InvalidArgumentException('Invalid reference column'); }
    foreach ($tables as $table) {
        if (!in_array($table, $allowed, true)) { throw new InvalidArgumentException('Invalid reference table'); }
        foreach ([$table, $table . '_archive'] as $candidate) {
            $check = $pdo->prepare('SELECT 1 FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name=? AND column_name=?');
            $check->execute([$candidate, $column]);
            if (!$check->fetchColumn()) { continue; }
            $check = $pdo->prepare("SELECT 1 FROM `$candidate` WHERE `$column`=? LIMIT 1");
            $check->execute([$id]);
            if ($check->fetchColumn()) { return true; }
        }
    }
    return false;
}

function dictionarySnapshot(array $row): string {
    ksort($row);
    return hash('sha256', json_encode($row, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
}
