<?php
/**
 * Admin Add / Edit Signature Collection (/admin/signature-collections/create | /{id}/edit)
 */

declare(strict_types=1);

$action = $action ?? 'create';
$sigId = (int) ($sigId ?? 0);
$isEdit = ($action === 'edit' && $sigId > 0);
$collection = $isEdit
    ? db_one("SELECT * FROM cms_page_sections WHERE id = ? AND (section_key = 'signature_collection' OR section_key LIKE 'signature_collection_%') LIMIT 1", [$sigId])
    : null;
if ($isEdit && !$collection) {
    flash_set('error', 'Signature Collection section not found.');
    redirect('/admin/signature-collections');
}
if (!$collection) {
    $homePage = db_one("SELECT id FROM cms_pages WHERE slug = 'home' LIMIT 1");
    $nextOrder = $homePage ? ((int) db_val('SELECT MAX(sort_order) FROM cms_page_sections WHERE cms_page_id = ?', [(int) $homePage['id']], 0) + 1) : 4;
    $collection = [
        'id'          => 0,
        'eyebrow'     => '02 — SIGNATURE COLLECTION',
        'title'       => 'Furniture with personality.',
        'description' => 'Explore Prestige, Crown, Classic and ISI Full Laminate collections.',
        'button_text' => 'EXPLORE SERIES',
        'button_url'  => '/products?series=signature',
        'image_path'  => '',
        'image_alt'   => 'Jisa Decor Signature Bedroom Furniture Collection',
        'sort_order'  => max(4, $nextOrder),
        'is_active'   => 1,
    ];
}

$previewSrc = asset_url($collection['image_path'] ?? '', 'assets/images/banners/signature-collection.jpg');
$adminPageTitle = $isEdit ? 'Edit Signature Collection' : 'Add Signature Collection';
$adminMenu = 'signature-collections';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <form action="<?= e(route_url($isEdit ? '/admin/signature-collections/' . $collection['id'] : '/admin/signature-collections')) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php if ($isEdit): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <label for="sc_eyebrow" class="form-label fw-semibold">Section Number / Eyebrow Text</label>
                    <input type="text" id="sc_eyebrow" name="eyebrow" class="form-control" value="<?= e(old('eyebrow', $collection['eyebrow'] ?? '')) ?>" placeholder="e.g. 02 — SIGNATURE COLLECTION">
                </div>
                <div class="col-md-5">
                    <label for="sc_title" class="form-label fw-semibold">Main Heading <span class="text-danger">*</span></label>
                    <input type="text" id="sc_title" name="title" class="form-control" value="<?= e(old('title', $collection['title'] ?? '')) ?>" placeholder="e.g. Furniture with personality." required>
                </div>
                <div class="col-md-2">
                    <label for="sc_sort_order" class="form-label fw-semibold">Display Order</label>
                    <input type="number" id="sc_sort_order" name="sort_order" min="0" class="form-control" value="<?= e(old('sort_order', (string) ($collection['sort_order'] ?? 4))) ?>">
                </div>

                <div class="col-12">
                    <label for="sc_description" class="form-label fw-semibold">Description</label>
                    <textarea id="sc_description" name="description" rows="3" class="form-control" placeholder="e.g. Explore Prestige, Crown, Classic and ISI Full Laminate collections."><?= e(old('description', $collection['description'] ?? '')) ?></textarea>
                </div>

                <div class="col-md-4">
                    <label for="sc_button_text" class="form-label fw-semibold">Button Text</label>
                    <input type="text" id="sc_button_text" name="button_text" class="form-control" value="<?= e(old('button_text', $collection['button_text'] ?? '')) ?>" placeholder="e.g. EXPLORE SERIES">
                </div>
                <div class="col-md-5">
                    <label for="sc_button_url" class="form-label fw-semibold">Button Redirect URL</label>
                    <input type="text" id="sc_button_url" name="button_url" class="form-control" value="<?= e(old('button_url', $collection['button_url'] ?? '')) ?>" placeholder="e.g. /products?series=signature">
                </div>
                <div class="col-md-3 d-flex align-items-end pb-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="sc_is_active" value="1" <?= !empty($collection['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="sc_is_active">Active / Visible on Website</label>
                    </div>
                </div>
            </div>

            <div class="border rounded-3 p-3 bg-white mb-4" style="border-color:#EBDCCB !important;">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-image me-2" style="color:#F07800;"></i>Featured Image &amp; SEO</h6>
                <div class="row g-3 align-items-start">
                    <div class="col-md-6">
                        <label for="sc_image_input" class="form-label fw-semibold">Featured Image Upload</label>
                        <input type="file" id="sc_image_input" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <div class="form-text">Recommended wide 16:5 landscape showroom banner (JPG, PNG, WEBP, max 10MB).</div>

                        <label for="sc_image_alt" class="form-label fw-semibold mt-3">Image Alt Text</label>
                        <input type="text" id="sc_image_alt" name="image_alt" class="form-control" value="<?= e(old('image_alt', $collection['image_alt'] ?? '')) ?>" placeholder="e.g. Jisa Decor Signature Bedroom Furniture Collection">

                        <?php if ($isEdit && !empty($collection['image_path'])): ?>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="remove_image" id="sc_remove_image" value="1">
                                <label class="form-check-label small text-danger" for="sc_remove_image">Remove current uploaded image (revert to default)</label>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold d-block">Live Image Preview</label>
                        <div style="border-radius:16px;overflow:hidden;border:1px solid #EBDCCB;background:#FAF7F2;aspect-ratio:16/5;">
                            <img id="sc_image_preview" src="<?= e($previewSrc) ?>" alt="<?= e(($collection['image_alt'] ?? '') ?: 'Preview') ?>" style="width:100%;height:100%;object-fit:cover;object-position:center center;display:block;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-jisa"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
                <a href="<?= e(route_url('/admin/signature-collections')) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php
clear_old_input();
$adminExtraScripts = ($adminExtraScripts ?? '') . <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('sc_image_input');
    const previewImg = document.getElementById('sc_image_preview');
    if (fileInput && previewImg) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const objectUrl = URL.createObjectURL(file);
            previewImg.src = objectUrl;
            previewImg.onload = function () { URL.revokeObjectURL(objectUrl); };
        });
    }
});
</script>
HTML;
require JISA_ROOT . '/admin/includes/layout_bottom.php';
