<?php
/**
 * Catalogue Lead Capture + PDF Download Endpoint (/catalogue/{id}/download)
 */

declare(strict_types=1);

$catalogueId = (int) ($catalogueId ?? 0);
$catalogue = db_one('SELECT * FROM catalogues WHERE id = ? LIMIT 1', [$catalogueId]);
if (!$catalogue) {
    if (wants_json()) {
        json_response(['success' => false, 'message' => 'Catalogue not found.'], 404);
    }
    http_response_code(404);
    exit('Catalogue not found.');
}

$pdfRel = ltrim(str_replace('\\', '/', (string) ($catalogue['pdf_path'] ?? '')), '/');
$filePath = $pdfRel !== '' ? JISA_ROOT . '/' . $pdfRel : '';

if (is_post()) {
    require_csrf();
    $input = json_body();
    $name = trim((string) ($input['name'] ?? ''));
    $rawPhone = trim((string) ($input['phone'] ?? ''));
    $city = trim((string) ($input['city'] ?? ''));

    $errors = [];
    if (mb_strlen($name) < 2 || mb_strlen($name) > 255) {
        $errors['name'][] = $name === '' ? 'Please enter your full name.' : 'Name must be at least 2 characters.';
    }
    if ($rawPhone === '') {
        $errors['phone'][] = 'Please enter your mobile number.';
    } elseif (preg_match('/[a-zA-Z]/', $rawPhone)) {
        $errors['phone'][] = 'Phone number must not contain letters.';
    } else {
        $cleaned = preg_replace('/[\s\-\(\)]+/', '', $rawPhone);
        if (str_starts_with((string) $cleaned, '+91')) {
            $cleaned = substr((string) $cleaned, 3);
        }
        if (!preg_match('/^[6-9]\d{9}$/', (string) $cleaned)) {
            $errors['phone'][] = 'Please enter a valid 10-digit Indian mobile number (with optional +91 prefix).';
        }
    }
    if (mb_strlen($city) < 2 || mb_strlen($city) > 255) {
        $errors['city'][] = $city === '' ? 'Please enter your city.' : 'City must be at least 2 characters.';
    }

    if (!empty($errors)) {
        $first = reset($errors)[0] ?? 'Please check your input.';
        if (wants_json()) {
            json_response(['success' => false, 'message' => $first, 'errors' => $errors], 422);
        }
        flash_set('error', $first);
        redirect('/catalogue');
    }

    if (!$filePath || !is_file($filePath)) {
        if (wants_json()) {
            json_response(['success' => false, 'message' => 'Requested catalogue PDF file could not be found on the server.'], 404);
        }
        flash_set('error', 'Catalogue PDF file not found.');
        redirect('/catalogue');
    }

    $normalizedPhone = preg_replace('/[\s\-\(\)]+/', '', $rawPhone);
    if (str_starts_with((string) $normalizedPhone, '+91')) {
        $normalizedPhone = substr((string) $normalizedPhone, 3);
    }

    $tz = new DateTimeZone('Asia/Kolkata');
    $nowDt = new DateTimeImmutable('now', $tz);
    $fiveSecAgo = $nowDt->modify('-5 seconds')->format('Y-m-d H:i:s');
    $now = $nowDt->format('Y-m-d H:i:s');

    $recentDup = db_val(
        'SELECT COUNT(*) FROM catalogue_downloads WHERE catalogue_id = ? AND phone = ? AND downloaded_at >= ?',
        [$catalogueId, $normalizedPhone, $fiveSecAgo],
        0
    );

    if ((int) $recentDup === 0) {
        db_insert(
            'INSERT INTO catalogue_downloads (catalogue_id, name, phone, city, ip_address, downloaded_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$catalogueId, $name, $normalizedPhone, $city, client_ip(), $now, $now, $now]
        );
        db_exec('UPDATE catalogues SET download_count = download_count + 1, updated_at = ? WHERE id = ?', [$now, $catalogueId]);
    }

    if (wants_json()) {
        json_response([
            'success'      => true,
            'message'      => 'Thank you! Your catalogue PDF download has started.',
            'download_url' => route_url('/catalogue/' . $catalogueId . '/download?direct=1'),
            'filename'     => basename($filePath),
        ]);
    }

    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
}

// GET download
if (!$filePath || !is_file($filePath)) {
    flash_set('error', 'Catalogue PDF file not found.');
    redirect('/catalogue');
}

if (empty($_GET['direct'])) {
    $now = db_now();
    db_insert(
        'INSERT INTO catalogue_downloads (catalogue_id, name, phone, city, ip_address, downloaded_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [$catalogueId, $_GET['name'] ?? null, $_GET['phone'] ?? null, $_GET['city'] ?? null, client_ip(), $now, $now, $now]
    );
    db_exec('UPDATE catalogues SET download_count = download_count + 1, updated_at = ? WHERE id = ?', [$now, $catalogueId]);
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;
