<?php
/**
 * Admin Products Listing + Store / Update / Delete / DeleteImage
 */

declare(strict_types=1);

$action = $action ?? 'index';
$productId = (int) ($productId ?? 0);
$imageId = (int) ($imageId ?? 0);

$uniqueProductSlug = static function (int $categoryId, string $base, int $ignoreId = 0): string {
    $slug = slugify($base) ?: 'product';
    $candidate = $slug;
    $counter = 2;
    while (db_val('SELECT COUNT(*) FROM products WHERE category_id = ? AND slug = ? AND id != ?', [$categoryId, $candidate, $ignoreId], 0) > 0) {
        $candidate = $slug . '-' . $counter++;
    }
    return $candidate;
};

$parseSpecs = static function (): array {
    $labels = $_POST['spec_label'] ?? [];
    $icons = $_POST['spec_icon'] ?? [];
    $values = $_POST['spec_value'] ?? [];
    $specs = [];
    if (!is_array($labels)) {
        return [];
    }
    foreach ($labels as $i => $lbl) {
        $label = trim((string) $lbl);
        $val = trim((string) ($values[$i] ?? ''));
        if ($label === '' && $val === '') {
            continue;
        }
        $specs[] = [
            'icon'   => trim((string) ($icons[$i] ?? 'fa-solid fa-layer-group')) ?: 'fa-solid fa-layer-group',
            'label'  => $label,
            'values' => [nl2br(e($val), false)],
        ];
    }
    return $specs;
};

$handleImageUploads = static function (int $pid, int $catId, string $pSlug, string $pName): array {
    $files = normalize_files_array($_FILES['images'] ?? null);
    if (empty($files)) {
        return [];
    }
    $cat = db_one('SELECT slug FROM categories WHERE id = ? LIMIT 1', [$catId]);
    $folder = 'assets/images/products/' . ($cat ? $cat['slug'] : 'general');
    $hasPrimary = (int) db_val('SELECT COUNT(*) FROM product_images WHERE product_id = ? AND is_primary = 1', [$pid], 0) > 0;
    $nextOrder = (int) db_val('SELECT COALESCE(MAX(sort_order), 0) FROM product_images WHERE product_id = ?', [$pid], 0) + 1;
    $errs = [];
    $now = db_now();

    foreach ($files as $idx => $f) {
        $up = save_uploaded_file($f, $folder, ['jpg', 'jpeg', 'png', 'webp'], ['image/jpeg', 'image/png', 'image/webp'], 5242880, $pSlug);
        if (!$up['ok']) {
            $errs[] = ($f['name'] ?? 'Image') . ': ' . ($up['error'] ?? 'Upload failed.');
            continue;
        }
        db_insert(
            'INSERT INTO product_images (product_id, image_path, alt_text, is_primary, sort_order, created_at, updated_at) VALUES (?,?,?,?,?,?,?)',
            [$pid, $up['path'], $pName, (!$hasPrimary && $idx === 0) ? 1 : 0, $nextOrder++, $now, $now]
        );
        $hasPrimary = true;
    }
    return $errs;
};

