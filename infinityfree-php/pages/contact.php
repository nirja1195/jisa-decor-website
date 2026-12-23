<?php
/**
 * Public Contact Us Page (/contact-us)
 */

declare(strict_types=1);

$cms = cms_settings();
$cmsPages = cms_pages();
$contactPage = $cmsPages['contact'] ?? null;
$contactOrdered = cms_active_page_sections('contact');
$byKey = [];
foreach ($contactOrdered as $cs) {
    $byKey[$cs['section_key']] = $cs;
}
$heroSec = $byKey['contact_hero'] ?? null;
$infoSec = $byKey['contact_info_cards'] ?? null;
$formSec = $byKey['contact_form'] ?? null;
$showroomSec = $byKey['contact_showroom'] ?? null;

$pageTitle = (!empty($contactPage['meta_title']) ? $contactPage['meta_title'] : null) ?? ($cms['contact_meta_title'] ?? 'Contact Us – Jisa Decor');
$metaDescription = (!empty($contactPage['meta_description']) ? $contactPage['meta_description'] : null) ?? ($cms['contact_meta_description'] ?? '');
$metaKeywords = $contactPage['meta_keywords'] ?? ($cms['seo_default_keywords'] ?? '');

$contactSuccess = flash_get('contact_success');
$contactError = flash_get('error');

