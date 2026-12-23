<?php
$popularCats = array_slice($navCategories ?? [], 0, 8);
$globalSearchSec = $cmsGlobal['global_search_popup'] ?? null;
$searchSet = $globalSearchSec['settings'] ?? [];
$searchModalTitle = (!empty($globalSearchSec['title']) ? $globalSearchSec['title'] : null) ?? ($cms['search_modal_title'] ?? 'Search Jisa Decor Products');
$searchModalSubtitle = (!empty($globalSearchSec['subtitle']) ? $globalSearchSec['subtitle'] : null) ?? ($cms['search_modal_subtitle'] ?? 'Find your favorite furniture from our premium collections.');
$searchPlaceholder = $searchSet['search_placeholder'] ?? ($cms['search_input_placeholder'] ?? 'Search sofas, beds, temples, office tables...');
$searchPopularHeading = $searchSet['popular_heading'] ?? ($cms['search_popular_heading'] ?? 'Popular Categories');
$quoteModalTitle = $searchSet['quote_title'] ?? ($cms['quote_modal_title'] ?? 'Get a Personalized Quote');
$quoteModalBtn = (!empty($globalSearchSec['button_text']) ? $globalSearchSec['button_text'] : null) ?? ($cms['quote_modal_button'] ?? 'Submit');

$globalFooterSec = $cmsGlobal['global_footer'] ?? null;
$footerSet = $globalFooterSec['settings'] ?? [];
$footerItems = $globalFooterSec['items'] ?? [];
$footerLogoPath = (!empty($globalFooterSec['image_path']) ? $globalFooterSec['image_path'] : null) ?? ($cms['footer_logo_path'] ?? 'assets/images/logo/logo.png');
$footerCompanyName = (!empty($globalFooterSec['title']) ? $globalFooterSec['title'] : null) ?? ($cms['footer_company_name'] ?? 'JISA DECOR – SAINATH WOOD FURNITURE');
$footerLogoAlt = (!empty($globalFooterSec['image_alt']) ? $globalFooterSec['image_alt'] : null) ?? $footerCompanyName;
$footerAddress = (!empty($globalFooterSec['description']) ? $globalFooterSec['description'] : null) ?? ($cms['footer_address'] ?? "Navi Pipar Road, Lalpur, Gujarat,\nIndia - 361170");
$footerCopyright = (!empty($globalFooterSec['subtitle']) ? $globalFooterSec['subtitle'] : null) ?? ($cms['copyright_text'] ?? 'Copyright © 2026 Jisa Decor. All Rights Reserved.');
$footerUsefulLinks = !empty($footerItems['useful_links']) ? $footerItems['useful_links'] : ($cms['footer_useful_links'] ?? []);
$footerCategoryLinks = !empty($footerItems['category_links']) ? $footerItems['category_links'] : ($cms['footer_category_links'] ?? []);
$footerSocialLinks = !empty($footerItems['social_links']) ? $footerItems['social_links'] : ($cms['footer_social_links'] ?? []);
?>

