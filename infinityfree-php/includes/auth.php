<?php
/**
 * Admin Session & Authentication Helpers (password_verify + session hardening)
 */

declare(strict_types=1);

function init_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    $sessName = (string) app_config('session.name', 'JISA_DECOR_SESS');
    $lifetime = (int) app_config('session.lifetime', 7200);

    session_name($sessName);
    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path'     => base_path() ?: '/',
        'domain'   => '',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    @session_start();
}

function admin_user(): ?array
{
    init_session();
    static $cached = false;
    if ($cached !== false) {
        return $cached;
    }

    $uid = (int) ($_SESSION['admin_user_id'] ?? 0);
    if ($uid <= 0) {
        $cached = null;
        return null;
    }

    $user = db_one('SELECT id, name, email, is_admin FROM users WHERE id = ? AND is_admin = 1 LIMIT 1', [$uid]);
    if (!$user) {
        unset($_SESSION['admin_user_id']);
        $cached = null;
        return null;
    }

    $cached = $user;
    return $user;
}

function admin_login(string $email, string $password): bool
{
    init_session();
    $user = db_one('SELECT * FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1', [trim($email)]);
    if (!$user || !(int) ($user['is_admin'] ?? 0)) {
        return false;
    }
    if (!password_verify($password, (string) ($user['password'] ?? ''))) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_user_id'] = (int) $user['id'];
    $_SESSION['admin_logged_in_at'] = time();
    return true;
}

function admin_logout(): void
{
    init_session();
    unset($_SESSION['admin_user_id'], $_SESSION['admin_logged_in_at']);
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    @session_destroy();
}

function require_admin(): array
{
    $user = admin_user();
    if ($user) {
        return $user;
    }
    if (wants_json()) {
        json_response(['success' => false, 'message' => 'Authentication required.'], 401);
    }
    redirect('/admin/login');
}

function admin_enquiry_reminder_stats(): array
{
    if (!db_table_exists('enquiries')) {
        return ['unread' => 0, 'not_connected' => 0, 'not_replied' => 0, 'pending_total' => 0];
    }
    $now = db_now();
    $row = db_one("
        SELECT
            SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) AS unread,
            SUM(CASE WHEN status != 'resolved' AND is_connected = 0 THEN 1 ELSE 0 END) AS not_connected,
            SUM(CASE WHEN status != 'resolved' AND is_replied = 0 THEN 1 ELSE 0 END) AS not_replied,
            SUM(CASE WHEN status != 'resolved' AND (is_read = 0 OR is_connected = 0 OR is_replied = 0 OR (reminder_at IS NOT NULL AND reminder_at <= ?)) THEN 1 ELSE 0 END) AS pending_total
        FROM enquiries
    ", [$now]);
    return [
        'unread'        => (int) ($row['unread'] ?? 0),
        'not_connected' => (int) ($row['not_connected'] ?? 0),
        'not_replied'   => (int) ($row['not_replied'] ?? 0),
        'pending_total' => (int) ($row['pending_total'] ?? 0),
    ];
}
