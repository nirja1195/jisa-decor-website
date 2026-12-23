<?php
/**
 * Public Enquiry Page (/enquiry)
 */

declare(strict_types=1);

$seriesOrder = [
    'isi-full-leminate', 'isi-dico-palish', 'mdf-dico-palish', 'crown', 'prestige', 'classic',
    'dressing-table', 'center-table', 'single-bed-2-door-side-table', 'office-table', 'temple', 'sofa',
];
$labelMap = [
    'isi-full-leminate' => 'ISI Full Laminate',
    'crown'             => 'Crown Series',
    'prestige'          => 'Prestige Series',
    'classic'           => 'Classic Series',
    'temple'            => 'Temple Series',
    'sofa'              => 'Sofa Series',
];

$seriesCategories = db_all('SELECT * FROM categories WHERE is_active = 1');
usort($seriesCategories, static function ($a, $b) use ($seriesOrder) {
    $ia = array_search($a['slug'], $seriesOrder, true);
    $ib = array_search($b['slug'], $seriesOrder, true);
    $pa = $ia === false ? 999 + (int) $a['sort_order'] : $ia;
    $pb = $ib === false ? 999 + (int) $b['sort_order'] : $ib;
    return $pa <=> $pb;
});
foreach ($seriesCategories as &$sc) {
    $sc['display_label'] = $labelMap[$sc['slug']] ?? $sc['name'];
}
unset($sc);

$seriesProducts = db_all(
    'SELECT p.id, p.category_id, p.name, p.slug, c.name AS category_name
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     WHERE p.is_active = 1 AND c.is_active = 1
     ORDER BY p.sort_order ASC, p.name ASC'
);

$cms = cms_settings();
$cmsPages = cms_pages();
$enqPage = $cmsPages['enquiry'] ?? null;
$enqOrdered = cms_active_page_sections('enquiry');
$enqByKey = [];
foreach ($enqOrdered as $es) {
    $enqByKey[$es['section_key']] = $es;
}
$enqHeroSec = $enqByKey['enquiry_hero'] ?? null;
$enqBenSec = $enqByKey['enquiry_benefits'] ?? null;
$enqFormSec = $enqByKey['enquiry_form'] ?? null;
$enqBottomImg = $enqBenSec['image_path'] ?? ($cms['enquiry_bottom_image'] ?? '');
$enqBenItems = !empty($enqBenSec['items']) ? $enqBenSec['items'] : ($cms['enquiry_benefits'] ?? []);

$pageTitle = (!empty($enqPage['meta_title']) ? $enqPage['meta_title'] : null) ?? ($cms['enquiry_meta_title'] ?? 'Send an Enquiry – Jisa Decor');
$metaDescription = (!empty($enqPage['meta_description']) ? $enqPage['meta_description'] : null) ?? ($cms['enquiry_meta_description'] ?? '');
$metaKeywords = $enqPage['meta_keywords'] ?? ($cms['seo_default_keywords'] ?? '');

$enqSuccess = flash_get('enquiry_success');
$enqError = flash_get('error');

