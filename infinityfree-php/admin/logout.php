<?php
/**
 * Admin Logout (POST /admin/logout)
 */

declare(strict_types=1);

require_csrf();
admin_logout();
redirect('/admin/login');
