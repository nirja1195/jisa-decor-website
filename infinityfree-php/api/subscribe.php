<?php
/**
 * Newsletter Subscribe Endpoint (POST /newsletter/subscribe)
 */

declare(strict_types=1);

require_csrf();

$input = json_body();
$email = strtolower(trim((string) ($input['ne'] ?? '')));

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
    if (wants_json()) {
        json_response(['success' => false, 'message' => 'Please enter a valid email address.'], 422);
    }
    flash_set('newsletter_error', 'Please enter a valid email address.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/');
}

$now = db_now();
$existing = db_one('SELECT id, is_active FROM subscribers WHERE email = ? LIMIT 1', [$email]);

if ($existing) {
    if (!(int) $existing['is_active']) {
        db_exec('UPDATE subscribers SET is_active = 1, updated_at = ? WHERE id = ?', [$now, $existing['id']]);
    }
    $msg = 'You are subscribed to our newsletter.';
} else {
    db_insert(
        'INSERT INTO subscribers (email, source, is_active, created_at, updated_at) VALUES (?, "website", 1, ?, ?)',
        [$email, $now, $now]
    );
    $msg = 'Thank you for subscribing to our newsletter!';
}

if (wants_json()) {
    json_response(['success' => true, 'message' => $msg]);
}

flash_set('newsletter_success', $msg);
redirect($_SERVER['HTTP_REFERER'] ?? '/');
