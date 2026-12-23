<?php
/**
 * JISA DECOR - Configuration Template for InfinityFree Hosting
 *
 * 1. Copy this file to config/config.php (or edit config/config.php directly before upload).
 * 2. Enter your InfinityFree MySQL Hostname (never use 'localhost' on InfinityFree —
 *    copy the exact host shown in VistaPanel -> MySQL Databases, e.g. sql308.infinityfree.com).
 * 3. Never commit production credentials to public git repositories.
 */

return [
    'app' => [
        'name'      => 'Jisa Decor',
        'env'       => 'production', // 'local' or 'production'
        'debug'     => false,
        'timezone'  => 'Asia/Kolkata',
        // Leave empty '' for automatic detection (works at root https://yoursite.com/ or in a subfolder).
        // Set explicitly without trailing slash if behind a proxy, e.g. 'https://jisadecor.infinityfreeapp.com'
        'base_url'  => '',
    ],

    'db' => [
        'host'      => 'sqlXXX.infinityfree.com', // InfinityFree MySQL Hostname (e.g. sql308.infinityfree.com)
        'port'      => 3306,
        'name'      => 'if0_XXXXXXXX_jisa_decor',
        'user'      => 'if0_XXXXXXXX',
        'pass'      => 'YOUR_VPANEL_PASSWORD',
        'charset'   => 'utf8mb4',
    ],

    'session' => [
        'name'      => 'JISA_DECOR_SESS',
        'lifetime'  => 7200, // 2 hours
    ],

    // Optional external SMTP settings (InfinityFree free tier restricts outbound SMTP on some accounts;
    // all form submissions are always saved directly into MySQL first regardless of email delivery).
    'mail' => [
        'enabled'    => false,
        'smtp_host'  => 'smtp-relay.brevo.com',
        'smtp_port'  => 587,
        'smtp_enc'   => 'tls', // 'tls', 'ssl', or 'none'
        'smtp_user'  => '',
        'smtp_pass'  => '',
        'from_email' => 'info@jisadecor.com',
        'from_name'  => 'Jisa Decor Website',
        'to_email'   => 'info@jisadecor.com',
    ],
];
