<?php
/**
 * Admin Live Section Preview JSON Endpoint (/admin/cms/pages/{slug}/sections/{id}/preview)
 */

declare(strict_types=1);

require_admin();
require_csrf();

$pageSlug = $pageSlug ?? 'home';
$sectionId = (int) ($sectionId ?? 0);

$page = db_one('SELECT * FROM cms_pages WHERE slug = ? LIMIT 1', [$pageSlug]);
$section = $page ? db_one('SELECT * FROM cms_page_sections WHERE id = ? AND cms_page_id = ? LIMIT 1', [$sectionId, (int) $page['id']]) : null;
if (!$page || !$section) {
    json_response(['success' => false, 'message' => 'Section not found.'], 404);
}

$fields = ['name', 'eyebrow', 'title', 'subtitle', 'description', 'button_text', 'button_url', 'secondary_button_text', 'secondary_button_url', 'image_path', 'mobile_image_path', 'secondary_image_path', 'video_path', 'image_alt'];
foreach ($fields as $f) {
    if (array_key_exists($f, $_POST)) {
        $section[$f] = $_POST[$f];
    }
}

ob_start();
require JISA_ROOT . '/admin/includes/section-preview-card.php';
$html = ob_get_clean();

json_response(['success' => true, 'html' => $html]);
