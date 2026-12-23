<?php
/**
 * Core PHP Shared Helpers (URLs, XSS escaping, CSRF, Uploads, Validation, Pagination, SMTP)
 */

declare(strict_types=1);

date_default_timezone_set((string) app_config('app.timezone', 'Asia/Kolkata'));

function e(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_path(): string
{
    static $basePath = null;
    if ($basePath !== null) {
        return $basePath;
    }

    $configured = rtrim((string) app_config('app.base_url', ''), '/');
    if ($configured !== '') {
        $parsed = parse_url($configured, PHP_URL_PATH);
        $basePath = $parsed ? rtrim($parsed, '/') : '';
        return $basePath;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '/' || $dir === '.' || $dir === '\\') {
        $basePath = '';
    } else {
        // Strip /admin or /api suffix if invoked directly
        $dir = preg_replace('#/(admin|api)(/.*)?$#', '', $dir) ?? $dir;
        $basePath = rtrim($dir, '/');
    }
    return $basePath;
}

function base_url(): string
{
    $configured = rtrim((string) app_config('app.base_url', ''), '/');
    if ($configured !== '') {
        return $configured;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1';
    return $scheme . '://' . $host . base_path();
}

function route_url(string $path = '/'): string
{
    if (preg_match('#^(https?://|mailto:|tel:|javascript:|\#)#i', $path)) {
        return $path;
    }
    $clean = '/' . ltrim($path, '/');
    if ($clean === '//') {
        $clean = '/';
    }
    return base_path() . $clean;
}

function asset_url(?string $path, string $fallback = ''): string
{
    $candidate = trim((string) ($path ?? ''));
    if ($candidate !== '') {
        if (preg_match('#^(https?://|//|data:)#i', $candidate)) {
            return $candidate;
        }
        $rel = ltrim(str_replace('\\', '/', $candidate), '/');
        if (is_file(JISA_ROOT . '/' . $rel)) {
            return base_path() . '/' . $rel;
        }
    }
    $fb = trim($fallback);
    if ($fb !== '') {
        if (preg_match('#^(https?://|//|data:)#i', $fb)) {
            return $fb;
        }
        return base_path() . '/' . ltrim(str_replace('\\', '/', $fb), '/');
    }
    return '';
}

function asset_ver(string $relPath): string
{
    $rel = ltrim(str_replace('\\', '/', $relPath), '/');
    $full = JISA_ROOT . '/' . $rel;
    $v = is_file($full) ? (string) filemtime($full) : '1';
    return base_path() . '/' . $rel . '?v=' . $v;
}

function request_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    $bp = base_path();
    if ($bp !== '' && str_starts_with($path, $bp)) {
        $path = substr($path, strlen($bp)) ?: '/';
    }
    $path = '/' . trim($path, '/');
    return $path === '' ? '/' : $path;
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function wants_json(): bool
{
    $accept = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');
    $xrw = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
    $ct = strtolower($_SERVER['CONTENT_TYPE'] ?? '');
    return str_contains($accept, 'application/json')
        || $xrw === 'xmlhttprequest'
        || str_contains($ct, 'application/json');
}

function json_body(): array
{
    static $parsed = null;
    if ($parsed !== null) {
        return $parsed;
    }
    $ct = strtolower($_SERVER['CONTENT_TYPE'] ?? '');
    if (str_contains($ct, 'application/json')) {
        $raw = file_get_contents('php://input');
        $decoded = json_decode((string) $raw, true);
        if (is_array($decoded)) {
            $parsed = $decoded;
            return $parsed;
        }
    }
    $parsed = $_POST;
    return $parsed;
}

function json_response(array $data, int $status = 200, array $headers = []): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    foreach ($headers as $k => $v) {
        header("{$k}: {$v}");
    }
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function redirect(string $url, int $status = 302): never
{
    $target = preg_match('#^https?://#i', $url) ? $url : route_url($url);
    header("Location: {$target}", true, $status);
    exit;
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        init_session();
    }
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token = null): bool
{
    $submitted = $token
        ?? ($_POST['_token'] ?? null)
        ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!is_string($submitted) || $submitted === '') {
        return false;
    }
    return hash_equals(csrf_token(), $submitted);
}

function require_csrf(): void
{
    if (!verify_csrf()) {
        if (wants_json()) {
            json_response(['success' => false, 'message' => 'Session expired. Please refresh and try again.'], 419);
        }
        flash_set('error', 'Your session expired. Please refresh and try again.');
        $ref = $_SERVER['HTTP_REFERER'] ?? route_url('/');
        header('Location: ' . $ref);
        exit;
    }
}

function flash_set(string $key, mixed $value): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        init_session();
    }
    $_SESSION['_flash'][$key] = $value;
}

function flash_get(string $key, mixed $default = null): mixed
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        init_session();
    }
    $val = $_SESSION['_flash'][$key] ?? $default;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function flash_has(string $key): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        init_session();
    }
    return isset($_SESSION['_flash'][$key]);
}

