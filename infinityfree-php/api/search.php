<?php
/**
 * Public Live Search JSON API (/search?q=...)
 */

declare(strict_types=1);

$q = trim((string) ($_GET['q'] ?? ''));
if ($q === '') {
    json_response(['categories' => [], 'products' => []]);
}

// Normalize common spelling variant between UI ("Laminate") and DB ("Leminate")
$altQ = preg_replace('/laminate/i', 'Leminate', $q) ?? $q;
$terms = array_values(array_unique([$q, $altQ]));

$catWhereParts = [];
$catParams = [];
foreach ($terms as $t) {
    $catWhereParts[] = '(name LIKE ? OR slug LIKE ?)';
    $catParams[] = '%' . $t . '%';
    $catParams[] = '%' . slugify($t) . '%';
}

$catRows = db_all(
    'SELECT id, name, slug FROM categories WHERE is_active = 1 AND (' . implode(' OR ', $catWhereParts) . ') ORDER BY sort_order ASC LIMIT 6',
    $catParams
);

$categories = array_map(static fn ($c) => [
    'name' => $c['slug'] === 'isi-full-leminate' ? 'ISI Full Laminate' : $c['name'],
    'url'  => route_url('/' . $c['slug']),
], $catRows);

$prdWhereParts = [];
$prdParams = [];
foreach ($terms as $t) {
    $like = '%' . $t . '%';
    $prdWhereParts[] = '(p.name LIKE ? OR p.slug LIKE ? OR p.description LIKE ? OR c.name LIKE ?)';
    $prdParams[] = $like;
    $prdParams[] = $like;
    $prdParams[] = $like;
    $prdParams[] = $like;
}

$prdRows = db_all(
    'SELECT p.id, p.name, p.slug, c.name AS category_name, c.slug AS category_slug,
            COALESCE(
                (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC LIMIT 1),
                ""
            ) AS primary_image_path
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     WHERE p.is_active = 1 AND c.is_active = 1 AND (' . implode(' OR ', $prdWhereParts) . ')
     ORDER BY p.sort_order ASC, p.id DESC
     LIMIT 12',
    $prdParams
);

$products = array_map(static fn ($p) => [
    'name'     => $p['name'],
    'category' => $p['category_slug'] === 'isi-full-leminate' ? 'ISI Full Laminate' : $p['category_name'],
    'image'    => $p['primary_image_path'] ? asset_url($p['primary_image_path']) : '',
    'url'      => route_url('/' . $p['category_slug'] . '/' . $p['slug']),
], $prdRows);

json_response(['categories' => $categories, 'products' => $products]);
