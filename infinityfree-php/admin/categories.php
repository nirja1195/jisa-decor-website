<?php
/**
 * Admin All Categories Listing + Store / Update / Delete
 */

declare(strict_types=1);

$action = $action ?? 'index';
$categoryId = (int) ($categoryId ?? 0);

$uniqueCatSlug = static function (string $base, int $ignoreId = 0): string {
    $slug = slugify($base) ?: 'category';
    $cand = $slug;
    $n = 2;
    while (db_val('SELECT COUNT(*) FROM categories WHERE slug = ? AND id != ?', [$cand, $ignoreId], 0) > 0) {
        $cand = $slug . '-' . $n++;
    }
    return $cand;
};

if ($action === 'store' || $action === 'update') {
    require_csrf();
    $parentId = !empty($_POST['parent_id']) && is_numeric($_POST['parent_id']) ? (int) $_POST['parent_id'] : null;
    $name = trim((string) ($_POST['name'] ?? ''));
    $rawSlug = trim((string) ($_POST['slug'] ?? ''));
    $desc = trim((string) ($_POST['description'] ?? ''));
    $sortOrder = max(0, (int) ($_POST['sort_order'] ?? 0));
    $showOnHome = !empty($_POST['show_on_home']) ? 1 : 0;
    $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;
    $isActive = !empty($_POST['is_active']) ? 1 : 0;

    if ($name === '') {
        set_old_input($_POST);
        flash_set('error', 'Category Name is required.');
        redirect($action === 'update' ? "/admin/categories/{$categoryId}/edit" : '/admin/categories/create');
    }
    if ($action === 'update' && $parentId === $categoryId) {
        set_old_input($_POST);
        flash_set('error', 'A category cannot be its own parent.');
        redirect("/admin/categories/{$categoryId}/edit");
    }

    $existing = $action === 'update' ? db_one('SELECT * FROM categories WHERE id = ? LIMIT 1', [$categoryId]) : null;
    if ($action === 'update' && !$existing) {
        flash_set('error', 'Category not found.');
        redirect('/admin/categories');
    }

    $slug = $uniqueCatSlug($rawSlug ?: $name, $action === 'update' ? $categoryId : 0);
    $imagePath = $existing['image_path'] ?? null;
    $heroPath = $existing['hero_image_path'] ?? null;

    if (!empty($_POST['remove_image'])) {
        $imagePath = null;
    }
    if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $up = save_uploaded_file($_FILES['image'], 'assets/images/categories', ['jpg', 'jpeg', 'png', 'webp'], ['image/jpeg', 'image/png', 'image/webp'], 5242880, $slug);
        if (!$up['ok']) {
            set_old_input($_POST);
            flash_set('error', $up['error'] ?? 'Category image upload failed.');
            redirect($action === 'update' ? "/admin/categories/{$categoryId}/edit" : '/admin/categories/create');
        }
        $imagePath = $up['path'];
    }

    if (!empty($_POST['remove_hero_image'])) {
        $heroPath = null;
    }
    if (!empty($_FILES['hero_image']) && ($_FILES['hero_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $up = save_uploaded_file($_FILES['hero_image'], 'assets/images/banners', ['jpg', 'jpeg', 'png', 'webp'], ['image/jpeg', 'image/png', 'image/webp'], 10485760, 'cat-hero-' . $slug);
        if ($up['ok']) {
            $heroPath = $up['path'];
        }
    }

    $now = db_now();
    if ($action === 'store') {
        db_insert(
            'INSERT INTO categories (parent_id, name, slug, description, image_path, hero_image_path, show_on_home, is_featured, sort_order, is_active, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)',
            [$parentId, $name, $slug, $desc, $imagePath, $heroPath, $showOnHome, $isFeatured, $sortOrder, $isActive, $now, $now]
        );
        clear_old_input();
        flash_set('success', 'Category created successfully.');
        redirect('/admin/categories');
    }

    db_exec(
        'UPDATE categories SET parent_id=?, name=?, slug=?, description=?, image_path=?, hero_image_path=?, show_on_home=?, is_featured=?, sort_order=?, is_active=?, updated_at=? WHERE id=?',
        [$parentId, $name, $slug, $desc, $imagePath, $heroPath, $showOnHome, $isFeatured, $sortOrder, $isActive, $now, $categoryId]
    );
    clear_old_input();
    flash_set('success', 'Category updated successfully.');
    redirect('/admin/categories');
}

if ($action === 'destroy') {
    require_csrf();
    db_exec('DELETE FROM categories WHERE id = ?', [$categoryId]);
    flash_set('success', 'Category deleted.');
    redirect('/admin/categories');
}

$search = trim((string) ($_GET['search'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$whereSql = '';
$params = [];
if ($search !== '') {
    $whereSql = ' WHERE (c.name LIKE ? OR c.slug LIKE ?)';
    $params = ['%' . $search . '%', '%' . $search . '%'];
}

$total = (int) db_val("SELECT COUNT(*) FROM categories c{$whereSql}", $params, 0);
$pager = paginate_meta($total, 15, $page);

$categories = db_all(
    "SELECT c.*, p.name AS parent_name,
            (SELECT COUNT(*) FROM products pr WHERE pr.category_id = c.id) AS products_count
     FROM categories c
     LEFT JOIN categories p ON p.id = c.parent_id
     {$whereSql}
     ORDER BY c.sort_order ASC, c.name ASC
     LIMIT {$pager['per_page']} OFFSET {$pager['offset']}",
    $params
);

$adminPageTitle = 'All Categories';
$adminMenu = 'categories';
$adminSubmenu = 'all';

$adminExtraStyles = <<<'CSS'
<style>
    .categories-panel { background: #FFFCF8; border: 1px solid #EBDCCB; border-radius: 22px; box-shadow: 0 8px 26px rgba(73, 36, 15, 0.05); padding: 20px 22px 22px; position: relative; z-index: 2; }
    .categories-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .jisa-search-input { border: 1px solid #DFD3C7; border-radius: 999px; height: 40px; padding: 7px 16px; font-size: 13.5px; min-width: 240px; background: #FFFFFF; }
    .categories-table-wrap { border: 1px solid #EFE0D0; border-radius: 18px; overflow: hidden; background: #FFFDFA; }
    .jisa-categories-table { margin-bottom: 0; font-size: 13.5px; color: #211A16; }
    .jisa-categories-table thead th { background: #FCEAD6; color: #211A16; font-weight: 700; font-size: 13px; border-bottom: 1px solid #EBDCCB; padding: 13px 16px; white-space: nowrap; }
    .jisa-categories-table tbody td { padding: 12px 16px; border-color: #F4E8DC; vertical-align: middle; }
    .jisa-categories-table tbody tr:hover td { background: #FFF6EC; }
    .category-thumb { width: 58px; height: 42px; object-fit: cover; border-radius: 8px; border: 1px solid #EBDCCB; background: #FFF8F1; }
    .slug-pill { background: #FFF3E5; color: #9A4D00; border: 1px solid #F2D6B8; border-radius: 999px; padding: 4px 10px; font-size: 12px; }
</style>
CSS;

require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="categories-panel">
    <div class="categories-toolbar">
        <form method="get" class="d-flex flex-wrap gap-2 align-items-center categories-search-form">
            <input type="text" name="search" class="form-control jisa-search-input" placeholder="Search category name or slug..." value="<?= e($search) ?>">
            <button class="btn btn-dark px-3" style="height:40px;" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i> Search</button>
            <?php if ($search !== ''): ?>
                <a href="<?= e(route_url('/admin/categories')) ?>" class="btn btn-outline-secondary px-3" style="height:40px;display:inline-flex;align-items:center;">Reset</a>
            <?php endif; ?>
        </form>
        <a href="<?= e(route_url('/admin/categories/create')) ?>" class="btn btn-jisa px-3 py-2"><i class="fa-solid fa-plus me-1"></i> Add New Category</a>
    </div>

    <div class="categories-table-wrap">
        <div class="table-responsive">
            <table class="table jisa-categories-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Category Name</th>
                        <th>URL Slug</th>
                        <th>Parent Category</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">No categories found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><img src="<?= e(asset_url(($category['image_path'] ?: null) ?? 'assets/images/logo/logo.png')) ?>" alt="<?= e($category['name']) ?>" class="category-thumb"></td>
                                <td>
                                    <div class="fw-bold"><?= e($category['name']) ?></div>
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        <?php if (!empty($category['show_on_home'])): ?><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Home</span><?php endif; ?>
                                        <?php if (!empty($category['is_featured'])): ?><span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Featured</span><?php endif; ?>
                                        <span class="small text-muted"><?= (int) $category['products_count'] ?> product<?= (int) $category['products_count'] === 1 ? '' : 's' ?></span>
                                    </div>
                                </td>
                                <td><code class="slug-pill">/<?= e($category['slug']) ?></code></td>
                                <td><?= !empty($category['parent_name']) ? '<span class="fw-medium">' . e($category['parent_name']) . '</span>' : '<span class="text-muted">Main Category</span>' ?></td>
                                <td><?= (int) $category['sort_order'] ?></td>
                                <td><span class="badge <?= !empty($category['is_active']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($category['is_active']) ? 'Active' : 'Inactive' ?></span></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(route_url('/admin/categories/' . $category['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <form action="<?= e(route_url('/admin/categories/' . $category['id'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this category and its products?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php $pgHtml = pagination_html($pager, array_filter(['search' => $search]), '/admin/categories'); ?>
    <?php if ($pgHtml): ?><div class="mt-3"><?= $pgHtml ?></div><?php endif; ?>
</div>
<?php require JISA_ROOT . '/admin/includes/layout_bottom.php'; ?>
