<?php
/**
 * Local PHP Built-in Server Router (emulates InfinityFree Apache .htaccess cleanly)
 * Usage: php -S 127.0.0.1:8080 -t infinityfree-php infinityfree-php/router.php
 */

declare(strict_types=1);

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$cleanPath = '/' . ltrim($uriPath, '/');

// Block sensitive files/dirs identically to .htaccess
if (
    preg_match('#^/(config|includes|pages|admin/includes)(/|$)#i', $cleanPath)
    || preg_match('#^/(database\.sql|README_INFINITYFREE\.md|router\.php|\.htaccess)$#i', $cleanPath)
) {
    http_response_code(403);
    exit('Forbidden');
}

// Serve static assets (CSS, JS, images, PDFs, uploads, fonts) directly unless hitting /admin or /api
if (!preg_match('#^/(admin|api)(/|$)#i', $cleanPath)) {
    $file = __DIR__ . $cleanPath;
    if ($cleanPath !== '/' && is_file($file)) {
        return false;
    }
}

require __DIR__ . '/index.php';
