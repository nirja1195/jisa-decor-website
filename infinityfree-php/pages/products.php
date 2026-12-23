<?php
/**
 * Public Products / Series Directory Page (/products)
 */

declare(strict_types=1);

$isSignatureSeries = (($_GET['series'] ?? '') === 'signature');
$activeCategorySlug = trim((string) ($_GET['category'] ?? ''));
$sort = (string) ($_GET['sort'] ?? 'newest');
if (!in_array($sort, ['newest', 'name_asc', 'name_desc', 'most_products'], true)) {
    $sort = 'newest';
}

$sidebarLabels = [
    'isi-full-leminate' => 'ISI Full Laminate',
    'isi-dico-palish' => 'ISI Dico Palish',
    'mdf-dico-palish' => 'MDF Dico Palish',
    'crown' => 'Crown Series',
    'prestige' => 'Prestige Series',
    'classic' => 'Classic Series',
    'dressing-table' => 'Dressing Table',
    'center-table' => 'Center Table',
    'single-bed-2-door-side-table' => 'Single Bed 2 Door Side Table',
    'office-table' => 'Office Table',
    'temple' => 'Temple Series',
    'sofa' => 'Sofa Series',
];

$cardTitles = [
    'isi-full-leminate' => 'ISI Full Laminate Series',
    'isi-dico-palish' => 'ISI Dico Palish Series',
    'mdf-dico-palish' => 'MDF Dico Palish Series',
    'crown' => 'Crown Series',
    'prestige' => 'Prestige Series',
    'classic' => 'Classic Series',
    'dressing-table' => 'Dressing Table Series',
    'center-table' => 'Center Table Series',
    'single-bed-2-door-side-table' => 'Single Bed 2 Door Side Table Series',
    'office-table' => 'Office Table Series',
    'temple' => 'Temple Series',
    'sofa' => 'Sofa Series',
];

$allCategories = db_all(
    'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS products_count
     FROM categories c
     WHERE c.is_active = 1
     ORDER BY c.sort_order ASC, c.id ASC'
);
foreach ($allCategories as &$cat) {
    $cat['sidebar_label'] = $sidebarLabels[$cat['slug']] ?? $cat['name'];
    $cat['series_title'] = $cardTitles[$cat['slug']] ?? ($cat['name'] . ' Series');
    $cat['products_count'] = (int) $cat['products_count'];
}
unset($cat);

$categories = $allCategories;
if ($isSignatureSeries) {
    $sigSlugs = ['prestige', 'crown', 'classic', 'isi-full-leminate'];
    $categories = array_values(array_filter($categories, static fn ($c) => in_array($c['slug'], $sigSlugs, true)));
    usort($categories, static fn ($a, $b) => array_search($a['slug'], $sigSlugs, true) <=> array_search($b['slug'], $sigSlugs, true));
}
if ($activeCategorySlug !== '') {
    $categories = array_values(array_filter($categories, static fn ($c) => $c['slug'] === $activeCategorySlug));
}

if ($sort === 'name_asc') {
    usort($categories, static fn ($a, $b) => strcasecmp($a['series_title'], $b['series_title']));
} elseif ($sort === 'name_desc') {
    usort($categories, static fn ($a, $b) => strcasecmp($b['series_title'], $a['series_title']));
} elseif ($sort === 'most_products') {
    usort($categories, static fn ($a, $b) => $b['products_count'] <=> $a['products_count']);
} else {
    usort($categories, static function ($a, $b) {
        $ta = !empty($a['updated_at']) ? strtotime((string) $a['updated_at']) : 0;
        $tb = !empty($b['updated_at']) ? strtotime((string) $b['updated_at']) : 0;
        return ($tb <=> $ta) ?: (((int) $a['sort_order']) <=> ((int) $b['sort_order']));
    });
}

$cms = cms_settings();
$cmsPages = cms_pages();
$prdPage = $cmsPages['products'] ?? null;
$prdOrdered = cms_active_page_sections('products');
$activeNav = 'products';

$pageTitle = $isSignatureSeries
    ? 'Signature Series Collections – Jisa Decor'
    : ((!empty($prdPage['meta_title']) ? $prdPage['meta_title'] : null) ?? ($cms['products_meta_title'] ?? 'Products – Jisa Decor'));
$metaDescription = (!empty($prdPage['meta_description']) ? $prdPage['meta_description'] : null) ?? ($cms['products_meta_description'] ?? '');
$metaKeywords = $prdPage['meta_keywords'] ?? ($cms['seo_default_keywords'] ?? '');