<?php if (!$globalSearchSec || !empty($globalSearchSec['is_active'])): ?>
<div class="jisa_search_overlay" id="jisaSearchOverlay" role="dialog" aria-modal="true" aria-labelledby="jisaSearchModalTitle" aria-hidden="true">
    <div class="jisa_search_backdrop" id="jisaSearchBackdrop"></div>
    <div class="jisa_search_box" id="jisaSearchBox">
        <button type="button" class="jisa_search_close" id="jisaSearchCloseBtn" aria-label="Close search popup">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>

        <div class="jisa_search_inner">
            <div class="jisa_search_head">
                <div class="jisa_search_badge_icon" aria-hidden="true">
                    <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12.5" cy="12.5" r="7.5" stroke="#E76A00" stroke-width="2.4"/>
                        <path d="M18 18L24 24" stroke="#E76A00" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="jisa_search_head_text">
                    <?php
                    $searchTitleHtml = str_contains($searchModalTitle, 'Jisa Decor')
                        ? str_replace('Jisa Decor', '<span>Jisa Decor</span>', e($searchModalTitle))
                        : e($searchModalTitle);
                    ?>
                    <h2 id="jisaSearchModalTitle"><?= $searchTitleHtml ?></h2>
                    <p><?= e($searchModalSubtitle) ?></p>
                </div>
            </div>

            <form class="jisa_search_bar" id="jisaSearchForm" onsubmit="return false;">
                <span class="jisa_search_in_icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="11" cy="11" r="6.8" stroke="#E76A00" stroke-width="2.1"/>
                        <path d="M16.2 16.2L20.5 20.5" stroke="#E76A00" stroke-width="2.1" stroke-linecap="round"/>
                    </svg>
                </span>
                <input
                    type="text"
                    id="jisaSearchInput"
                    class="jisa_search_input"
                    placeholder="<?= e($searchPlaceholder) ?>"
                    data-search-url="<?= e(route_url('/search')) ?>"
                    autocomplete="off"
                >
                <button type="button" class="jisa_search_clear d-none" id="jisaSearchClear" aria-label="Clear search query">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
                <button type="submit" class="jisa_search_submit" id="jisaSearchSubmit" aria-label="Submit search">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.5" stroke="#FFFFFF" stroke-width="2.2"/>
                        <path d="M16 16L20.2 20.2" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </button>
            </form>

            <div class="jisa_search_body" id="jisaSearchResults">
                <div class="jisa_pop_head">
                    <span class="jisa_pop_line" aria-hidden="true"></span>
                    <h3><?= e($searchPopularHeading) ?></h3>
                </div>

                <div class="jisa_search_chips">
                    <?php foreach ($popularCats as $cat): ?>
                        <?php $chipLabel = $cat['slug'] === 'isi-full-leminate' ? 'ISI Full Laminate' : $cat['name']; ?>
                        <a href="<?= e(route_url('/' . $cat['slug'])) ?>" class="jisa_search_chip">
                            <span class="jisa_chip_icon" aria-hidden="true">
                                <?php switch ($cat['slug']):
                                    case 'isi-full-leminate': ?>
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 4L20 8.5L12 13L4 8.5L12 4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M4 12.5L12 17L20 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16.5L12 21L20 16.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <?php break;
                                    case 'isi-dico-palish': ?>
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 4L12.1 8.4L16.5 10L12.1 11.6L10.5 16L8.9 11.6L4.5 10L8.9 8.4L10.5 4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M17.5 14.5L18.4 16.6L20.5 17.5L18.4 18.4L17.5 20.5L16.6 18.4L14.5 17.5L16.6 16.6L17.5 14.5Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/></svg>
                                        <?php break;
                                    case 'mdf-dico-palish': ?>
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 9.5L11 5.5L20 10L13 14L4 9.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M4 13L13 17.5L20 13.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16.5L13 21L20 17" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <?php break;
                                    case 'crown': ?>
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 17.5L3.2 8L8 11.5L12 5.5L16 11.5L20.8 8L20 17.5H4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M5 20H19" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
                                        <?php break;
                                    case 'prestige': ?>
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="9.5" r="5.5" stroke="currentColor" stroke-width="1.75"/><path d="M12 6.8L12.8 8.6L14.7 8.8L13.2 10L13.6 11.9L12 10.9L10.4 11.9L10.8 10L9.3 8.8L11.2 8.6L12 6.8Z" stroke="currentColor" stroke-width="1.35" stroke-linejoin="round"/><path d="M9 14.3L7.8 20.5L12 18.4L16.2 20.5L15 14.3" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/></svg>
                                        <?php break;
                                    case 'classic': ?>
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11.5V8C6.5 6.9 7.4 6 8.5 6H15.5C16.6 6 17.5 6.9 17.5 8V11.5" stroke="currentColor" stroke-width="1.75"/><path d="M4.5 11.5C3.7 11.5 3 12.2 3 13V16.5C3 17.3 3.7 18 4.5 18H19.5C20.3 18 21 17.3 21 16.5V13C21 12.2 20.3 11.5 19.5 11.5C18.7 11.5 18 12.2 18 13V14.5H6V13C6 12.2 5.3 11.5 4.5 11.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M6 18V20M18 18V20" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
                                        <?php break;
                                    case 'dressing-table': ?>
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="8.5" r="4.5" stroke="currentColor" stroke-width="1.75"/><path d="M4.5 14.5H19.5V18H4.5V14.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M6 18V20.5M18 18V20.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
                                        <?php break;
                                    default: ?>
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3.5" y="8" width="17" height="3" rx="1" stroke="currentColor" stroke-width="1.75"/><path d="M6.5 11L5.5 18.5M17.5 11L18.5 18.5M6.2 14.5H17.8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
                                <?php endswitch; ?>
                            </span>
                            <span><?= e($chipLabel) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <svg class="jisa_search_waves" viewBox="0 0 1200 105" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M0 44C140 58 235 88 380 86C580 82 785 48 970 28C1075 16 1145 14 1200 22V105H0V44Z" fill="#FCE7D3" fill-opacity="0.72"/>
            <path d="M0 78C260 94 495 82 740 62C930 46 1065 20 1200 6V105H0V78Z" fill="#F8C79B" fill-opacity="0.62"/>
            <path d="M840 105C965 76 1085 46 1200 12V105H840Z" fill="#F4A25D" fill-opacity="0.52"/>
        </svg>
    </div>
</div>

