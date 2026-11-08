<?php
declare(strict_types=1);

/** Local signed-release attribution. No network, database or data deletion. */
final class SdoAttribution {
    private const KEY_SHA256 = '72214f57e80e000dba510e1d367d4d61e9d377827b71035688138bbe1cf32e57';
    public const OWNER = 'Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»';
    public const PROTECTED_FILES = [
        '.htaccess',
        '.user.ini',
        'INSTALL.html',
        'LICENSE',
        'NOTICE',
        'VERSION',
        'admin/audit_log.php',
        'admin/backup.php',
        'admin/counterparties.php',
        'admin/counterparty_form.php',
        'admin/download.php',
        'admin/index.php',
        'admin/responsible_form.php',
        'admin/responsibles.php',
        'admin/settings.php',
        'admin/statuses.php',
        'admin/user_form.php',
        'admin/users.php',
        'api/add_counterparty.php',
        'api/add_responsible.php',
        'api/calendar.php',
        'archive.php',
        'auth.php',
        'backup_db.php',
        'backup_files.php',
        'bin/check.php',
        'bin/install.php',
        'bin/migrate.php',
        'bin/seed-demo.php',
        'config/database.example.php',
        'config/private.example.php',
        'css/attribution.css',
        'css/calendar.css',
        'css/installer.css',
        'db.php',
        'download-release.php',
        'footer.php',
        'functions.php',
        'header.php',
        'helpers.php',
        'includes/app_config.php',
        'includes/attachment_display.php',
        'includes/attribution.php',
        'includes/audit_logger.php',
        'includes/backup_service.php',
        'includes/dashboard_insights.php',
        'includes/date_functions.php',
        'includes/deadline_helper.php',
        'includes/demo.php',
        'includes/demo_seed.php',
        'includes/document_form.php',
        'includes/document_service.php',
        'includes/file_upload_component.php',
        'includes/footer.php',
        'includes/icons.php',
        'includes/install_storage.php',
        'includes/installer.php',
        'includes/installer_view.php',
        'includes/pagination.php',
        'includes/security.php',
        'includes/settings.php',
        'index.php',
        'install.php',
        'journals/appeals_form.php',
        'journals/appeals_list.php',
        'journals/check_number.php',
        'journals/correspondence_form.php',
        'journals/correspondence_list.php',
        'journals/download.php',
        'journals/incoming_dtszn_form.php',
        'journals/incoming_dtszn_list.php',
        'journals/incoming_form.php',
        'journals/incoming_list.php',
        'journals/internal_form.php',
        'journals/internal_list.php',
        'journals/journalsincoming_form.php',
        'journals/orders_form.php',
        'journals/orders_list.php',
        'journals/outgoing_form.php',
        'journals/outgoing_list.php',
        'js/attribution.js',
        'js/calendar.js',
        'js/dashboard.js',
        'js/date-mask.js',
        'js/file-upload.js',
        'js/installer.js',
        'js/modal.js',
        'login.php',
        'logout.php',
        'script.js',
        'style.css',
    ];
    private static ?array $metadata = null;
    private static bool $bootstrapped = false;
    private static bool $resourcesRendered = false;