$buildQueryUrl = static function (array $params): string {
    $clean = array_filter($params, static fn ($v) => $v !== null && $v !== '');
    $qs = http_build_query($clean);
    return route_url('/products' . ($qs ? '?' . $qs : ''));
};

require JISA_ROOT . '/includes/header.php';
?>
<section class="series_page_clone">
    <div class="container">
        <?php foreach ($prdOrdered as $section): ?>
            <?php if ($section['section_key'] === 'products_hero'): ?>
                <div class="series_clone_hero">
                    <div class="series_clone_hero_media" aria-hidden="true">
                        <?php if (!empty($section['mobile_image_path']) && is_file(JISA_ROOT . '/' . ltrim($section['mobile_image_path'], '/'))): ?>
                            <picture>
                                <source media="(max-width: 767.98px)" srcset="<?= e(cms_asset_url($section['mobile_image_path'])) ?>">
                                <img src="<?= e(cms_asset_url($section['image_path'] ?? ($cms['products_hero_image'] ?? ''), 'assets/images/banners/hero-living-room.jpg')) ?>" alt="<?= e(($section['image_alt'] ?? '') ?: 'Jisa Decor Living Room Furniture') ?>">
                            </picture>
                        <?php else: ?>
                            <img src="<?= e(cms_asset_url($section['image_path'] ?? ($cms['products_hero_image'] ?? ''), 'assets/images/banners/hero-living-room.jpg')) ?>" alt="<?= e(($section['image_alt'] ?? '') ?: 'Jisa Decor Living Room Furniture') ?>">
                        <?php endif; ?>
                    </div>
                    <div class="series_clone_hero_content">
                        <p class="series_clone_hero_eyebrow">
                            <span class="series_clone_eyebrow_line" aria-hidden="true"></span><?= e(($section['eyebrow'] ?? '') ?: ($cms['products_hero_eyebrow'] ?? 'OUR PRODUCTS')) ?>
                        </p>
                        <?php
                        $prdHeroLines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) (($section['title'] ?? '') ?: ($cms['products_hero_title'] ?? "Explore Our\nFurniture Series"))) ?: [])));
                        $prdHeroSub = ($section['subtitle'] ?? '') ?: ($cms['products_hero_subtitle'] ?? '');
                        ?>
                        <h1 class="series_clone_hero_title">
                            <?= e($prdHeroLines[0] ?? 'Explore Our') ?><?php if (!empty($prdHeroLines[1])): ?><br><span><?= e($prdHeroLines[1]) ?></span><?php endif; ?>
                        </h1>
                        <?php if (!empty($prdHeroSub)): ?>
                            <p class="series_clone_hero_subtitle"><?= e($prdHeroSub) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php elseif ($section['section_key'] === 'products_directory'): ?>
                <?php
                $prdSet = $section['settings'] ?? [];
                $sidebarHeading = ($section['eyebrow'] ?? '') ?: ($cms['products_sidebar_heading'] ?? 'Furniture Series');
                $mainHeading = $isSignatureSeries
                    ? (($section['subtitle'] ?? '') ?: ($cms['products_signature_heading'] ?? 'Signature Furniture Series'))
                    : (($section['title'] ?? '') ?: ($cms['products_section_heading'] ?? 'Our Furniture Series'));
                $showAllLabel = $prdSet['show_all_label'] ?? 'Show All';
                $sortLabelText = $prdSet['sort_label'] ?? 'Sort By:';
                ?>
                <div class="series_layout_grid">
                    <aside class="series_sidebar_wrap" aria-label="Furniture Series Categories">
                        <div class="series_sidebar_card">
                            <div class="series_sidebar_head" id="seriesSidebarToggle">
                                <span class="series_sidebar_head_left">
                                    <svg class="series_side_icon series_head_icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M12 3.5L21 8L12 12.5L3 8L12 3.5Z" stroke="#E56812" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="M3 12L12 16.5L21 12" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M3 16L12 20.5L21 16" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <strong><?= e($sidebarHeading) ?></strong>
                                </span>
                                <i class="fa-solid fa-angle-down d-lg-none series_sidebar_chevron" aria-hidden="true"></i>
                            </div>

                            <ul class="series_sidebar_list" id="seriesSidebarList">
                                <?php foreach ($allCategories as $cat): ?>
                                    <?php
                                    $isSelected = ($activeCategorySlug === $cat['slug']);
                                    $href = $buildQueryUrl([
                                        'category' => $isSelected ? null : $cat['slug'],
                                        'sort'     => $sort !== 'newest' ? $sort : null,
                                    ]);
                                    ?>
                                    <li>
                                        <a href="<?= e($href) ?>" class="series_sidebar_item <?= $isSelected ? 'is-active' : '' ?>" data-category="<?= e($cat['slug']) ?>">
                                            <span class="series_side_icon_box" aria-hidden="true">
                                                <?php switch ($cat['slug']):
                                                    case 'crown': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 18.5H20.5M4.5 15.5L3.5 7.5L8.5 11.5L12 5.5L15.5 11.5L20.5 7.5L19.5 15.5H4.5Z" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <?php break;
                                                    case 'prestige': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 4.5H17.5L21 9.5L12 19.5L3 9.5L6.5 4.5Z" stroke="#E56812" stroke-width="1.7" stroke-linejoin="round"/><path d="M3 9.5H21" stroke="#E56812" stroke-width="1.6"/></svg>
                                                        <?php break;
                                                    case 'classic': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 11V6.5C7 5.4 7.9 4.5 9 4.5H15C16.1 4.5 17 5.4 17 6.5V11M5.5 11.5H18.5C19.3 11.5 20 12.2 20 13V15.5H4V13C4 12.2 4.7 11.5 5.5 11.5ZM6 15.5V19.5M18 15.5V19.5" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <?php break;
                                                    case 'dressing-table': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="8.5" r="4.5" stroke="#E56812" stroke-width="1.7"/><path d="M5 14.5H19V17.5H5V14.5ZM7 17.5V20.5M17 17.5V20.5" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <?php break;
                                                    case 'center-table': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 9.5H20.5V12.5H3.5V9.5ZM6 12.5V18.5M18 12.5V18.5M6.5 15.5H17.5" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <?php break;
                                                    case 'single-bed-2-door-side-table': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 14H20.5M4.5 9.5V18M19.5 11.5V18M6.5 11.5H12.5V14H6.5V11.5Z" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <?php break;
                                                    case 'office-table': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 8.5H20.5V11H3.5V8.5ZM5.5 11V19M18.5 11V19M13.5 11H18.5V16H13.5V11Z" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <?php break;
                                                    case 'temple': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3.5L6.5 8.5H17.5L12 3.5ZM6 8.5V19.5M18 8.5V19.5M4.5 19.5H19.5M9.5 19.5V13.5C9.5 12.1 10.6 11 12 11C13.4 11 14.5 12.1 14.5 13.5V19.5" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <?php break;
                                                    case 'sofa': ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 11.5V8.5C5 7.4 5.9 6.5 7 6.5H17C18.1 6.5 19 7.4 19 8.5V11.5M3.5 12.5C3.5 11.7 4.2 11 5 11C5.8 11 6.5 11.7 6.5 12.5V14.5H17.5V12.5C17.5 11.7 18.2 11 19 11C19.8 11 20.5 11.7 20.5 12.5V16.5H3.5V12.5ZM5.5 16.5V19M18.5 16.5V19" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <?php break;
                                                    default: ?>
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 4.5L20 8.5L12 12.5L4 8.5L12 4.5Z" stroke="#E56812" stroke-width="1.7" stroke-linejoin="round"/><path d="M4 12.5L12 16.5L20 12.5M4 16.5L12 20.5L20 16.5" stroke="#E56812" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                <?php endswitch; ?>
                                            </span>
                                            <span class="series_side_label"><?= e($cat['sidebar_label']) ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </aside>

                    <div class="series_main_col">
                        <div class="series_toolbar">
                            <div class="series_toolbar_left">
                                <h2 class="series_section_heading"><?= e($mainHeading) ?></h2>
                                <?php if ($activeCategorySlug !== '' || $isSignatureSeries): ?>
                                    <a href="<?= e($buildQueryUrl(['sort' => $sort !== 'newest' ? $sort : null])) ?>" class="series_reset_link"><?= e($showAllLabel) ?> (<?= count($allCategories) ?>)</a>
                                <?php endif; ?>
                            </div>

                            <div class="series_controls">
                                <?php
                                $sortLabels = [
                                    'newest'        => 'Newest',
                                    'name_asc'      => 'Name: A – Z',
                                    'name_desc'     => 'Name: Z – A',
                                    'most_products' => 'Most Designs',
                                ];
                                ?>
                                <div class="series_sort_form">
                                    <span class="series_sort_label"><?= e($sortLabelText) ?></span>
                                    <div class="series_dropdown_wrap" id="seriesSortDropdown">
                                        <button type="button" class="series_sort_btn" id="seriesSortBtn" aria-haspopup="listbox" aria-expanded="false">
                                            <span><?= e($sortLabels[$sort] ?? 'Newest') ?></span>
                                            <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                                        </button>
                                        <div class="series_sort_menu" id="seriesSortMenu" role="listbox">
                                            <?php foreach ($sortLabels as $sortKey => $sortText): ?>
                                                <?php
                                                $sHref = $buildQueryUrl([
                                                    'category' => $activeCategorySlug !== '' ? $activeCategorySlug : null,
                                                    'series'   => $isSignatureSeries ? 'signature' : null,
                                                    'sort'     => $sortKey !== 'newest' ? $sortKey : null,
                                                ]);
                                                ?>
                                                <a href="<?= e($sHref) ?>" class="series_sort_option <?= $sort === $sortKey ? 'is-selected' : '' ?>" data-sort="<?= e($sortKey) ?>" role="option" aria-selected="<?= $sort === $sortKey ? 'true' : 'false' ?>"><?= e($sortText) ?></a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="series_view_toggle" role="group" aria-label="View layout toggle">
                                    <button type="button" class="series_view_btn is-active" id="seriesGridBtn" aria-label="Grid view" aria-pressed="true">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="2" y="2" width="5.5" height="5.5" rx="1.2" stroke="currentColor" stroke-width="1.6"/><rect x="10.5" y="2" width="5.5" height="5.5" rx="1.2" stroke="currentColor" stroke-width="1.6"/><rect x="2" y="10.5" width="5.5" height="5.5" rx="1.2" stroke="currentColor" stroke-width="1.6"/><rect x="10.5" y="10.5" width="5.5" height="5.5" rx="1.2" stroke="currentColor" stroke-width="1.6"/></svg>
                                    </button>
                                    <button type="button" class="series_view_btn" id="seriesListBtn" aria-label="List view" aria-pressed="false">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="3.2" cy="4.5" r="1.1" fill="currentColor"/><path d="M6.5 4.5H16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="3.2" cy="9" r="1.1" fill="currentColor"/><path d="M6.5 9H16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="3.2" cy="13.5" r="1.1" fill="currentColor"/><path d="M6.5 13.5H16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="series_cards_grid" id="seriesCardsGrid">
                            <?php foreach ($categories as $category): ?>
                                <a href="<?= e(route_url('/' . $category['slug'])) ?>" class="series_card" data-slug="<?= e($category['slug']) ?>">
                                    <div class="series_card_thumb">
                                        <img src="<?= e(asset_url($category['image_path'] ?? '')) ?>" alt="<?= e($category['series_title']) ?>">
                                    </div>
                                    <div class="series_card_body">
                                        <div class="series_card_row">
                                            <h3><?= e($category['series_title']) ?></h3>
                                            <span class="series_card_arrow" aria-hidden="true">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </div>
                                        <p class="series_card_list_desc">
                                            <?= (int) $category['products_count'] ?> <?= (int) $category['products_count'] === 1 ? 'Design' : 'Designs' ?> &mdash; <?= e(str_limit((string) ($category['description'] ?? ''), 115)) ?>
                                        </p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php