<div class="modal fade" id="sendenquiry" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="sendEnquiryLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered sendenquiry_popup">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="sendEnquiryLabel"><?= e($quoteModalTitle) ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= e(route_url('/enquiry')) ?>" method="post" class="js-ajax-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="source" value="popup">
                    <div class="mt-3">
                        <label>Full Name</label>
                        <input class="form-control" type="text" name="fullname" required>
                    </div>
                    <div class="mt-3">
                        <label>Firm Name</label>
                        <input class="form-control" type="text" name="firmname" required>
                    </div>
                    <div class="mt-3">
                        <label>Email Address</label>
                        <input class="form-control" type="email" name="emailadd" required>
                    </div>
                    <div class="mt-3">
                        <label>Phone Number</label>
                        <input class="form-control" type="tel" name="phonenumber" required>
                    </div>
                    <div class="mt-3">
                        <label>City</label>
                        <input class="form-control" type="text" name="city" required>
                    </div>
                    <div class="mt-3">
                        <label>Product Category</label>
                        <select class="form-select" name="product" required>
                            <option value="">Select a product...</option>
                            <?php foreach ($navCategories as $cat): ?>
                                <?php $optLabel = $cat['slug'] === 'isi-full-leminate' ? 'ISI Full Laminate' : $cat['name']; ?>
                                <option value="<?= e($optLabel) ?>"><?= e($optLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mt-3">
                        <label>Your Requirements</label>
                        <textarea class="form-control" rows="3" name="requirement" required></textarea>
                    </div>
                    <button class="btn" type="submit"><?= e($quoteModalBtn) ?></button>
                    <div class="clearfix"></div>
                    <div class="jisa-alert"></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!$globalFooterSec || !empty($globalFooterSec['is_active'])): ?>
