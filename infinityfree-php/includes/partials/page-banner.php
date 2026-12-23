<?php
$bannerTitle = $bannerTitle ?? '';
$breadcrumbs = $breadcrumbs ?? [];
?>
<div class="inner_page_title_bg" style="background: url('<?= e(asset_url('assets/images/banners/about-page-banner-bg.jpg')) ?>') center center no-repeat;">
    <div class="container">
        <h1><?= e($bannerTitle) ?></h1>
        <div class="header_link">
            <a href="<?= e(route_url('/')) ?>">Home</a>
            <?php foreach ($breadcrumbs as $crumb): ?>
                <span>/</span>
                <?php if (!empty($crumb['url'])): ?>
                    <a href="<?= e(route_url($crumb['url'])) ?>"><?= e($crumb['label']) ?></a>
                <?php else: ?>
                    <?= e($crumb['label']) ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