require JISA_ROOT . '/includes/header.php';
?>
<section class="contact_page_clone">
    <div class="container">
        <?php if ($heroSec): ?>
            <div class="contact_clone_hero">
                <div class="contact_clone_hero_media" aria-hidden="true">
                    <?php if (!empty($heroSec['mobile_image_path']) && is_file(JISA_ROOT . '/' . ltrim($heroSec['mobile_image_path'], '/'))): ?>
                        <picture>
                            <source media="(max-width: 767.98px)" srcset="<?= e(cms_asset_url($heroSec['mobile_image_path'])) ?>">
                            <img src="<?= e(cms_asset_url($heroSec['image_path'] ?? ($cms['contact_hero_image'] ?? ''), 'assets/images/banners/hero-living-room.jpg')) ?>" alt="<?= e(($heroSec['image_alt'] ?? '') ?: 'Jisa Decor Living Room Furniture') ?>">
                        </picture>
                    <?php else: ?>
                        <img src="<?= e(cms_asset_url($heroSec['image_path'] ?? ($cms['contact_hero_image'] ?? ''), 'assets/images/banners/hero-living-room.jpg')) ?>" alt="<?= e(($heroSec['image_alt'] ?? '') ?: 'Jisa Decor Living Room Furniture') ?>">
                    <?php endif; ?>
                </div>
                <div class="contact_clone_hero_content">
                    <p class="contact_clone_hero_eyebrow">
                        <span class="contact_clone_eyebrow_line" aria-hidden="true"></span><?= e(($heroSec['eyebrow'] ?? '') ?: ($cms['contact_hero_eyebrow'] ?? 'CONTACT US')) ?>
                    </p>
                    <?php
                    $cTitle = ($heroSec['title'] ?? '') ?: ($cms['contact_hero_title'] ?? 'Get in Touch with Us');
                    $cTitleHtml = str_ends_with($cTitle, 'Us')
                        ? e(substr($cTitle, 0, -2)) . '<span>Us</span>'
                        : e($cTitle);
                    $cSub = ($heroSec['subtitle'] ?? '') ?: ($cms['contact_hero_subtitle'] ?? '');
                    ?>
                    <h1 class="contact_clone_hero_title"><?= $cTitleHtml ?></h1>
                    <?php if (!empty($cSub)): ?>
                        <p class="contact_clone_hero_subtitle"><?= e($cSub) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($infoSec || $formSec || $showroomSec): ?>
            <?php
            $infoSet = $infoSec['settings'] ?? [];
            $cPhoneHref = $infoSet['phone_href'] ?? ($cms['contact_phone_href'] ?? '+916356612046');
            $cPhone = $infoSet['phone'] ?? ($cms['contact_phone'] ?? '63566 12046');
            $cEmail = $infoSet['email'] ?? ($cms['contact_email'] ?? 'info@jisadecor.com');
            $cMap = $infoSet['map_url'] ?? ($cms['map_url'] ?: 'https://maps.app.goo.gl/yndTtF7Yms5EFKjm6?g_st=ic');
            $cAddress = $infoSet['address'] ?? ($cms['contact_address'] ?? "Sainath Wood Furniture,\nNavi Pipar Road, Lalpur,\nJamnagar, Gujarat – 361280");
            $cHours = $infoSet['hours'] ?? ($cms['business_hours'] ?? 'Mon – Sat : 10:00 AM – 8:00 PM');
            ?>
            <div class="contact_clone_main_grid">
                <?php foreach ($contactOrdered as $secItem): ?>
                    <?php if ($secItem['section_key'] === 'contact_info_cards'): ?>
                        <div class="contact_clone_cards_col">
                            <a href="tel:<?= e($cPhoneHref) ?>" class="contact_info_pill_card">
                                <span class="contact_card_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.4 3.5H8.8C9.3 3.5 9.75 3.85 9.85 4.35L10.65 7.95C10.74 8.38 10.55 8.82 10.18 9.05L8.35 10.15C9.5 12.5 11.5 14.5 13.85 15.65L14.95 13.82C15.18 13.45 15.62 13.26 16.05 13.35L19.65 14.15C20.15 14.25 20.5 14.7 20.5 15.2V18.6C20.5 19.65 19.6 20.5 18.55 20.42C10.95 19.85 4.15 13.05 3.58 5.45C3.5 4.4 4.35 3.5 5.4 3.5Z" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="contact_card_body">
                                    <strong><?= e($infoSet['phone_label'] ?? 'Call Us') ?></strong>
                                    <span><?= e($cPhone) ?></span>
                                </span>
                            </a>

                            <a href="mailto:<?= e($cEmail) ?>" class="contact_info_pill_card">
                                <span class="contact_card_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="#E56812" stroke-width="1.8"/><path d="M3.8 6.2L12 12.6L20.2 6.2" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="contact_card_body">
                                    <strong><?= e($infoSet['email_label'] ?? 'Email Us') ?></strong>
                                    <span><?= e($cEmail) ?></span>
                                </span>
                            </a>

                            <a href="<?= e($cMap) ?>" target="_blank" rel="noopener" class="contact_info_pill_card">
                                <span class="contact_card_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 21C12 21 18.5 14.6 18.5 9.8C18.5 6.04 15.59 3 12 3C8.41 3 5.5 6.04 5.5 9.8C5.5 14.6 12 21 12 21Z" stroke="#E56812" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="9.8" r="2.6" stroke="#E56812" stroke-width="1.8"/></svg></span>
                                <span class="contact_card_body">
                                    <strong><?= e($infoSet['address_label'] ?? 'Our Address') ?></strong>
                                    <span><?= nl2br(e($cAddress)) ?></span>
                                </span>
                            </a>

                            <div class="contact_info_pill_card">
                                <span class="contact_card_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="8.5" stroke="#E56812" stroke-width="1.8"/><path d="M12 7.5V12L15 13.8" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <div class="contact_card_body">
                                    <strong><?= e($infoSet['hours_label'] ?? 'Working Hours') ?></strong>
                                    <span><?= e($cHours) ?></span>
                                </div>
                            </div>
                        </div>
                    <?php elseif ($secItem['section_key'] === 'contact_form'): ?>
                        <div class="contact_clone_form_card">
                            <h2 class="contact_form_heading">
                                <span class="contact_clone_eyebrow_line" aria-hidden="true"></span><?= e(($secItem['title'] ?? '') ?: ($cms['contact_form_heading'] ?? 'Send Us a Message')) ?>
                            </h2>
                            <p class="contact_form_subtitle"><?= e(($secItem['subtitle'] ?? '') ?: ($cms['contact_form_subtitle'] ?? 'Fill out the form and our team will get back to you soon.')) ?></p>

                            <?php if ($contactSuccess): ?>
                                <div class="jisa-alert is-success mb-3"><?= e($contactSuccess) ?></div>
                            <?php endif; ?>
                            <?php if ($contactError): ?>
                                <div class="jisa-alert is-error mb-3"><?= e($contactError) ?></div>
                            <?php endif; ?>

                            <form action="<?= e(route_url('/contact-us')) ?>" method="post" class="js-ajax-form contact_clone_form">
                                <?= csrf_field() ?>
                                <div class="contact_form_row_2col">
                                    <div class="contact_input_group">
                                        <span class="contact_field_icon" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="6.5" r="3" stroke="#5C5854" stroke-width="1.5"/><path d="M4.5 16.2C4.5 13.4 6.96 11.5 10 11.5C13.04 11.5 15.5 13.4 15.5 16.2" stroke="#5C5854" stroke-width="1.5" stroke-linecap="round"/></svg></span>
                                        <input type="text" name="yourname" value="<?= e(old('yourname')) ?>" placeholder="Your Name" required aria-label="Your Name">
                                    </div>

                                    <div class="contact_input_group">
                                        <span class="contact_field_icon" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2.8" y="4.5" width="14.4" height="11" rx="2" stroke="#5C5854" stroke-width="1.5"/><path d="M3.5 5.5L10 10.6L16.5 5.5" stroke="#5C5854" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                        <input type="email" name="emailadd" value="<?= e(old('emailadd')) ?>" placeholder="Your Email" required aria-label="Your Email">
                                    </div>
                                </div>

                                <div class="contact_input_group">
                                    <span class="contact_field_icon" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.8 3.2H7.6C8.05 3.2 8.42 3.5 8.5 3.92L9.15 6.85C9.22 7.22 9.06 7.6 8.74 7.78L7.25 8.68C8.2 10.62 9.88 12.3 11.82 13.25L12.72 11.76C12.9 11.44 13.28 11.28 13.65 11.35L16.58 12C17 12.08 17.3 12.45 17.3 12.9V15.7C17.3 16.55 16.56 17.25 15.7 17.18C9.35 16.7 3.8 11.15 3.32 4.8C3.25 3.94 3.95 3.2 4.8 3.2Z" stroke="#5C5854" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                    <input type="tel" name="phone" value="<?= e(old('phone')) ?>" placeholder="Your Phone Number" pattern="[0-9\+\-\s\(\)]{7,20}" title="Please enter a valid phone number" required aria-label="Your Phone Number">
                                </div>

                                <div class="contact_input_group contact_input_textarea">
                                    <span class="contact_field_icon" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 4H15.5C16.33 4 17 4.67 17 5.5V12.5C17 13.33 16.33 14 15.5 14H8L4.2 16.8C3.85 17.05 3.35 16.8 3.35 16.36V5.5C3.35 4.67 3.67 4 4.5 4Z" stroke="#5C5854" stroke-width="1.5" stroke-linejoin="round"/></svg></span>
                                    <textarea name="message" rows="5" placeholder="Your Message" required aria-label="Your Message"><?= e(old('message')) ?></textarea>
                                </div>

                                <button type="submit" class="contact_send_btn">
                                    <span><?= e(($secItem['button_text'] ?? '') ?: ($cms['contact_form_button'] ?? 'Send Message')) ?></span>
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </button>
                                <div class="jisa-alert mt-3"></div>
                            </form>
                        </div>
                    <?php elseif ($secItem['section_key'] === 'contact_showroom'): ?>
                        <div class="contact_clone_showroom_card">
                            <img src="<?= e(cms_asset_url($secItem['image_path'] ?? ($cms['contact_showroom_image'] ?? ''), 'assets/images/products/sofa/Boss.jpg')) ?>" alt="<?= e(($secItem['image_alt'] ?? '') ?: 'Jisa Decor Showroom Reception') ?>">
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php clear_old_input(); require JISA_ROOT . '/includes/footer.php'; ?>