<footer class="dream_space_footer">
    <?php require JISA_ROOT . '/includes/partials/dream-space-banner.php'; ?>

    <div class="footer_info_section">
        <div id="jisaFestFooterLights" aria-hidden="true"></div>
        <div id="jisaFestFooterCornerLeft" class="fest-corner-deco fest-corner-deco--footer-left" aria-hidden="true"></div>
        <div id="jisaFestFooterCornerRight" class="fest-corner-deco fest-corner-deco--footer-right" aria-hidden="true"></div>
        <div class="container">
            <div class="row g-4 g-lg-5 footer_columns_row">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="footer_themed_box">
                        <a href="<?= e(route_url('/')) ?>" class="footer_logo_link">
                            <img src="<?= e(cms_asset_url($footerLogoPath, 'assets/images/logo/logo.png')) ?>" alt="<?= e($footerLogoAlt) ?>" class="footer_brand_logo">
                        </a>
                        <p class="footer_company_name"><?= e($footerCompanyName) ?></p>

                        <h3 class="footer_col_heading footer_contact_heading"><?= e($footerSet['contact_heading'] ?? ($cms['footer_contact_heading'] ?? 'Contact Info')) ?></h3>
                        <a href="<?= e($footerSet['map_url'] ?? ($cms['map_url'] ?: 'https://maps.app.goo.gl/yndTtF7Yms5EFKjm6?g_st=ic')) ?>" class="footer_address_link" target="_blank" rel="noopener">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <span><?= nl2br(e($footerAddress)) ?></span>
                        </a>
                        <div class="footer_social_links">
                            <?php foreach ($footerSocialLinks as $soc): ?>
                                <?php if ($soc['is_active'] ?? true): ?>
                                    <?php
                                    $iconClass = match ($soc['platform'] ?? 'globe') {
                                        'facebook' => 'fa-brands fa-facebook-f',
                                        'instagram' => 'fa-brands fa-instagram',
                                        'youtube' => 'fa-brands fa-youtube',
                                        'whatsapp' => 'fa-brands fa-whatsapp',
                                        'linkedin' => 'fa-brands fa-linkedin-in',
                                        'map' => 'fa-solid fa-location-dot',
                                        default => 'fa-solid fa-globe',
                                    };
                                    ?>
                                    <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($soc['label'] ?? 'Social Link') ?>">
                                        <i class="<?= e($iconClass) ?>" aria-hidden="true"></i>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <div class="footer_themed_box">
                        <h3 class="footer_col_heading"><?= e($footerSet['useful_heading'] ?? ($cms['footer_useful_heading'] ?? 'Useful links')) ?></h3>
                        <ul class="footer_nav_list">
                            <?php foreach ($footerUsefulLinks as $link): ?>
                                <?php if ($link['is_active'] ?? true): ?>
                                    <li><a href="<?= e(route_url($link['url'])) ?>"><i class="fa-solid fa-angle-right" aria-hidden="true"></i><?= e($link['label']) ?></a></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <div class="footer_themed_box">
                        <h3 class="footer_col_heading"><?= e($footerSet['category_heading'] ?? ($cms['footer_category_heading'] ?? 'Category')) ?></h3>
                        <ul class="footer_nav_list">
                            <?php foreach ($footerCategoryLinks as $link): ?>
                                <?php if ($link['is_active'] ?? true): ?>
                                    <li><a href="<?= e(route_url($link['url'])) ?>"><i class="fa-solid fa-angle-right" aria-hidden="true"></i><?= e($link['label']) ?></a></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <div class="footer_themed_box">
                        <h3 class="footer_col_heading"><?= e($footerSet['newsletter_heading'] ?? ($cms['footer_newsletter_heading'] ?? 'Lets Start!')) ?></h3>
                        <p class="footer_newsletter_desc"><?= e($footerSet['newsletter_subtitle'] ?? ($cms['footer_newsletter_subtitle'] ?? 'Subscribe to our newsletter')) ?></p>
                        <div class="footer_themed_newsletter">
                            <form method="post" action="<?= e(route_url('/newsletter/subscribe')) ?>" class="js-ajax-form">
                                <?= csrf_field() ?>
                                <input class="footer_newsletter_input" name="ne" id="tnp-1" value="" type="email" placeholder="<?= e($footerSet['newsletter_placeholder'] ?? ($cms['footer_newsletter_placeholder'] ?? 'Enter your email')) ?>" required>
                                <button type="submit" class="btn footer_subscribe_btn" id="subscribe" name="subscribe"><?= e($footerSet['newsletter_button'] ?? ($cms['footer_newsletter_button'] ?? 'SUBSCRIBE')) ?></button>
                                <div class="jisa-alert"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="jisaFestFooterScene"></div>
    <template id="tplMakarSankrantiFooter"><?php require JISA_ROOT . '/includes/festivals/makar-sankranti-footer.php'; ?></template>
    <template id="tplVasantPanchamiFooter"><?php require JISA_ROOT . '/includes/festivals/vasant-panchami-footer.php'; ?></template>
    <template id="tplMahaShivratriFooter"><?php require JISA_ROOT . '/includes/festivals/maha-shivratri-footer.php'; ?></template>
    <template id="tplHoliFooter"><?php require JISA_ROOT . '/includes/festivals/holi-footer.php'; ?></template>
    <template id="tplRathYatraFooter"><?php require JISA_ROOT . '/includes/festivals/rath-yatra-footer.php'; ?></template>
    <template id="tplRakshaBandhanFooter"><?php require JISA_ROOT . '/includes/festivals/raksha-bandhan-footer.php'; ?></template>
    <template id="tplJanmashtamiFooter"><?php require JISA_ROOT . '/includes/festivals/janmashtami-footer.php'; ?></template>
    <template id="tplGaneshChaturthiFooter"><?php require JISA_ROOT . '/includes/festivals/ganesh-chaturthi-footer.php'; ?></template>
    <template id="tplNavratriFooter"><?php require JISA_ROOT . '/includes/festivals/navratri-footer.php'; ?></template>
    <template id="tplDussehraFooter"><?php require JISA_ROOT . '/includes/festivals/dussehra-footer.php'; ?></template>
    <template id="tplDiwaliFooter"><?php require JISA_ROOT . '/includes/festivals/diwali-footer.php'; ?></template>
    <template id="tplBhaiDoojFooter"><?php require JISA_ROOT . '/includes/festivals/bhai-dooj-footer.php'; ?></template>
    <template id="tplTulsiVivahFooter"><?php require JISA_ROOT . '/includes/festivals/tulsi-vivah-footer.php'; ?></template>
    <template id="tplRepublicDayFooter"><?php require JISA_ROOT . '/includes/festivals/republic-day-footer.php'; ?></template>
    <template id="tplIndependenceDayFooter"><?php require JISA_ROOT . '/includes/festivals/independence-day-footer.php'; ?></template>
    <template id="tplNewYearFooter"><?php require JISA_ROOT . '/includes/festivals/new-year-footer.php'; ?></template>
    <div id="jisaFestFooterGreeting"></div>

    <div class="footer_bottom_bar">
        <div class="container">
            <?= e($footerCopyright) ?>
        </div>
    </div>
</footer>
<?php endif; ?>

<script src="<?= e(asset_url('assets/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset_url('assets/js/choices.min.js')) ?>"></script>
<script src="<?= e(asset_ver('assets/js/main.js')) ?>"></script>
<script>
    window.__JISA_FESTIVAL_CONFIG__ = <?= json_encode($activeFestival ?? ['enabled' => false, 'preset_key' => 'none', 'config_version' => 1], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    window.__JISA_FESTIVAL_API__ = <?= json_encode(route_url('/api/festival/active'), JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="<?= e(asset_ver('assets/js/festivals.js')) ?>"></script>
<?= $extraScripts ?? '' ?>
</body>
</html>
