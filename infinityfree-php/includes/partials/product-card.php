<?php
/** @var array $productCard */
$pcCatSlug = $productCard['category_slug'] ?? '';
$pcCatName = $productCard['category_name'] ?? '';
$pcImg = $productCard['primary_image_path'] ?? '';
?>
<div class="product_box">
    <a href="<?= e(route_url('/' . $pcCatSlug . '/' . $productCard['slug'])) ?>">
        <img src="<?= e(asset_url($pcImg)) ?>" alt="<?= e($productCard['name']) ?>">
        <h4><?= e($productCard['name']) ?></h4>
        <p><?= e($pcCatName) ?></p>
    </a>
</div>
