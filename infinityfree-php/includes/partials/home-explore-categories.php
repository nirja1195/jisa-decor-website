<?php
$sec = $section ?? cms_section('explore_categories');
$rawItems = is_array($sec['items'] ?? null) ? $sec['items'] : [];
$exploreItems = array_values(array_filter($rawItems, static fn ($i) => ($i['is_active'] ?? true) && !empty($i['title']) && !empty($i['slug'])));
?>
<div class="explore_category_section">
    <div class="container">
        <div class="explore_category_header">
            <?php if (!empty($sec['eyebrow'])): ?>
                <p class="explore_category_eyebrow"><?= e($sec['eyebrow']) ?></p>
            <?php endif; ?>
            <?php if (!empty($sec['title'])): ?>
                <h2 class="explore_category_title"><?= e($sec['title']) ?></h2>
            <?php endif; ?>
        </div>

        <div class="explore_category_grid">
            <?php foreach ($exploreItems as $item): ?>
                <a href="<?= e(route_url('/' . $item['slug'])) ?>" class="explore_category_card">
                    <div class="explore_category_thumb">
                        <img
                            src="<?= e(cms_asset_url($item['image'] ?? '', 'assets/images/categories/explore-bedroom-showroom.jpg')) ?>"
                            alt="<?= e($item['alt'] ?? $item['title']) ?>"
                            <?php if (!empty($item['position'])): ?>style="object-position: <?= e($item['position']) ?>;"<?php endif; ?>
                        >
                    </div>
                    <h3 class="explore_category_name"><?= e($item['title']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