function set_old_input(array $data): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        init_session();
    }
    unset($data['_token'], $data['password']);
    $_SESSION['_old_input'] = $data;
}

function old(string $key, mixed $default = ''): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        init_session();
    }
    $val = $_SESSION['_old_input'][$key] ?? $default;
    return is_scalar($val) ? (string) $val : '';
}

function clear_old_input(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        unset($_SESSION['_old_input']);
    }
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text) ?? $text;
    $text = trim($text, '-');
    return $text ?: 'item';
}

function headline(string $text): string
{
    $text = str_replace(['_', '-'], ' ', trim($text));
    return ucwords(preg_replace('/\s+/', ' ', $text) ?? $text);
}

function str_limit(?string $text, int $limit = 100, string $end = '...'): string
{
    $s = (string) ($text ?? '');
    if (mb_strlen($s, 'UTF-8') <= $limit) {
        return $s;
    }
    return rtrim(mb_substr($s, 0, $limit, 'UTF-8')) . $end;
}

function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 1) . ' KB';
    }
    return $bytes . ' B';
}

function client_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $parts = explode(',', (string) $_SERVER[$k]);
            return trim($parts[0]);
        }
    }
    return '127.0.0.1';
}

/**
 * Validate and move an uploaded file safely inside JISA_ROOT/assets/...
 * @return array{ok:bool, error?:string, path?:string, filename?:string, original_name?:string, mime_type?:string, size?:int}
 */
function save_uploaded_file(
    array $file,
    string $relativeDir,
    array $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'],
    array $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'],
    int $maxBytes = 10485760,
    string $prefix = ''
): array {
    $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'error' => 'No file uploaded.'];
    }
    if ($err !== UPLOAD_ERR_OK) {
        $msg = match ($err) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Uploaded file exceeds server maximum upload size.',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded.',
            default => 'File upload failed (error code ' . $err . ').',
        };
        return ['ok' => false, 'error' => $msg];
    }

    $tmp = (string) ($file['tmp_name'] ?? '');
    $origName = (string) ($file['name'] ?? 'file');
    $size = (int) ($file['size'] ?? 0);

    if ($tmp === '' || !is_uploaded_file($tmp)) {
        // Fallback check for E2E or already moved tmp
        if ($tmp === '' || !is_file($tmp)) {
            return ['ok' => false, 'error' => 'Invalid upload source.'];
        }
    }

    if ($size <= 0 || $size > $maxBytes) {
        return ['ok' => false, 'error' => 'File size must be less than ' . format_bytes($maxBytes) . '.'];
    }

    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        return ['ok' => false, 'error' => 'Invalid file format. Allowed: ' . strtoupper(implode(', ', $allowedExts))];
    }

    $mime = $file['type'] ?? '';
    if (function_exists('finfo_open')) {
        $finfo = @finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $detected = @finfo_file($finfo, $tmp);
            @finfo_close($finfo);
            if ($detected) {
                $mime = $detected;
            }
        }
    }

    if (!empty($allowedMimes) && !in_array($mime, $allowedMimes, true)) {
        // Permit SVG reported as text/plain or text/xml when .svg is explicitly allowed
        $svgCompat = ($ext === 'svg' && in_array('svg', $allowedExts, true) && in_array($mime, ['text/plain', 'text/xml', 'application/xml', 'image/svg'], true));
        // Permit MP4/WEBM octet-stream fallback only if extension is video
        $vidCompat = (in_array($ext, ['mp4', 'webm', 'ogg'], true) && in_array($mime, ['application/octet-stream', 'video/mp4', 'video/webm', 'video/ogg'], true));
        if (!$svgCompat && !$vidCompat) {
            return ['ok' => false, 'error' => 'File content MIME type (' . $mime . ') is not permitted.'];
        }
    }

    $cleanDir = trim(str_replace('\\', '/', $relativeDir), '/');
    $destDir = JISA_ROOT . '/' . $cleanDir;
    if (!is_dir($destDir) && !@mkdir($destDir, 0775, true)) {
        return ['ok' => false, 'error' => 'Unable to create upload folder.'];
    }

    $baseName = slugify(pathinfo($origName, PATHINFO_FILENAME));
    $rand = bin2hex(random_bytes(3));
    $prefixPart = $prefix !== '' ? slugify($prefix) . '-' : '';
    $filename = $prefixPart . $baseName . '-' . time() . '-' . $rand . '.' . $ext;
    $destPath = $destDir . '/' . $filename;

    $moved = is_uploaded_file($tmp) ? @move_uploaded_file($tmp, $destPath) : @rename($tmp, $destPath);
    if (!$moved && !@copy($tmp, $destPath)) {
        return ['ok' => false, 'error' => 'Failed to store uploaded file on disk.'];
    }

    return [
        'ok'            => true,
        'path'          => $cleanDir . '/' . $filename,
        'filename'      => $filename,
        'original_name' => $origName,
        'mime_type'     => $mime,
        'size'          => @filesize($destPath) ?: $size,
    ];
}