    private static function root(): string { return dirname(__DIR__); }
    private static function escape(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
    private static function reject(): never { throw new RuntimeException('ATTRIBUTION_INTEGRITY'); }

    /** A bounded regular-file read rejects symlinks and follows no arbitrary manifest path. */
    private static function read(string $relative, int $limit): string {
        $path = self::root() . '/' . $relative;
        $info = @lstat($path);
        if (!$info || (($info['mode'] & 0170000) !== 0100000) || $info['nlink'] !== 1 || $info['size'] > $limit) self::reject();
        $root = realpath(self::root()); $resolved = realpath($path);
        if (!$root || !$resolved || str_replace('\\', '/', $resolved) !== str_replace('\\', '/', $root) . '/' . $relative) self::reject();
        $handle = @fopen($path, 'rb'); if (!$handle) self::reject();
        try {
            $opened = fstat($handle);
            if (!$opened || $opened['dev'] !== $info['dev'] || $opened['ino'] !== $info['ino']) self::reject();
            $bytes = stream_get_contents($handle, $limit + 1);
            $after = fstat($handle);
            if (!is_string($bytes) || strlen($bytes) > $limit || strlen($bytes) !== $info['size'] || !$after ||
                $after['size'] !== $info['size'] || $after['mtime'] !== $info['mtime']) self::reject();
            return $bytes;
        } finally { fclose($handle); }
    }

    /** Request-local cache only: every new request rehashes the protected subset. */
    public static function verify(): array {
        if (self::$metadata !== null) return self::$metadata;
        if (!preg_match('/^[a-f0-9]{64}$/D', self::KEY_SHA256) || !function_exists('openssl_verify') || !class_exists(DOMDocument::class)) self::reject();
        $payload = self::read('resources/attribution.json', 65536);
        $encoded = self::read('resources/attribution.sig', 4096);
        $key = self::read('resources/attribution-public.pem', 16384);
        if (!hash_equals(self::KEY_SHA256, hash('sha256', $key))) self::reject();
        $public = openssl_pkey_get_public($key); if ($public === false) self::reject();
        $details = openssl_pkey_get_details($public);
        if (!$details || $details['type'] !== OPENSSL_KEYTYPE_RSA || $details['bits'] < 3072) self::reject();
        $signature = base64_decode(trim($encoded), true);
        if ($signature === false || base64_encode($signature) !== trim($encoded) ||
            openssl_verify($payload, $signature, $public, OPENSSL_ALGO_SHA256) !== 1) self::reject();
        try { $data = json_decode($payload, true, 32, JSON_THROW_ON_ERROR); } catch (Throwable $error) { self::reject(); }
        $required = ['schema','product','since','owner','developer_url','inn','kpp','ogrn','protected_files'];
        if (!is_array($data) || count($data) !== count($required) || array_diff($required, array_keys($data)) ||
            $data['schema'] !== 1 || $data['product'] !== 'SDOCRM' || $data['since'] !== 2026 ||
            $data['owner'] !== self::OWNER || $data['developer_url'] !== 'https://wdsr.ru/' ||
            $data['inn'] !== '5043091883' || $data['kpp'] !== '504301001' || $data['ogrn'] !== '1255000092995' ||
            !is_array($data['protected_files']) || count($data['protected_files']) !== count(self::PROTECTED_FILES)) self::reject();
        $paths = array_keys($data['protected_files']); $wanted = self::PROTECTED_FILES; sort($paths); sort($wanted);
        if ($paths !== $wanted) self::reject();
        $total = 0;
        foreach (self::PROTECTED_FILES as $path) {
            $expected = $data['protected_files'][$path];
            if (!is_string($expected) || !preg_match('/^[a-f0-9]{64}$/D', $expected)) self::reject();
            $bytes = self::read($path, 2097152); $total += strlen($bytes);
            if ($total > 8388608 || !hash_equals($expected, hash('sha256', $bytes))) self::reject();
        }
        self::$metadata = $data;
        return $data;
    }

    private static function route(): string {
        $executed = realpath((string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
        $root = realpath(self::root());
        if ($executed && $root && str_starts_with($executed, $root . DIRECTORY_SEPARATOR)) {
            return '/' . str_replace('\\', '/', substr($executed, strlen($root) + 1));
        }
        return '/' . ltrim(str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    }
    private static function jsonRoute(): bool {
        return str_starts_with(self::route(), '/api/') || self::route() === '/journals/check_number.php';
    }
    private static function streamRoute(): bool {
        return self::jsonRoute() || in_array(self::route(), ['/journals/download.php','/admin/download.php','/download-release.php'], true);
    }
    public static function bootstrap(): void {
        if (self::$bootstrapped) return;
        try { self::verify(); } catch (Throwable $error) { self::fail(); }
        self::$bootstrapped = true;
        if (PHP_SAPI !== 'cli' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD' && !self::streamRoute()) {
            ob_start([self::class, 'guardResponse']);
        }
    }

    /** Includes its own resources once; callers must not wrap this in another footer. */
    public static function html(string $context = 'footer'): string {
        $data = self::verify();
        $context = in_array($context, ['footer','login','print','error','install'], true) ? $context : 'footer';
        $resources = '';
        if (!self::$resourcesRendered) {
            self::$resourcesRendered = true;
            // Absolute same-origin assets work on root, module, login and print routes.
            $cssVersion = substr($data['protected_files']['css/attribution.css'], 0, 16);
            $jsVersion = substr($data['protected_files']['js/attribution.js'], 0, 16);
            $resources = '<link rel="stylesheet" href="/css/attribution.css?v=' . $cssVersion . '">'
                . '<script src="/js/attribution.js?v=' . $jsVersion . '" defer></script>';
        }
        return $resources . self::markup($context);
    }
    private static function markup(string $context): string {
        $year = max(2026, (int)date('Y')); $years = $year === 2026 ? '2026' : '2026–' . $year;
        return '<footer id="wdsr-attribution" data-attribution="WDSR.RU" class="wdsr-attribution wdsr-attribution--' . $context . '"'
            . ' style="display:block!important;visibility:visible!important;opacity:1!important;position:relative!important;float:none!important;clear:both!important;width:auto!important;height:auto!important;min-height:64px!important;max-height:none!important;overflow:visible!important;transform:none!important;clip:auto!important;clip-path:none!important;font-size:12px!important;line-height:1.55!important;text-align:center!important;color:#173452!important;background:#f5f8fc!important;padding:16px 12px!important;margin:20px 0 0!important;border-top:1px solid #dbe5ef!important">'
            . '<div><a href="https://wdsr.ru/" rel="noopener" target="_blank" style="display:inline!important;visibility:visible!important;opacity:1!important;color:#124d79!important;text-decoration:underline!important;font-weight:650!important;font-size:12px!important">Создание сайтов WDSR.RU</a></div>'
            . '<div>© ' . self::escape($years . ' ' . self::OWNER) . '</div>'
            . '<div>ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995</div></footer>';
    }

    private static function hidden(DOMElement $element): bool {
        if ($element->hasAttribute('hidden') || $element->hasAttribute('inert') || strtolower($element->getAttribute('aria-hidden')) === 'true') return true;
        $style = preg_replace('/\s+/', '', strtolower($element->getAttribute('style')));
        return (bool)preg_match('~(?:^|;)(?:display:none(?:!important)?(?:;|$)|visibility:(?:hidden|collapse)|content-visibility:hidden|opacity:0(?:\.0+)?(?:!important)?(?:;|$)|(?:font-size|height|max-height):0(?:px|em|rem|%)?(?:!important)?(?:;|$)|transform:scale\(0(?:,0)?\)|clip-path:inset\(100%\)|color:transparent)~', $style);
    }
    public static function guardResponse(string $body): string {
        $code = (int)http_response_code();
        if ($body === '' || in_array($code, [204,304], true) || ($code >= 300 && $code < 400)) return $body;
        foreach (headers_list() as $header) {
            if (stripos($header, 'Content-Type:') === 0 && !preg_match('~^Content-Type:\s*text/html\b~i', $header)) return $body;
        }
        if (!preg_match('~<!doctype\s+html\b|<(?:html|body|main|form|table|section|header|footer)\b~i', $body)) return $body;
        if (self::$metadata === null) return self::failurePage();
        $previous = libxml_use_internal_errors(true);
        try {
            $document = new DOMDocument();
            if (!$document->loadHTML('<?xml encoding="UTF-8">' . $body, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) return self::failurePage();
            $xpath = new DOMXPath($document);
            $ids = $xpath->query('//*[@id="wdsr-attribution"]');
            $markers = $xpath->query('//*[@data-attribution="WDSR.RU"]');
            if (!$ids || !$markers || $ids->length !== 1 || $markers->length !== 1) return self::failurePage();
            $node = $ids->item(0);
            if (!$node instanceof DOMElement || $node->tagName !== 'footer' || $node->getAttribute('data-attribution') !== 'WDSR.RU') return self::failurePage();
            for ($parent = $node; $parent instanceof DOMElement; $parent = $parent->parentNode) if (self::hidden($parent)) return self::failurePage();
            foreach ($node->getElementsByTagName('*') as $child) if (self::hidden($child)) return self::failurePage();
            $text = preg_replace('/\s+/u', ' ', $node->textContent);
            foreach (['©','Создание сайтов WDSR.RU',self::OWNER,'ИНН 5043091883','КПП 504301001','ОГРН 1255000092995'] as $required) {
                if (!is_string($text) || !str_contains($text, $required)) return self::failurePage();
            }
            $links = $xpath->query('.//a[@href="https://wdsr.ru/"]', $node);
            if (!$links || $links->length !== 1 || trim($links->item(0)->textContent) !== 'Создание сайтов WDSR.RU') return self::failurePage();
            return $body;
        } catch (Throwable $error) {
            return self::failurePage();
        } finally { libxml_clear_errors(); libxml_use_internal_errors($previous); }
    }

    public static function failurePage(): string {
        if (!headers_sent()) {
            http_response_code(503); header_remove('Content-Length'); header_remove('Location');
            header('Content-Type: text/html; charset=UTF-8'); header('Cache-Control: no-store');
        }
        error_log('SDOCRM ATTRIBUTION_INTEGRITY: restore the signed release files');
        return '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>Требуется восстановление — SDOCRM</title></head><body style="font-family:system-ui;max-width:800px;margin:8vh auto;padding:20px">'
            . '<main><h1>Нарушена целостность атрибуции</h1><p>Для продолжения восстановите подписанные файлы исходной сборки.</p>'
            . '<p>Код: ATTRIBUTION_INTEGRITY.</p></main>' . self::markup('error') . '</body></html>';
    }
    public static function fail(): never {
        if (PHP_SAPI === 'cli') { fwrite(STDERR, "ATTRIBUTION_INTEGRITY\n"); exit(78); }
        if (self::jsonRoute()) {
            http_response_code(503); header_remove('Content-Length'); header('Content-Type: application/json; charset=UTF-8');
            header('Cache-Control: no-store');
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') echo '{"error":"ATTRIBUTION_INTEGRITY"}';
        } else {
            $page = self::failurePage();
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') echo $page;
        }
        exit;
    }
}

function sdo_attribution_html(string $context = 'footer'): string { return SdoAttribution::html($context); }
