<?php
$sec = $section ?? cms_section('discover_collection');
$rawSlides = is_array($sec['items'] ?? null) ? $sec['items'] : [];
$collectionSlides = array_values(array_filter($rawSlides, static fn ($s) => ($s['is_active'] ?? true) && !empty($s['image'])));
if (empty($collectionSlides)) {
    $collectionSlides = [
        ['image' => 'assets/images/banners/hero-living-room.jpg', 'alt' => 'Jisa Decor Luxury Living Room Sofa & Wooden Center Table', 'position' => 'center 82%'],
        ['image' => 'assets/images/banners/banner-big-img2.jpg', 'alt' => 'Jisa Decor Premium Sofa Collection', 'position' => 'center center'],
        ['image' => 'assets/images/banners/banner-big-img1.jpg', 'alt' => 'Jisa Decor Crafted Bedroom Collection', 'position' => 'center center'],
        ['image' => 'assets/images/banners/banner-big-img4.jpg', 'alt' => 'Jisa Decor Center Table Collection', 'position' => 'center center'],
    ];
}
$totalSlides = count($collectionSlides);
?>
<div class="discover_collection_section">
    <div class="container">
        <div class="discover_collection_card" id="discoverCollectionSlider" data-total="<?= (int) $totalSlides ?>">
            <div class="discover_progress_bar" id="discoverProgressBar" style="width: 33%;"></div>

            <div class="discover_card_header">
                <a href="<?= e(route_url(($sec['button_url'] ?? '') ?: '/products')) ?>" class="discover_heading_link">
                    <span class="discover_heading_text"><?= e(($sec['title'] ?? '') ?: 'DISCOVER OUR COLLECTION') ?></span>
                    <span class="discover_arrow_badge" aria-hidden="true">
                        <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </a>

                <div class="discover_counter" aria-live="polite">
                    <span id="discoverCurrentNum">01</span> / <?= e(str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT)) ?>
                </div>
            </div>

            <div class="discover_image_frame" title="Click to view next collection">
                <div class="discover_slides_track">
                    <?php foreach ($collectionSlides as $idx => $slide): ?>
                        <div class="discover_slide <?= $idx === 0 ? 'is-active' : '' ?>">
                            <img
                                src="<?= e(cms_asset_url($slide['image'] ?? '', 'assets/images/banners/hero-living-room.jpg')) ?>"
                                alt="<?= e($slide['alt'] ?? 'Jisa Decor Collection') ?>"
                                style="object-position: <?= e($slide['position'] ?? 'center center') ?>;"
                            >
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
