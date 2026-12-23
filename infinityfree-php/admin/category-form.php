<?php
/**
 * Admin Add / Edit Category
 */

declare(strict_types=1);

$action = $action ?? 'create';
$categoryId = (int) ($categoryId ?? 0);
$isEdit = ($action === 'edit' && $categoryId > 0);
$category = $isEdit ? db_one('SELECT * FROM categories WHERE id = ? LIMIT 1', [$categoryId]) : null;
if ($isEdit && !$category) {
    flash_set('error', 'Category not found.');
    redirect('/admin/categories');
}
if (!$category) {
    $category = ['id' => 0, 'parent_id' => '', 'name' => '', 'slug' => '', 'description' => '', 'image_path' => '', 'hero_image_path' => '', 'sort_order' => 0, 'show_on_home' => 0, 'is_featured' => 0, 'is_active' => 1];
}

$parentCategories = $isEdit
    ? db_all('SELECT id, name FROM categories WHERE id != ? ORDER BY sort_order ASC, name ASC', [$categoryId])
    : db_all('SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY sort_order ASC, name ASC');

$adminPageTitle = $isEdit ? 'Edit Category: ' . $category['name'] : 'Add New Category';
$adminMenu = 'categories';
$adminSubmenu = $isEdit ? 'all' : 'create';