$extraScripts = ($extraScripts ?? '') . <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sortDropdown = document.getElementById('seriesSortDropdown');
    const sortBtn = document.getElementById('seriesSortBtn');
    const sortMenu = document.getElementById('seriesSortMenu');
    if (sortDropdown && sortBtn && sortMenu) {
        sortBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = sortMenu.classList.toggle('is-open');
            sortBtn.setAttribute('aria-expanded', String(isOpen));
        });
        document.addEventListener('click', function (e) {
            if (!sortDropdown.contains(e.target)) {
                sortMenu.classList.remove('is-open');
                sortBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    const gridBtn = document.getElementById('seriesGridBtn');
    const listBtn = document.getElementById('seriesListBtn');
    const cardsGrid = document.getElementById('seriesCardsGrid');
    if (gridBtn && listBtn && cardsGrid) {
        const setView = (mode) => {
            const isList = mode === 'list';
            cardsGrid.classList.toggle('is-list-view', isList);
            gridBtn.classList.toggle('is-active', !isList);
            listBtn.classList.toggle('is-active', isList);
            gridBtn.setAttribute('aria-pressed', String(!isList));
            listBtn.setAttribute('aria-pressed', String(isList));
        };
        gridBtn.addEventListener('click', () => setView('grid'));
        listBtn.addEventListener('click', () => setView('list'));
    }

    const sidebarToggle = document.getElementById('seriesSidebarToggle');
    const sidebarList = document.getElementById('seriesSidebarList');
    if (sidebarToggle && sidebarList) {
        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth <= 991) {
                sidebarList.classList.toggle('is-open');
                sidebarToggle.classList.toggle('is-open');
            }
        });
    }
});
</script>
HTML;
require JISA_ROOT . '/includes/footer.php';
