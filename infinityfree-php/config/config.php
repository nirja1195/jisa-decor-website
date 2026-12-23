<?php
/**
 * JISA DECOR - Active Runtime Configuration
 * Update these values before uploading to InfinityFree (see config/config.example.php).
 */

return [
    'app' => [
        'name'      => 'Jisa Decor',
        'env'       => 'local',
        'debug'     => false,
        'timezone'  => 'Asia/Kolkata',
        'base_url'  => '',
    ],

    'db' => [
        'host'      => '127.0.0.1',
        'port'      => 3306,
        'name'      => 'jisa_decor',
        'user'      => 'root',
        'pass'      => '',
        'charset'   => 'utf8mb4',
    ],

    'session' => [
        'name'      => 'JISA_DECOR_SESS',
        'lifetime'  => 7200,
    ],

    'mail' => [
        'enabled'    => false,
        'smtp_host'  => '',
        'smtp_port'  => 587,
        'smtp_enc'   => 'tls',
        'smtp_user'  => '',
        'smtp_pass'  => '',
        'from_email' => 'info@jisadecor.com',
        'from_name'  => 'Jisa Decor Website',
        'to_email'   => 'info@jisadecor.com',
    ],
];
