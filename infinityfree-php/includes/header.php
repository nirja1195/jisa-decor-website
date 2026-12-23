<?php
$cms = $cms ?? cms_settings();
$cmsPages = $cmsPages ?? cms_pages();
$cmsGlobal = $cmsGlobal ?? cms_page_sections('global');
$navCategories = $navCategories ?? nav_categories();
$activeFestival = $activeFestival ?? festival_resolve_active_payload();

$globalPage = $cmsPages['global'] ?? null;
$globalHeaderSec = $cmsGlobal['global_header'] ?? null;
$defaultTitle = (!empty($globalPage['meta_title']) ? $globalPage['meta_title'] : null)
    ?? ($cms['seo_default_title'] ?? 'Jisa Decor – Premium Furniture Manufacturer | Sainath Wood Furniture');
$defaultDesc = (!empty($globalPage['meta_description']) ? $globalPage['meta_description'] : null)
    ?? ($cms['seo_default_description'] ?? 'Jisa Decor: Transforming Spaces with Timeless Elegance! Premium sofas, office tables, bed sets, dressing tables, center tables, and mandirs.');
$defaultKeywords = (!empty($globalPage['meta_keywords']) ? $globalPage['meta_keywords'] : null)
    ?? ($cms['seo_default_keywords'] ?? '');
$faviconPath = (!empty($globalHeaderSec['secondary_image_path']) ? $globalHeaderSec['secondary_image_path'] : null)
    ?? ($cms['favicon_path'] ?? '');

$pageTitle = $pageTitle ?? $defaultTitle;
$metaDescription = $metaDescription ?? $defaultDesc;
$metaKeywords = $metaKeywords ?? $defaultKeywords;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <?php if (!empty($metaKeywords)): ?>
        <meta name="keywords" content="<?= e($metaKeywords) ?>">
    <?php endif; ?>
    <link rel="icon" href="<?= e(cms_asset_url($faviconPath, 'assets/images/logo/favicon-32x32.png')) ?>" sizes="32x32">
    <link rel="icon" href="<?= e(cms_asset_url($cms['favicon_large_path'] ?? $faviconPath, 'assets/images/logo/favicon-192x192.png')) ?>" sizes="192x192">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/fontawesome-all.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/choices.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_ver('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_ver('assets/css/christmas.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_ver('assets/css/festivals.css')) ?>">
    <?= $extraStyles ?? '' ?>
</head>
<body>
<?php require JISA_ROOT . '/includes/partials/festival-effects.php'; ?>
<?php require JISA_ROOT . '/includes/navbar.php'; ?>
