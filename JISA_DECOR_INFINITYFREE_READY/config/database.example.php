<?php
/**
 * JISA DECOR – InfinityFree Database Configuration Template
 *
 * Setup Instructions:
 * 1. Copy this file to config/database.php inside your uploaded htdocs/ folder.
 * 2. Replace the placeholder values below with your exact InfinityFree
 *    VistaPanel -> MySQL Databases credentials.
 * 3. IMPORTANT: On InfinityFree, NEVER use 'localhost' as the host.
 *    Always use the exact hostname from VistaPanel (e.g. sql308.infinityfree.com).
 * 4. Do not commit real production credentials to public repositories.
 */

return [
    // InfinityFree MySQL Hostname (VistaPanel -> MySQL Databases -> MySQL Host Name)
    'host'     => 'sqlXXX.infinityfree.com',

    // MySQL Port (default 3306)
    'port'     => 3306,

    // Full InfinityFree Database Name (e.g. if0_38123456_jisa_decor)
    'name'     => 'if0_XXXXXXXX_jisa_decor',

    // InfinityFree MySQL Username (e.g. if0_38123456)
    'user'     => 'if0_XXXXXXXX',

    // InfinityFree Account / MySQL Password
    'pass'     => 'YOUR_INFINITYFREE_MYSQL_PASSWORD',

    // Character set (recommended for emojis & Gujarati festival greetings)
    'charset'  => 'utf8mb4',

    // Optional base URL override:
    // Leave empty '' when uploaded directly to htdocs/ (https://yourdomain.com/).
    // Set '/subfolder' only if installed inside a subfolder (https://yourdomain.com/subfolder).
    'base_url' => '',
];