if ($action === 'store' || $action === 'update') {
    require_csrf();
    $catId = (int) ($_POST['category_id'] ?? 0);
    $name = trim((string) ($_POST['name'] ?? ''));
    $rawSlug = trim((string) ($_POST['slug'] ?? ''));
    $desc = trim((string) ($_POST['description'] ?? ''));
    $sortOrder = max(0, (int) ($_POST['sort_order'] ?? 0));
    $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;
    $isActive = !empty($_POST['is_active']) ? 1 : 0;
    $metaTitle = trim((string) ($_POST['meta_title'] ?? '')) ?: null;
    $metaDesc = trim((string) ($_POST['meta_description'] ?? '')) ?: null;

    $catExists = (int) db_val('SELECT COUNT(*) FROM categories WHERE id = ?', [$catId], 0) > 0;
    if (!$catExists || $name === '') {
        set_old_input($_POST);
        flash_set('error', !$catExists ? 'Please select a valid category.' : 'Product Name is required.');
        redirect($action === 'update' ? "/admin/products/{$productId}/edit" : '/admin/products/create');
    }

    $slug = $uniqueProductSlug($catId, $rawSlug ?: $name, $action === 'update' ? $productId : 0);
    $specsJson = json_encode($parseSpecs(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $now = db_now();

    if ($action === 'store') {
        $newId = db_insert(
            'INSERT INTO products (category_id, name, slug, description, specifications, is_featured, sort_order, is_active, meta_title, meta_description, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)',
            [$catId, $name, $slug, $desc, $specsJson, $isFeatured, $sortOrder, $isActive, $metaTitle, $metaDesc, $now, $now]
        );
        $upErrs = $handleImageUploads($newId, $catId, $slug, $name);
        clear_old_input();
        if (!empty($upErrs)) {
            flash_set('error', implode(' ', $upErrs));
        }
        flash_set('success', 'Product created successfully.');
        redirect('/admin/products');
    }

    $existing = db_one('SELECT * FROM products WHERE id = ? LIMIT 1', [$productId]);
    if (!$existing) {
        flash_set('error', 'Product not found.');
        redirect('/admin/products');
    }

    db_exec(
        'UPDATE products SET category_id=?, name=?, slug=?, description=?, specifications=?, is_featured=?, sort_order=?, is_active=?, meta_title=?, meta_description=?, updated_at=? WHERE id=?',
        [$catId, $name, $slug, $desc, $specsJson, $isFeatured, $sortOrder, $isActive, $metaTitle, $metaDesc, $now, $productId]
    );

    if (!empty($_POST['primary_image_id'])) {
        $primId = (int) $_POST['primary_image_id'];
        db_exec('UPDATE product_images SET is_primary = 0 WHERE product_id = ?', [$productId]);
        db_exec('UPDATE product_images SET is_primary = 1 WHERE product_id = ? AND id = ?', [$productId, $primId]);
    }

    $upErrs = $handleImageUploads($productId, $catId, $slug, $name);
    clear_old_input();
    if (!empty($upErrs)) {
        flash_set('error', implode(' ', $upErrs));
    }
    flash_set('success', 'Product updated successfully.');
    redirect("/admin/products/{$productId}/edit");
}

if ($action === 'destroy') {
    require_csrf();
    db_exec('DELETE FROM product_images WHERE product_id = ?', [$productId]);
    db_exec('DELETE FROM products WHERE id = ?', [$productId]);
    flash_set('success', 'Product deleted successfully.');
    redirect('/admin/products');
}

if ($action === 'delete_image') {
    require_csrf();
    $img = db_one('SELECT * FROM product_images WHERE id = ? AND product_id = ? LIMIT 1', [$imageId, $productId]);
    if ($img) {
        $wasPrim = (int) $img['is_primary'] === 1;
        db_exec('DELETE FROM product_images WHERE id = ?', [$imageId]);
        if ($wasPrim) {
            $first = db_one('SELECT id FROM product_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC LIMIT 1', [$productId]);
            if ($first) {
                db_exec('UPDATE product_images SET is_primary = 1 WHERE id = ?', [$first['id']]);
            }
        }
    }
    flash_set('success', 'Product image removed.');
    redirect("/admin/products/{$productId}/edit");
}

// INDEX
$catFilter = trim((string) ($_GET['category_id'] ?? ''));
$search = trim((string) ($_GET['search'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));

$where = [];
$params = [];
if ($catFilter !== '' && is_numeric($catFilter)) {
    $where[] = 'p.category_id = ?';
    $params[] = (int) $catFilter;
}
if ($search !== '') {
    $where[] = 'p.name LIKE ?';
    $params[] = '%' . $search . '%';
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$total = (int) db_val("SELECT COUNT(*) FROM products p{$whereSql}", $params, 0);
$pager = paginate_meta($total, 25, $page);

$products = db_all(
    "SELECT p.*, c.name AS category_name,
            (SELECT COUNT(*) FROM product_images pi WHERE pi.product_id = p.id) AS images_count,
            COALESCE(
                (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC LIMIT 1),
                ''
            ) AS primary_image_path
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     {$whereSql}
     ORDER BY p.category_id ASC, p.sort_order ASC, p.id ASC
     LIMIT {$pager['per_page']} OFFSET {$pager['offset']}",
    $params
);

$categories = db_all('SELECT id, name FROM categories ORDER BY sort_order ASC, id ASC');

$adminPageTitle = 'Manage Products';
$adminMenu = 'products';
$adminSubmenu = 'all';

require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="card mb-3">
    <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form method="get" class="d-flex gap-2 flex-wrap align-items-center flex-grow-1">
            <select name="category_id" class="form-select form-select-sm flex-grow-1" style="max-width:220px;min-width:150px;">
                <option value="">All Categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (string) $catFilter === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="search" class="form-control form-control-sm flex-grow-1" style="max-width:220px;min-width:140px;" placeholder="Search product..." value="<?= e($search) ?>">
            <button class="btn btn-sm btn-dark px-4" type="submit">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
            </button>
            <?php if ($catFilter !== '' || $search !== ''): ?>
                <a href="<?= e(route_url('/admin/products')) ?>" class="btn btn-sm btn-outline-secondary px-3">Reset</a>
            <?php endif; ?>
        </form>
        <a href="<?= e(route_url('/admin/products/create')) ?>" class="btn btn-sm btn-jisa px-4 py-2">
            <i class="fa-solid fa-plus me-1"></i> Add Product
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Home Featured</th>
                    <th>Images</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">No products found matching your filters.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <img src="<?= e(asset_url($product['primary_image_path'] ?? '')) ?>" alt="<?= e($product['name']) ?>" style="width:68px;height:46px;object-fit:cover;border-radius:14px;border:1px solid #EBDCCB;">
                            </td>
                            <td class="fw-semibold"><?= e($product['name']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($product['category_name'] ?? '—') ?></span></td>
                            <td>
                                <?php if (!empty($product['is_featured'])): ?>
                                    <span class="badge" style="background:#FFF0DF;color:#C85A00;border:1px solid #F2D2B0;">Home Featured</span>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= (int) $product['images_count'] ?></span></td>
                            <td><span class="badge bg-<?= !empty($product['is_active']) ? 'success' : 'secondary' ?>"><?= !empty($product['is_active']) ? 'Active' : 'Hidden' ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= e(route_url('/admin/products/' . $product['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary px-3 me-1">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                </a>
                                <form action="<?= e(route_url('/admin/products/' . $product['id'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this product?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="btn btn-sm btn-outline-danger px-3" type="submit"><i class="fa-solid fa-trash me-1"></i>Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php $pgHtml = pagination_html($pager, array_filter(['category_id' => $catFilter, 'search' => $search]), '/admin/products'); ?>
    <?php if ($pgHtml): ?>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="small text-muted">Showing <?= count($products) ?> of <?= (int) $pager['total'] ?> products</span>
            <?= $pgHtml ?>
        </div>
    <?php endif; ?>
</div>
<?php require JISA_ROOT . '/admin/includes/layout_bottom.php'; ?>
