<?php
/**
 * JISA DECOR Core PHP Bootstrap
 */

declare(strict_types=1);

if (!defined('JISA_ROOT')) {
    define('JISA_ROOT', dirname(__DIR__));
}

require_once JISA_ROOT . '/includes/db.php';
require_once JISA_ROOT . '/includes/functions.php';
require_once JISA_ROOT . '/includes/auth.php';
require_once JISA_ROOT . '/includes/cms.php';
require_once JISA_ROOT . '/includes/festival.php';

init_session();

// Ensure public navigation categories are easily fetched once per request
function nav_categories(): array
{
    static $cats = null;
    if ($cats !== null) {
        return $cats;
    }
    if (!db_table_exists('categories')) {
        $cats = [];
        return $cats;
    }
    $cats = db_all(
        'SELECT id, name, slug, image_path, icon_path, sort_order FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
    );
    return $cats;
}

function track_site_visit(): void
{
    if (!db_table_exists('site_visits')) {
        return;
    }
    try {
        $today = festival_ist_now()->format('Y-m-d');
        $now = db_now();
        $row = db_one('SELECT id FROM site_visits WHERE visit_date = ? LIMIT 1', [$today]);
        if ($row) {
            db_exec('UPDATE site_visits SET page_views = page_views + 1, updated_at = ? WHERE id = ?', [$now, $row['id']]);
        } else {
            db_insert('INSERT INTO site_visits (visit_date, page_views, created_at, updated_at) VALUES (?, 1, ?, ?)', [$today, $now, $now]);
        }
    } catch (Throwable $e) {
        // Non-critical analytics
    }
}
