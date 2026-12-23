<?php
$sec = $section ?? cms_section('signature_collection');
?>
<?php if ($sec && !empty($sec['is_active'])): ?>
<div class="signature_collection_section">
    <div class="container">
        <div class="signature_header">
            <?php if (!empty($sec['eyebrow'])): ?>
                <p class="signature_eyebrow"><?= e($sec['eyebrow']) ?></p>
            <?php endif; ?>
            <?php if (!empty($sec['title'])): ?>
                <h2 class="signature_title"><?= e($sec['title']) ?></h2>
            <?php endif; ?>
        </div>

        <div class="signature_banner_wrap">
            <img src="<?= e(cms_asset_url($sec['image_path'] ?? '', 'assets/images/banners/signature-collection.jpg')) ?>" alt="<?= e(($sec['image_alt'] ?? '') ?: (($sec['title'] ?? '') ?: 'Jisa Decor Signature Collection')) ?>">
        </div>

        <?php if (!empty($sec['description'])): ?>
            <p class="signature_desc"><?= e($sec['description']) ?></p>
        <?php endif; ?>

        <?php if (!empty($sec['button_text'])): ?>
            <a href="<?= e(route_url(($sec['button_url'] ?? '') ?: '/products?series=signature')) ?>" class="signature_cta_link">
                <span class="signature_cta_text"><?= e($sec['button_text']) ?></span>
                <span class="discover_arrow_badge" aria-hidden="true">
                    <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
