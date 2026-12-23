<?php
/**
 * Admin Add / Edit Catalogue (/admin/catalogues/create | /{id}/edit)
 */

declare(strict_types=1);

$action = $action ?? 'create';
$catalogueId = (int) ($catalogueId ?? 0);
$isEdit = ($action === 'edit' && $catalogueId > 0);
$catalogue = $isEdit ? db_one('SELECT * FROM catalogues WHERE id = ? LIMIT 1', [$catalogueId]) : null;
if ($isEdit && !$catalogue) {
    flash_set('error', 'Catalogue not found.');
    redirect('/admin/catalogues');
}
if (!$catalogue) {
    $catalogue = ['id' => 0, 'title' => '', 'sort_order' => 0, 'cover_image_path' => '', 'pdf_path' => '', 'is_active' => 1];
}

$adminPageTitle = $isEdit ? 'Edit Catalogue' : 'Add Catalogue';
$adminMenu = 'catalogues';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="card">
    <div class="card-body p-4">
        <form action="<?= e(route_url($isEdit ? '/admin/catalogues/' . $catalogue['id'] : '/admin/catalogues')) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php if ($isEdit): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Title *</label>
                    <input type="text" name="title" class="form-control" value="<?= e(old('title', $catalogue['title'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= e(old('sort_order', (string) ($catalogue['sort_order'] ?? 0))) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cover Image <?= $isEdit ? '' : '*' ?></label>
                    <input type="file" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" <?= $isEdit ? '' : 'required' ?>>
                    <?php if ($isEdit && !empty($catalogue['cover_image_path'])): ?>
                        <div class="mt-2">
                            <img src="<?= e(asset_url($catalogue['cover_image_path'])) ?>" alt="Cover" style="max-height:90px;border-radius:10px;border:1px solid #EBDCCB;">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">PDF File <?= $isEdit ? '' : '*' ?></label>
                    <input type="file" name="pdf_file" class="form-control" accept="application/pdf,.pdf" <?= $isEdit ? '' : 'required' ?>>
                    <?php if ($isEdit && !empty($catalogue['pdf_path'])): ?>
                        <div class="small text-muted mt-1">Current PDF: <a href="<?= e(asset_url($catalogue['pdf_path'])) ?>" target="_blank"><code><?= e($catalogue['pdf_path']) ?></code></a></div>
                    <?php endif; ?>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= !empty($catalogue['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-jisa px-4" type="submit">Save Catalogue</button>
                    <a href="<?= e(route_url('/admin/catalogues')) ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php
clear_old_input();
require JISA_ROOT . '/admin/includes/layout_bottom.php';
