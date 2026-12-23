<?php
/**
 * Public Published CMS Pages JSON API (/api/cms/pages and /api/cms/pages/{slug})
 */

declare(strict_types=1);

$cmsApiSlug = $cmsApiSlug ?? null;

if ($cmsApiSlug === null) {
    $allPages = array_values(array_filter(cms_pages(), static fn ($p) => !empty($p['is_active'])));
    foreach ($allPages as &$pg) {
        $pg['active_sections'] = array_values(array_filter($pg['sections'], static fn ($s) => !empty($s['is_active'])));
        unset($pg['sections']);
    }
    json_response(['success' => true, 'pages' => $allPages]);
}

$page = cms_page($cmsApiSlug);
if (!$page || empty($page['is_active'])) {
    json_response(['success' => false, 'message' => 'Page not found or unpublished.'], 404);
}

$page['active_sections'] = array_values(array_filter($page['sections'], static fn ($s) => !empty($s['is_active'])));
unset($page['sections']);

json_response([
    'success'  => true,
    'page'     => $page,
    'settings' => $cmsApiSlug === 'global' ? cms_settings() : null,
]);