require JISA_ROOT . '/includes/header.php';
?>
<section class="enq_page_clone">
    <?php if ($enqHeroSec): ?>
        <div class="enq_hero_section">
            <div class="enq_hero_media" aria-hidden="true">
                <?php if (!empty($enqHeroSec['mobile_image_path']) && is_file(JISA_ROOT . '/' . ltrim($enqHeroSec['mobile_image_path'], '/'))): ?>
                    <picture>
                        <source media="(max-width: 767.98px)" srcset="<?= e(cms_asset_url($enqHeroSec['mobile_image_path'])) ?>">
                        <img src="<?= e(cms_asset_url($enqHeroSec['image_path'] ?? ($cms['enquiry_hero_image'] ?? ''), 'assets/images/banners/enquiry-hero-bedroom.jpg')) ?>" alt="<?= e(($enqHeroSec['image_alt'] ?? '') ?: 'Luxury Beige Bedroom Furniture') ?>">
                    </picture>
                <?php else: ?>
                    <img src="<?= e(cms_asset_url($enqHeroSec['image_path'] ?? ($cms['enquiry_hero_image'] ?? ''), 'assets/images/banners/enquiry-hero-bedroom.jpg')) ?>" alt="<?= e(($enqHeroSec['image_alt'] ?? '') ?: 'Luxury Beige Bedroom Furniture') ?>">
                <?php endif; ?>
                <div class="enq_hero_fade"></div>
            </div>
            <div class="container enq_hero_container">
                <div class="enq_hero_content">
                    <span class="enq_hero_accent_line" aria-hidden="true"></span>
                    <?php
                    $eTitle = ($enqHeroSec['title'] ?? '') ?: ($cms['enquiry_hero_title'] ?? 'Send an Enquiry');
                    $eTitleHtml = str_contains($eTitle, 'Enquiry')
                        ? str_replace('Enquiry', '<span>Enquiry</span>', e($eTitle))
                        : e($eTitle);
                    ?>
                    <h1 class="enq_hero_title"><?= $eTitleHtml ?></h1>
                    <p class="enq_hero_desc"><?= e(($enqHeroSec['subtitle'] ?? '') ?: ($cms['enquiry_hero_subtitle'] ?? 'Tell us your requirement and our team will get back to you shortly.')) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($enqBenSec || $enqFormSec): ?>
        <div class="enq_main_section">
            <div class="enq_bottom_decor" aria-hidden="true">
                <div class="enq_bottom_decor_arc"></div>
                <img src="<?= e(cms_asset_url($enqBottomImg, 'assets/images/home/enquiry-bottom-cabinet.jpg')) ?>" alt="<?= e($enqBenSec['image_alt'] ?? '') ?>">
            </div>

            <div class="container enq_main_container">
                <div class="enq_layout_grid">
                    <?php foreach ($enqOrdered as $eSec): ?>
                        <?php if ($eSec['section_key'] === 'enquiry_benefits'): ?>
                            <div class="enq_benefits_col">
                                <?php foreach (array_filter(is_array($enqBenItems) ? $enqBenItems : [], static fn ($b) => ($b['is_active'] ?? true) && !empty($b['title'])) as $ben): ?>
                                    <div class="enq_benefit_item">
                                        <div class="enq_benefit_icon" aria-hidden="true">
                                            <?php switch ($ben['icon'] ?? 'headset'):
                                                case 'shield': ?>
                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3.2L19 6.2V11.5C19 16.1 16 19.8 12 21C8 19.8 5 16.1 5 11.5V6.2L12 3.2Z" stroke="#E56812" stroke-width="1.8" stroke-linejoin="round"/><path d="M9.2 12.1L11.2 14.1L15.2 10.1" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                    <?php break;
                                                case 'sliders': ?>
                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 7H20M4 12H20M4 17H20" stroke="#E56812" stroke-width="1.8" stroke-linecap="round"/><circle cx="9" cy="7" r="2" fill="#FCEAD9" stroke="#E56812" stroke-width="1.8"/><circle cx="15" cy="12" r="2" fill="#FCEAD9" stroke="#E56812" stroke-width="1.8"/><circle cx="10.5" cy="17" r="2" fill="#FCEAD9" stroke="#E56812" stroke-width="1.8"/></svg>
                                                    <?php break;
                                                default: ?>
                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 13V11.5C4.5 7.36 7.86 4 12 4C16.14 4 19.5 7.36 19.5 11.5V13" stroke="#E56812" stroke-width="1.8" stroke-linecap="round"/><rect x="3.5" y="11.5" width="3.2" height="5.5" rx="1.5" stroke="#E56812" stroke-width="1.8"/><rect x="17.3" y="11.5" width="3.2" height="5.5" rx="1.5" stroke="#E56812" stroke-width="1.8"/><path d="M19 16.8V17.5C19 19.16 17.66 20.5 16 20.5H12.5" stroke="#E56812" stroke-width="1.8" stroke-linecap="round"/></svg>
                                            <?php endswitch; ?>
                                        </div>
                                        <div class="enq_benefit_text">
                                            <h3><?= e($ben['title']) ?></h3>
                                            <p><?= e($ben['description'] ?? '') ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($eSec['section_key'] === 'enquiry_form'): ?>
                            <div class="enq_form_card">
                                <?php
                                $fHeading = ($eSec['title'] ?? '') ?: ($cms['enquiry_form_heading'] ?? 'Enquiry Form');
                                $fHeadingHtml = str_starts_with($fHeading, 'Enquiry')
                                    ? '<span>Enquiry</span>' . e(substr($fHeading, 7))
                                    : e($fHeading);
                                ?>
                                <h2 class="enq_form_heading"><?= $fHeadingHtml ?></h2>

                                <?php if ($enqSuccess): ?>
                                    <div class="enq_alert is-success" role="status">
                                        <i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i><?= e($enqSuccess) ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($enqError): ?>
                                    <div class="enq_alert is-error" role="alert"><?= e($enqError) ?></div>
                                <?php endif; ?>

                                <form action="<?= e(route_url('/enquiry')) ?>" method="post" novalidate>
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="source" value="page">

                                    <div class="enq_fields_grid">
                                        <div class="enq_field_group">
                                            <label for="enq_fullname" class="enq_field_label">Full Name <span class="enq_req">*</span></label>
                                            <div class="enq_input_box">
                                                <span class="enq_input_prefix" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="8.5" r="3.2" stroke="#E56812" stroke-width="1.8"/><path d="M5.5 19.2C5.5 15.9 8.4 13.8 12 13.8C15.6 13.8 18.5 15.9 18.5 19.2" stroke="#E56812" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                                                <input type="text" id="enq_fullname" name="fullname" value="<?= e(old('fullname')) ?>" placeholder="Enter your name" required>
                                            </div>
                                        </div>

                                        <div class="enq_field_group">
                                            <label for="enq_phonenumber" class="enq_field_label">Mobile Number <span class="enq_req">*</span></label>
                                            <div class="enq_input_box">
                                                <span class="enq_input_prefix" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.4 3.5H8.8C9.3 3.5 9.75 3.85 9.85 4.35L10.65 7.95C10.74 8.38 10.55 8.82 10.18 9.05L8.35 10.15C9.5 12.5 11.5 14.5 13.85 15.65L14.95 13.82C15.18 13.45 15.62 13.26 16.05 13.35L19.65 14.15C20.15 14.25 20.5 14.7 20.5 15.2V18.6C20.5 19.65 19.6 20.5 18.55 20.42C10.95 19.85 4.15 13.05 3.58 5.45C3.5 4.4 4.35 3.5 5.4 3.5Z" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                                <input type="tel" id="enq_phonenumber" name="phonenumber" value="<?= e(old('phonenumber')) ?>" placeholder="Enter mobile number" required>
                                            </div>
                                        </div>

                                        <div class="enq_field_group">
                                            <label for="enq_emailadd" class="enq_field_label">Email Address</label>
                                            <div class="enq_input_box">
                                                <span class="enq_input_prefix" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3.2" y="5.2" width="17.6" height="13.6" rx="2.4" stroke="#E56812" stroke-width="1.8"/><path d="M4.2 6.5L12 12.6L19.8 6.5" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                                <input type="email" id="enq_emailadd" name="emailadd" value="<?= e(old('emailadd')) ?>" placeholder="Enter email address">
                                            </div>
                                        </div>

                                        <div class="enq_field_group">
                                            <label for="enq_city" class="enq_field_label">City</label>
                                            <div class="enq_input_box">
                                                <span class="enq_input_prefix" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 20.5C12 20.5 18 14.5 18 9.8C18 6.4 15.3 3.7 12 3.7C8.7 3.7 6 6.4 6 9.8C6 14.5 12 20.5 12 20.5Z" stroke="#E56812" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="9.8" r="2.3" stroke="#E56812" stroke-width="1.8"/></svg></span>
                                                <input type="text" id="enq_city" name="city" value="<?= e(old('city')) ?>" placeholder="Enter your city">
                                            </div>
                                        </div>

                                        <div class="enq_field_group">
                                            <label for="enq_product" class="enq_field_label">Select Series / Product <span class="enq_req">*</span></label>
                                            <div class="enq_input_box enq_select_box">
                                                <span class="enq_input_prefix" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="4" width="6.5" height="6.5" rx="1.4" stroke="#E56812" stroke-width="1.8"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.4" stroke="#E56812" stroke-width="1.8"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.4" stroke="#E56812" stroke-width="1.8"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.4" stroke="#E56812" stroke-width="1.8"/></svg></span>
                                                <select id="enq_product" name="product" required>
                                                    <option value="" disabled <?= old('product') ? '' : 'selected' ?>>Choose product series</option>
                                                    <optgroup label="Furniture Series">
                                                        <?php foreach ($seriesCategories as $cat): ?>
                                                            <option value="<?= e($cat['display_label']) ?>" <?= old('product') === $cat['display_label'] ? 'selected' : '' ?>><?= e($cat['display_label']) ?></option>
                                                        <?php endforeach; ?>
                                                    </optgroup>
                                                    <?php if (!empty($seriesProducts)): ?>
                                                        <optgroup label="Individual Products">
                                                            <?php foreach ($seriesProducts as $prod): ?>
                                                                <?php $val = 'product:' . $prod['id']; ?>
                                                                <option value="<?= e($val) ?>" <?= old('product') === $val ? 'selected' : '' ?>><?= e($prod['name']) ?> (<?= e($prod['category_name']) ?>)</option>
                                                            <?php endforeach; ?>
                                                        </optgroup>
                                                    <?php endif; ?>
                                                </select>
                                                <span class="enq_select_chevron" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                                            </div>
                                        </div>

                                        <div class="enq_field_group">
                                            <label for="enq_requirement" class="enq_field_label">Requirement Details <span class="enq_req">*</span></label>
                                            <div class="enq_input_box enq_textarea_box">
                                                <span class="enq_input_prefix" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.2 4.8L19.2 8.8L8.4 19.6H4.4V15.6L15.2 4.8Z" stroke="#E56812" stroke-width="1.8" stroke-linejoin="round"/><path d="M12.8 7.2L16.8 11.2" stroke="#E56812" stroke-width="1.8"/></svg></span>
                                                <textarea id="enq_requirement" name="requirement" rows="4" placeholder="Tell us about your requirement..." required><?= e(old('requirement')) ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="enq_submit_wrap">
                                        <button type="submit" class="enq_submit_btn">
                                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                                            <span><?= e(($eSec['button_text'] ?? '') ?: ($cms['enquiry_submit_text'] ?? 'Send Enquiry')) ?></span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php clear_old_input(); require JISA_ROOT . '/includes/footer.php'; ?>
