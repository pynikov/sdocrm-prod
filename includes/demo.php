<?php
/** Public synthetic demo boundary. Loading this module performs no I/O. */
function sdoDemoFlag(string $name): bool {
    $value = defined($name) ? constant($name) : getenv($name);
    return in_array($value, [true, 1, '1'], true);
}
function sdoDemoMode(): bool { return sdoDemoFlag('SDO_DEMO_MODE'); }
function sdoPublicDemo(): bool { return sdoDemoMode() && sdoDemoFlag('SDO_PUBLIC_DEMO'); }
function sdoDemoAccounts(): array {
    return ['admin'=>['username'=>'demo.admin','label'=>'Администратор'],
        'editor'=>['username'=>'demo.editor','label'=>'Редактор'],
        'observer'=>['username'=>'demo.observer','label'=>'Наблюдатель']];
}
function sdoDemoDatabase(): string {
    return (string)(defined('SDO_DEMO_DATABASE') ? SDO_DEMO_DATABASE : (getenv('SDO_DEMO_DATABASE') ?: ''));
}
function sdoDemoAllowedDatabase(string $name): bool {
    return preg_match('/^sdocrm_(?:public_)?demo(?:_[a-z0-9]+)*$/D', $name) === 1;
}
/** Called before company settings, authentication and every business read. */
function sdoRequireSyntheticDemo(PDO $pdo): void {
    if (!sdoDemoMode()) {
        if (sdoDemoFlag('SDO_PUBLIC_DEMO')) { requestError(503, 'Конфигурация демонстрации недоступна.'); }
        return;
    }
    try {
        $expected = sdoDemoDatabase();
        if (!sdoDemoAllowedDatabase($expected)) { throw new RuntimeException('Invalid demo database allowlist'); }
        $actual = (string)$pdo->query('SELECT DATABASE()')->fetchColumn();
        if (!hash_equals($expected, $actual)) { throw new RuntimeException('Demo database mismatch'); }
        $stmt = $pdo->query("SELECT setting_key,setting_value FROM settings WHERE setting_key IN ('demo_dataset_marker','demo_synthetic_only')");
        $markers = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        if (($markers['demo_dataset_marker'] ?? '') !== 'sdocrm-public-demo-v1' || ($markers['demo_synthetic_only'] ?? '') !== '1') {
            throw new RuntimeException('Synthetic demo marker missing');
        }
    } catch (Throwable $error) {
        error_log('SDO demo boundary rejected: ' . ($error instanceof PDOException ? 'database unavailable' : $error->getMessage()));
        requestError(503, 'Демонстрация временно недоступна. Рабочие данные не открывались.');
    }
}
function sdoDemoGuardRequest(PDO $pdo): void {
    sdoRequireSyntheticDemo($pdo);
    if (!sdoDemoMode() || PHP_SAPI === 'cli') { return; }
    // Use the executed file, not an alias containing duplicate slashes or dot segments.
    $entry = realpath($_SERVER['SCRIPT_FILENAME'] ?? '');
    $script = str_replace('\\', '/', $entry !== false ? $entry : ($_SERVER['SCRIPT_NAME'] ?? ''));
    $script = preg_replace('~(\.php)/.*$~D', '$1', $script);
    $script = preg_replace('~/+~', '/', $script);
    // Backups contain infrastructure/configuration and are never public demo data.
    if (preg_match('~/(?:admin/(?:backup|download)|backup_db|backup_files)\.php$~D', $script)) {
        requestError(403, 'Резервные копии и экспорт базы недоступны в публичной демонстрации.');
    }
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    $authPost = $method === 'POST' && in_array(basename($script), ['login.php','logout.php'], true);
    if (!in_array($method, ['GET','HEAD','OPTIONS'], true) && !$authPost) {
        requestError(403, 'Демонстрация доступна только для просмотра. Изменения не сохраняются.');
    }
}
function sdoDemoSessionValid(array $user): bool {
    $account = sdoDemoAccounts()[$user['role']] ?? null;
    return is_array($account) && $user['username'] === $account['username']
        && ($_SESSION['demo_database'] ?? null) === sdoDemoDatabase()
        && ($_SESSION['demo_dataset'] ?? null) === 'sdocrm-public-demo-v1'
        && is_string($_SESSION['session_token'] ?? null) && strlen($_SESSION['session_token']) === 64;
}
/** Bounded operational counters only: no visitor headers, raw IPs, credentials or business writes. */
function sdoDemoReserveLoginAttempt(): int {
    $window = 300;
    if (!sdoDemoMode()) { return 0; }
    if (!defined('SDO_STORAGE_DIR')) { return $window; }
    $storage = realpath(SDO_STORAGE_DIR);
    if (!$storage) { return $window; }
    $directory = $storage . '/demo-operational';
    if (is_link($directory) || (!is_dir($directory) && !@mkdir($directory,0700)) || !@chmod($directory,0700)) { return $window; }
    $resolved = realpath($directory);
    if (!$resolved || str_replace('\\','/',$resolved) !== str_replace('\\','/',$directory)) { return $window; }
    $path = $directory . '/login-budget.json';
    if (is_link($path)) { return $window; }
    $handle = @fopen($path,'c+b');
    if (!$handle) { return $window; }
    $locked = false;
    try {
        if (!@chmod($path,0600) || !flock($handle,LOCK_EX)) { return $window; }
        $locked = true;
        $opened = fstat($handle); $entry = @lstat($path);
        if (!$opened || !$entry || ($opened['mode'] & 0170000) !== 0100000 || $opened['nlink'] !== 1
            || $opened['dev'] !== $entry['dev'] || $opened['ino'] !== $entry['ino'] || $opened['size'] > 65536) { return $window; }
        $bytes = stream_get_contents($handle,65537);
        if (!is_string($bytes) || strlen($bytes)>65536) { return $window; }
        $now = time();
        $state = $bytes === '' ? ['started'=>$now,'total'=>0,'sources'=>[]] : json_decode($bytes,true);
        if (!is_array($state) || !is_int($state['started']??null) || !is_int($state['total']??null)
            || $state['total']<0 || !is_array($state['sources']??null) || count($state['sources'])>256 || $state['started']>$now) { return $window; }
        if ($state['started'] <= $now-$window) { $state=['started'=>$now,'total'=>0,'sources'=>[]]; }
        foreach ($state['sources'] as $key=>$count) {
            if (!is_string($key) || !preg_match('/^[a-f0-9]{64}$/D',$key) || !is_int($count) || $count<0 || $count>60) { return $window; }
        }
        $source = hash('sha256',(string)($_SERVER['REMOTE_ADDR']??'unknown'));
        $retry = max(1,$state['started']+$window-$now);
        if ($state['total']>=600 || ($state['sources'][$source]??0)>=60
            || (!isset($state['sources'][$source]) && count($state['sources'])>=256)) { return $retry; }
        $state['total']++; $state['sources'][$source]=($state['sources'][$source]??0)+1;
        $json = json_encode($state,JSON_THROW_ON_ERROR);
        rewind($handle);
        if (!ftruncate($handle,0) || fwrite($handle,$json)!==strlen($json) || !fflush($handle)) { return $window; }
        return 0;
    } catch (Throwable $error) { return $window; }
    finally { if ($locked) { flock($handle,LOCK_UN); } fclose($handle); }
}
