<?php
/**
 * Public Category Detail Page (/{categorySlug})
 */

declare(strict_types=1);

$categorySlug = $categorySlug ?? '';
$category = db_one('SELECT * FROM categories WHERE slug = ? AND is_active = 1 LIMIT 1', [$categorySlug]);
if (!$category) {
    http_response_code(404);
    $pageTitle = 'Category Not Found – Jisa Decor';
    require JISA_ROOT . '/pages/404.php';
    exit;
}

$displayTitle = $category['slug'] === 'isi-full-leminate' ? 'ISI Full Laminate' : $category['name'];

$products = db_all(
    'SELECT p.*,
            COALESCE(
                (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC LIMIT 1),
                ""
            ) AS primary_image_path
     FROM products p
     WHERE p.category_id = ? AND p.is_active = 1
     ORDER BY p.sort_order ASC, p.id ASC',
    [$category['id']]
);

if ($category['slug'] === 'isi-full-leminate') {
    $preferredOrder = ['tulip', 'victoria', 'libra', 'layla', 'alice', 'monica', 'rose', 'cello', 'silva', 'lupin', 'icon'];
    usort($products, static function ($a, $b) use ($preferredOrder) {
        $ia = array_search($a['slug'], $preferredOrder, true);
        $ib = array_search($b['slug'], $preferredOrder, true);
        $pa = $ia === false ? 999 + (int) $a['sort_order'] : $ia;
        $pb = $ib === false ? 999 + (int) $b['sort_order'] : $ib;
        return $pa <=> $pb;
    });
}

$cms = cms_settings();
$cmsPages = cms_pages();
$catPage = $cmsPages['category'] ?? null;
$catOrdered = cms_active_page_sections('category');
$activeNav = 'products';

$pageTitle = $displayTitle . ' – Jisa Decor';
$metaDescription = ($category['description'] ?: null) ?? (!empty($catPage['meta_description']) ? $catPage['meta_description'] : ($cms['seo_default_description'] ?? ''));

require JISA_ROOT . '/includes/header.php';
?>
<section class="cat_page_clone">
    <?php foreach ($catOrdered as $section): ?>
        <?php switch ($section['section_key']):
            case 'category_hero': ?>
                <?php
                $catSet = $section['settings'] ?? [];
                $heroImg = ($category['hero_image_path'] ?: null) ?? ($section['image_path'] ?? ($cms['category_hero_image'] ?? ''));
                ?>
                <div class="cat_clone_hero">
                    <div class="cat_clone_hero_bg" aria-hidden="true">
                        <?php if (!empty($section['mobile_image_path']) && is_file(JISA_ROOT . '/' . ltrim($section['mobile_image_path'], '/'))): ?>
                            <picture>
                                <source media="(max-width: 767.98px)" srcset="<?= e(cms_asset_url($section['mobile_image_path'])) ?>">
                                <img src="<?= e(cms_asset_url($heroImg, 'assets/images/banners/collection-sofa-hero.jpg')) ?>" alt="<?= e(($section['image_alt'] ?? '') ?: $displayTitle) ?>">
                            </picture>
                        <?php else: ?>
                            <img src="<?= e(cms_asset_url($heroImg, 'assets/images/banners/collection-sofa-hero.jpg')) ?>" alt="<?= e(($section['image_alt'] ?? '') ?: $displayTitle) ?>">
                        <?php endif; ?>
                    </div>
                    <div class="cat_clone_hero_overlay" aria-hidden="true"></div>

                    <svg class="cat_hero_wave cat_hero_wave_left" viewBox="0 0 180 220" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs><linearGradient id="catWaveLeftGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#D97228" stop-opacity="0.72"/><stop offset="55%" stop-color="#E56812" stop-opacity="0.92"/><stop offset="100%" stop-color="#F6A259" stop-opacity="0.78"/></linearGradient></defs>
                        <path d="M0 10C48 38 42 128 118 220H0V10Z" fill="url(#catWaveLeftGrad)"/>
                        <path d="M0 58C30 90 30 156 82 220H0V58Z" fill="#E56812" fill-opacity="0.88"/>
                    </svg>
                    <svg class="cat_hero_wave cat_hero_wave_right" viewBox="0 0 170 110" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs><linearGradient id="catWaveRightGrad" x1="1" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#F29446" stop-opacity="0.76"/><stop offset="100%" stop-color="#E56812" stop-opacity="0.95"/></linearGradient></defs>
                        <path d="M170 28C128 36 86 68 38 110H170V28Z" fill="url(#catWaveRightGrad)"/>
                        <path d="M170 52C136 62 106 84 72 110H170V52Z" fill="#E56812" fill-opacity="0.92"/>
                    </svg>

                    <div class="container cat_clone_hero_inner">
                        <p class="cat_hero_eyebrow">
                            <span class="cat_hero_eyebrow_bar" aria-hidden="true"></span>
                            <?= e(($section['eyebrow'] ?? '') ?: ($cms['category_hero_eyebrow'] ?? 'OUR COLLECTION')) ?>
                            <span class="cat_hero_eyebrow_bar" aria-hidden="true"></span>
                        </p>
                        <h1 class="cat_hero_title"><?= e($displayTitle) ?></h1>
                        <nav class="cat_hero_breadcrumbs" aria-label="Breadcrumb">
                            <a href="<?= e(route_url('/')) ?>"><?= e($catSet['breadcrumb_home'] ?? 'Home') ?></a>
                            <span>/</span>
                            <a href="<?= e(route_url('/products')) ?>"><?= e($catSet['breadcrumb_products'] ?? 'Products') ?></a>
                            <span>/</span>
                            <span><?= e($displayTitle) ?></span>
                        </nav>
                    </div>
                </div>
                <?php break;

            case 'category_grid': ?>
                <div class="cat_clone_grid_wrap">
                    <svg class="cat_grid_bg_wave cat_grid_bg_wave_top" viewBox="0 0 600 420" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M0 0H260C180 95 220 205 110 295C52 342 18 382 0 420V0Z" fill="#FCECD9" fill-opacity="0.72"/>
                    </svg>
                    <svg class="cat_grid_bg_wave cat_grid_bg_wave_bottom" viewBox="0 0 560 280" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M560 40C450 110 385 155 240 190C145 212 75 245 30 280H560V40Z" fill="#FCECD9" fill-opacity="0.7"/>
                    </svg>
                    <div class="container cat_clone_grid_container">
                        <?php if (empty($products)): ?>
                            <div class="text-center py-5">
                                <h3>No products found in this category.</h3>
                                <a href="<?= e(route_url('/products')) ?>" class="btn mt-3">Back to Products</a>
                            </div>
                        <?php else: ?>
                            <div class="cat_clone_grid">
                                <?php foreach ($products as $product): ?>
                                    <a href="<?= e(route_url('/' . $category['slug'] . '/' . $product['slug'])) ?>" class="cat_product_card">
                                        <div class="cat_product_thumb">
                                            <img src="<?= e(asset_url($product['primary_image_path'] ?? '')) ?>" alt="<?= e($product['name']) ?>">
                                        </div>
                                        <div class="cat_product_footer">
                                            <div class="cat_product_meta">
                                                <h3><?= e($product['name']) ?></h3>
                                                <span><?= e($displayTitle) ?></span>
                                            </div>
                                            <span class="cat_product_arrow_circle" aria-hidden="true">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php break;
        endswitch; ?>
    <?php endforeach; ?>
</section>
<?php require JISA_ROOT . '/includes/footer.php'; ?>