function paginate_meta(int $total, int $perPage, int $currentPage): array
{
    $perPage = max(1, $perPage);
    $totalPages = max(1, (int) ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return [
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'offset'       => $offset,
    ];
}

function pagination_html(array $meta, array $queryParams = [], string $baseUrl = ''): string
{
    if (($meta['total_pages'] ?? 1) <= 1) {
        return '';
    }
    $cur = (int) $meta['current_page'];
    $last = (int) $meta['total_pages'];
    $makeUrl = function (int $p) use ($queryParams, $baseUrl): string {
        $q = array_merge($queryParams, ['page' => $p]);
        $qs = http_build_query($q);
        return ($baseUrl ?: request_path()) . ($qs ? '?' . $qs : '');
    };
    $html = '<nav aria-label="Pagination"><ul class="pagination pagination-sm mb-0" style="gap:4px;">';
    if ($cur > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . e(route_url($makeUrl($cur - 1))) . '">&laquo;</a></li>';
    }
    $start = max(1, $cur - 2);
    $end = min($last, $cur + 2);
    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $cur ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . e(route_url($makeUrl($i))) . '">' . $i . '</a></li>';
    }
    if ($cur < $last) {
        $html .= '<li class="page-item"><a class="page-link" href="' . e(route_url($makeUrl($cur + 1))) . '">&raquo;</a></li>';
    }
    $html .= '</ul></nav>';
    return $html;
}

/**
 * Normalize PHP $_FILES multi-upload array into list of single-file arrays.
 */
function normalize_files_array(?array $files): array
{
    if (!$files || !isset($files['name'])) {
        return [];
    }
    if (!is_array($files['name'])) {
        return ((int) ($files['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) ? [] : [$files];
    }
    $out = [];
    foreach ($files['name'] as $idx => $name) {
        if ((int) ($files['error'][$idx] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $out[] = [
            'name'     => $name,
            'type'     => $files['type'][$idx] ?? '',
            'tmp_name' => $files['tmp_name'][$idx] ?? '',
            'error'    => $files['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
            'size'     => $files['size'][$idx] ?? 0,
        ];
    }
    return $out;
}

/**
 * Lightweight pure-PHP SMTP socket mailer (optional; never throws/blocks user form responses).
 */
function send_smtp_mail(string $subject, string $htmlBody): bool
{
    $mailCfg = app_config('mail', []);
    if (empty($mailCfg['enabled']) || empty($mailCfg['smtp_host']) || empty($mailCfg['to_email'])) {
        return false;
    }

    $host = (string) $mailCfg['smtp_host'];
    $port = (int) ($mailCfg['smtp_port'] ?? 587);
    $enc = strtolower((string) ($mailCfg['smtp_enc'] ?? 'tls'));
    $user = (string) ($mailCfg['smtp_user'] ?? '');
    $pass = (string) ($mailCfg['smtp_pass'] ?? '');
    $from = (string) ($mailCfg['from_email'] ?? 'info@jisadecor.com');
    $fromName = (string) ($mailCfg['from_name'] ?? 'Jisa Decor');
    $to = (string) $mailCfg['to_email'];

    try {
        $target = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $ctx = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
        $fp = @stream_socket_client($target, $errno, $errstr, 6, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) {
            return false;
        }
        stream_set_timeout($fp, 6);

        $read = static function () use ($fp): string {
            $resp = '';
            while ($line = fgets($fp, 515)) {
                $resp .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $resp;
        };
        $cmd = static function (string $c) use ($fp, $read): string {
            fwrite($fp, $c . "\r\n");
            return $read();
        };

        $read();
        $cmd('EHLO jisadecor.com');
        if ($enc === 'tls') {
            $tlsResp = $cmd('STARTTLS');
            if (str_starts_with($tlsResp, '220')) {
                @stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                $cmd('EHLO jisadecor.com');
            }
        }
        if ($user !== '' && $pass !== '') {
            $cmd('AUTH LOGIN');
            $cmd(base64_encode($user));
            $cmd(base64_encode($pass));
        }
        $cmd("MAIL FROM:<{$from}>");
        $cmd("RCPT TO:<{$to}>");
        $cmd('DATA');
        $headers = implode("\r\n", [
            "From: {$fromName} <{$from}>",
            "To: <{$to}>",
            "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=",
            "MIME-Version: 1.0",
            "Content-Type: text/html; charset=UTF-8",
        ]);
        fwrite($fp, $headers . "\r\n\r\n" . $htmlBody . "\r\n.\r\n");
        $read();
        $cmd('QUIT');
        fclose($fp);
        return true;
    } catch (Throwable $e) {
        return false;
    }
}