$adminExtraStyles = <<<'CSS'
<style>
    .category-form-card { background: #FFFCF8; border: 1px solid #EBDCCB; border-radius: 16px; box-shadow: 0 8px 26px rgba(73, 36, 15, 0.05); padding: 26px 28px 28px; position: relative; z-index: 2; }
    .jisa-field-label { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: #211A16; margin-bottom: 8px; }
    .jisa-label-icon { color: #F07800; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .jisa-input, .jisa-select, .jisa-textarea { border: 1px solid #DFD3C7; border-radius: 9px; background: #FFFFFF; color: #211A16; font-size: 14px; }
    .jisa-input, .jisa-select { height: 42px; padding: 8px 14px; }
    .jisa-textarea { padding: 10px 14px; }
    .settings-check-strip-wrap { display: flex; align-items: flex-end; height: 100%; }
    .settings-check-strip { width: 100%; min-height: 42px; background: #FFF5EA; border: 1px solid #F3E2D0; border-radius: 10px; padding: 8px 18px; display: flex; flex-wrap: wrap; align-items: center; gap: 14px 28px; }
    @media (min-width: 768px) { .settings-check-strip-wrap { border-left: 1px solid #EDE0D4; padding-left: 20px; } }
    .jisa-check-item { display: inline-flex; align-items: center; gap: 8px; margin: 0; cursor: pointer; font-size: 13.5px; font-weight: 500; color: #211A16; }
    .jisa-check-input { width: 17px; height: 17px; margin: 0; border-radius: 5px; border: 1.5px solid #D3C3B5; background-color: #FFFFFF; cursor: pointer; flex-shrink: 0; }
    .jisa-check-input:checked { background-color: #F07800; border-color: #F07800; }
    .upload-dropzone { border: 1.5px dashed #EF9E52; border-radius: 12px; background: #FFFBF6; padding: 26px 18px; text-align: center; cursor: pointer; }
    .upload-dropzone:hover, .upload-dropzone.is-dragover { background: #FFF3E5; border-color: #F07800; }
    .upload-cloud-icon { color: #F07800; margin-bottom: 8px; }
    .choose-files-link { color: #F07800; font-weight: 700; text-decoration: underline; }
    .category-preview-box { margin-top: 14px; display: inline-flex; align-items: center; gap: 14px; background: #FFFFFF; border: 1px solid #EBDCCB; border-radius: 12px; padding: 10px 14px; }
    .category-preview-box img { width: 110px; height: 78px; object-fit: cover; border-radius: 8px; border: 1px solid #EFE0D0; }
    .btn-save-category { background: linear-gradient(90deg, #F07800 0%, #E87500 100%); color: #FFFFFF; border: none; border-radius: 9px; padding: 10px 22px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 5px 14px rgba(240, 120, 0, 0.28); }
    .btn-cancel-category { background: #FFFFFF; color: #211A16; border: 1px solid #CFC6BE; border-radius: 9px; padding: 10px 20px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 7px; text-decoration: none; }
</style>
CSS;

require JISA_ROOT . '/admin/includes/layout_top.php';
$selParent = old('parent_id', (string) ($category['parent_id'] ?? ''));
?>
<div class="category-form-card">
    <form action="<?= e(route_url($isEdit ? '/admin/categories/' . $category['id'] : '/admin/categories')) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>

        <div class="row g-3 mb-3">
            <div class="col-lg-4 col-md-6">
                <label class="jisa-field-label" for="categoryNameInput"><span>Category Name *</span></label>
                <input type="text" name="name" id="categoryNameInput" class="form-control jisa-input" placeholder="Enter category name" value="<?= e(old('name', $category['name'])) ?>" required>
            </div>
            <div class="col-lg-4 col-md-6">
                <label class="jisa-field-label" for="categorySlugInput"><span>URL Slug (optional)</span></label>
                <input type="text" name="slug" id="categorySlugInput" class="form-control jisa-input" placeholder="Enter URL slug" value="<?= e(old('slug', $category['slug'])) ?>">
            </div>
            <div class="col-lg-4 col-md-12">
                <label class="jisa-field-label" for="parentCategorySelect"><span>Parent Category</span></label>
                <select name="parent_id" id="parentCategorySelect" class="form-select jisa-select">
                    <option value="">Main Category</option>
                    <?php foreach ($parentCategories as $parent): ?>
                        <option value="<?= (int) $parent['id'] ?>" <?= (string) $selParent === (string) $parent['id'] ? 'selected' : '' ?>><?= e($parent['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="jisa-field-label" for="categoryDescription"><span>Description</span></label>
            <textarea name="description" id="categoryDescription" class="form-control jisa-textarea" rows="4" placeholder="Enter category description..."><?= e(old('description', $category['description'])) ?></textarea>
        </div>

        <div class="mb-4">
            <label class="jisa-field-label" for="categoryImageInput"><span>Upload Category Image</span></label>
            <div class="upload-dropzone" id="categoryDropzone" role="button" tabindex="0">
                <div class="upload-cloud-icon"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/><path d="M12 12v9"/><path d="m8 16 4-4 4 4"/></svg></div>
                <div class="fs-6"><span class="choose-files-link">Choose Image</span> <span class="fw-medium">or Drag &amp; Drop</span></div>
                <div id="categoryFileStatus" class="small text-muted mt-1">No file chosen</div>
                <div class="small text-muted mt-1" style="font-size:11.5px;">Supports JPG, JPEG, PNG, WEBP (max 5 MB)</div>
                <input type="file" name="image" id="categoryImageInput" class="d-none" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <input type="hidden" name="remove_image" id="removeCategoryImageFlag" value="0">
            </div>
            <div id="categoryUploadError" class="alert alert-warning py-2 px-3 small mt-2 d-none"></div>
            <div id="categoryImagePreviewWrap" class="<?= ($isEdit && !empty($category['image_path'])) ? '' : 'd-none' ?>">
                <div class="category-preview-box">
                    <img id="categoryPreviewImg" src="<?= ($isEdit && !empty($category['image_path'])) ? e(asset_url($category['image_path'])) : '' ?>" alt="Preview">
                    <div class="min-w-0">
                        <div class="fw-semibold small text-dark text-truncate" id="categoryPreviewName" style="max-width:240px;"><?= ($isEdit && !empty($category['image_path'])) ? e(basename($category['image_path'])) : '' ?></div>
                        <div class="small text-muted mb-2" id="categoryPreviewSub"><?= ($isEdit && !empty($category['image_path'])) ? 'Current category image' : '' ?></div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="replaceCategoryImageBtn">Replace</button>
                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" id="removeCategoryImageBtn">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="jisa-field-label" for="categoryHeroInput"><span>Collection Page Hero Banner (optional)</span></label>
            <input type="file" name="hero_image" id="categoryHeroInput" class="form-control jisa-input" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <?php if ($isEdit && !empty($category['hero_image_path'])): ?>
                <div class="mt-2 d-flex align-items-center gap-3">
                    <img src="<?= e(asset_url($category['hero_image_path'])) ?>" alt="" style="height:46px;width:90px;object-fit:cover;border-radius:6px;border:1px solid #EBDCCB;">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_hero_image" id="remove_hero_image" value="1">
                        <label class="form-check-label small text-danger" for="remove_hero_image">Remove custom hero banner</label>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="row g-3 mb-4 align-items-end">
            <div class="col-lg-3 col-md-4">
                <label class="jisa-field-label" for="sortOrderInput"><span>Sort Order</span></label>
                <input type="number" name="sort_order" id="sortOrderInput" class="form-control jisa-input" min="0" value="<?= e(old('sort_order', (string) ($category['sort_order'] ?? 0))) ?>">
            </div>
            <div class="col-lg-9 col-md-8">
                <div class="settings-check-strip-wrap">
                    <div class="settings-check-strip">
                        <label class="jisa-check-item" for="show_on_home">
                            <input class="form-check-input jisa-check-input" type="checkbox" name="show_on_home" id="show_on_home" value="1" <?= !empty($category['show_on_home']) ? 'checked' : '' ?>>
                            <span>Show in Home</span>
                        </label>
                        <label class="jisa-check-item" for="is_featured">
                            <input class="form-check-input jisa-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?= !empty($category['is_featured']) ? 'checked' : '' ?>>
                            <span>Featured Category</span>
                        </label>
                        <label class="jisa-check-item" for="is_active">
                            <input class="form-check-input jisa-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= !empty($category['is_active']) ? 'checked' : '' ?>>
                            <span>Active</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn-save-category"><i class="fa-regular fa-floppy-disk"></i><span><?= $isEdit ? 'Update Category' : 'Save Category' ?></span></button>
            <a href="<?= e(route_url('/admin/categories')) ?>" class="btn-cancel-category"><i class="fa-solid fa-xmark"></i><span>Cancel</span></a>
        </div>
    </form>
</div>
<?php
clear_old_input();
$adminExtraScripts = ($adminExtraScripts ?? '') . <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('categoryNameInput'), slugInput = document.getElementById('categorySlugInput');
    let slugManual = Boolean(slugInput && slugInput.value.trim() !== '');
    function toSlug(t) { return t.toString().toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-'); }
    if (nameInput && slugInput) {
        nameInput.addEventListener('input', () => { if (!slugManual) slugInput.value = toSlug(nameInput.value); });
        slugInput.addEventListener('input', () => { slugManual = slugInput.value.trim() !== ''; });
    }

    const dropzone = document.getElementById('categoryDropzone'), fileInput = document.getElementById('categoryImageInput'),
          fileStatus = document.getElementById('categoryFileStatus'), errorBox = document.getElementById('categoryUploadError'),
          previewWrap = document.getElementById('categoryImagePreviewWrap'), previewImg = document.getElementById('categoryPreviewImg'),
          previewName = document.getElementById('categoryPreviewName'), previewSub = document.getElementById('categoryPreviewSub'),
          removeFlag = document.getElementById('removeCategoryImageFlag'), replaceBtn = document.getElementById('replaceCategoryImageBtn'),
          removeBtn = document.getElementById('removeCategoryImageBtn');

    function applyFile(file) {
        if (!file) return;
        if (!/\.(jpe?g|png|webp)$/i.test(file.name)) { errorBox.textContent = 'Unsupported format (JPG, PNG, WEBP only).'; errorBox.classList.remove('d-none'); return; }
        if (file.size > 5 * 1024 * 1024) { errorBox.textContent = 'File exceeds 5 MB limit.'; errorBox.classList.remove('d-none'); return; }
        errorBox.classList.add('d-none');
        removeFlag.value = '0';
        fileStatus.textContent = file.name;
        const r = new FileReader();
        r.onload = (ev) => {
            previewImg.src = ev.target.result;
            previewName.textContent = file.name;
            previewSub.textContent = (file.size / 1024).toFixed(1) + ' KB';
            previewWrap.classList.remove('d-none');
        };
        r.readAsDataURL(file);
    }
    if (dropzone && fileInput) {
        dropzone.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', () => applyFile(fileInput.files[0]));
        ['dragenter', 'dragover'].forEach((ev) => dropzone.addEventListener(ev, (e) => { e.preventDefault(); dropzone.classList.add('is-dragover'); }));
        ['dragleave', 'drop'].forEach((ev) => dropzone.addEventListener(ev, (e) => { e.preventDefault(); dropzone.classList.remove('is-dragover'); }));
        dropzone.addEventListener('drop', (e) => {
            if (e.dataTransfer?.files?.length) {
                const dt = new DataTransfer(); dt.items.add(e.dataTransfer.files[0]); fileInput.files = dt.files;
                applyFile(e.dataTransfer.files[0]);
            }
        });
    }
    if (replaceBtn) replaceBtn.addEventListener('click', () => fileInput.click());
    if (removeBtn) removeBtn.addEventListener('click', () => {
        fileInput.value = ''; removeFlag.value = '1'; fileStatus.textContent = 'No file chosen'; previewWrap.classList.add('d-none');
    });
});
</script>
HTML;
require JISA_ROOT . '/admin/includes/layout_bottom.php';
