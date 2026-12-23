<?php
/**
 * Admin Add / Edit Product Page (/admin/products/create & /admin/products/{id}/edit)
 */

declare(strict_types=1);

$action = $action ?? 'create';
$productId = (int) ($productId ?? 0);
$isEdit = ($action === 'edit' && $productId > 0);
$product = null;
$images = [];

if ($isEdit) {
    $product = db_one('SELECT * FROM products WHERE id = ? LIMIT 1', [$productId]);
    if (!$product) {
        flash_set('error', 'Product not found.');
        redirect('/admin/products');
    }
    $images = db_all('SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC, id ASC', [$productId]);
} else {
    $product = ['id' => 0, 'category_id' => '', 'name' => '', 'slug' => '', 'description' => '', 'sort_order' => 0, 'is_featured' => 0, 'is_active' => 1, 'meta_title' => '', 'meta_description' => '', 'specifications' => null];
}

$categories = db_all('SELECT id, name FROM categories ORDER BY sort_order ASC, id ASC');

$specs = !empty($product['specifications']) ? (json_decode((string) $product['specifications'], true) ?: []) : [];
if (empty($specs)) {
    $specs = [['icon' => 'fa-solid fa-layer-group', 'label' => '', 'values' => ['']]];
}

$adminPageTitle = $isEdit ? 'Edit Product: ' . $product['name'] : 'Add New Product';
$adminMenu = 'products';
$adminSubmenu = $isEdit ? 'all' : 'create';

$adminExtraStyles = <<<'CSS'
<style>
    .product-form-card { background: #FFFCF8; border: 1px solid #EBDCCB; border-radius: 16px; box-shadow: 0 8px 26px rgba(73, 36, 15, 0.05); padding: 26px 28px 28px; position: relative; z-index: 2; }
    .jisa-field-label { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: #211A16; margin-bottom: 8px; }
    .jisa-label-icon { color: #F07800; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .jisa-input, .jisa-select, .jisa-textarea { border: 1px solid #DFD3C7; border-radius: 9px; background: #FFFFFF; color: #211A16; font-size: 14px; transition: border-color 0.18s ease, box-shadow 0.18s ease; }
    .jisa-input, .jisa-select { height: 42px; padding: 8px 14px; }
    .jisa-textarea { padding: 10px 14px; }
    .jisa-input:focus, .jisa-select:focus, .jisa-textarea:focus { border-color: #F07800; box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.14); outline: none; }
    .settings-check-strip-wrap { display: flex; align-items: flex-end; height: 100%; }
    .settings-check-strip { width: 100%; min-height: 42px; background: #FFF5EA; border: 1px solid #F3E2D0; border-radius: 10px; padding: 8px 18px; display: flex; flex-wrap: wrap; align-items: center; gap: 14px 28px; }
    @media (min-width: 768px) { .settings-check-strip-wrap { border-left: 1px solid #EDE0D4; padding-left: 20px; } }
    .jisa-check-item { display: inline-flex; align-items: center; gap: 8px; margin: 0; cursor: pointer; font-size: 13.5px; font-weight: 500; color: #211A16; }
    .jisa-check-input { width: 17px; height: 17px; margin: 0; border-radius: 5px; border: 1.5px solid #D3C3B5; background-color: #FFFFFF; cursor: pointer; flex-shrink: 0; }
    .jisa-check-input:checked { background-color: #F07800; border-color: #F07800; }
    .upload-dropzone { border: 1.5px dashed #EF9E52; border-radius: 12px; background: #FFFBF6; padding: 26px 18px; text-align: center; cursor: pointer; transition: background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease; }
    .upload-dropzone:hover, .upload-dropzone.is-dragover { background: #FFF3E5; border-color: #F07800; box-shadow: 0 0 0 4px rgba(240, 120, 0, 0.08); }
    .upload-cloud-icon { color: #F07800; margin-bottom: 8px; }
    .choose-files-link { color: #F07800; font-weight: 700; text-decoration: underline; text-underline-offset: 3px; }
    .upload-preview-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(135px, 1fr)); gap: 12px; margin-top: 14px; }
    .upload-preview-card { background: #FFFFFF; border: 1px solid #EBDCCB; border-radius: 10px; padding: 8px; position: relative; text-align: center; }
    .upload-preview-card img { width: 100%; height: 86px; object-fit: cover; border-radius: 7px; margin-bottom: 6px; }
    .upload-preview-name { font-size: 11.5px; color: #4A3D36; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .upload-preview-size { font-size: 10.5px; color: #8A7A70; }
    .upload-preview-remove { position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; border-radius: 50%; border: none; background: rgba(33, 26, 22, 0.78); color: #fff; font-size: 12px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
    .upload-preview-remove:hover { background: #dc3545; }
    .btn-add-spec { background: #FFFCF8; border: 1px solid #E6A363; color: #C46000; border-radius: 8px; padding: 5px 14px; font-size: 13px; font-weight: 600; }
    .btn-spec-remove { height: 42px; width: 100%; background: #FFFFFF; border: 1px solid #E49A9A; color: #C93030; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
    .btn-save-product { background: linear-gradient(90deg, #F07800 0%, #E87500 100%); color: #FFFFFF; border: none; border-radius: 9px; padding: 10px 22px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 5px 14px rgba(240, 120, 0, 0.28); }
    .btn-cancel-product { background: #FFFFFF; color: #211A16; border: 1px solid #CFC6BE; border-radius: 9px; padding: 10px 20px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 7px; text-decoration: none; }
</style>
CSS;

require JISA_ROOT . '/admin/includes/layout_top.php';
$selCatId = old('category_id', $product['category_id']);
?>
<div class="product-form-card">
    <form action="<?= e(route_url($isEdit ? '/admin/products/' . $product['id'] : '/admin/products')) ?>" method="post" enctype="multipart/form-data" id="productForm">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>

        <div class="row g-3 mb-3">
            <div class="col-lg-4 col-md-6">
                <label class="jisa-field-label" for="categorySelect">
                    <span class="jisa-label-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 3 2 8 12 13 22 8 12 3"/><polyline points="2 12.5 12 17.5 22 12.5"/><polyline points="2 17 12 22 22 17"/></svg></span>
                    <span>Category *</span>
                </label>
                <select name="category_id" id="categorySelect" class="form-select jisa-select" required>
                    <option value="" disabled <?= $selCatId ? '' : 'selected' ?>>Select Category</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (string) $selCatId === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-4 col-md-6">
                <label class="jisa-field-label" for="productNameInput">
                    <span class="jisa-label-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></span>
                    <span>Product Name *</span>
                </label>
                <input type="text" name="name" id="productNameInput" class="form-control jisa-input" placeholder="Enter product name" value="<?= e(old('name', $product['name'])) ?>" required>
            </div>

            <div class="col-lg-4 col-md-12">
                <label class="jisa-field-label" for="productSlugInput">
                    <span class="jisa-label-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></span>
                    <span>URL Slug (optional)</span>
                </label>
                <input type="text" name="slug" id="productSlugInput" class="form-control jisa-input" placeholder="Enter URL slug (e.g. isi-full-laminate)" value="<?= e(old('slug', $product['slug'])) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="jisa-field-label" for="productDescription">
                <span class="jisa-label-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg></span>
                <span>Description</span>
            </label>
            <textarea name="description" id="productDescription" class="form-control jisa-textarea" rows="4" placeholder="Enter product description..."><?= e(old('description', $product['description'])) ?></textarea>
        </div>

        <div class="row g-3 mb-4 align-items-end">
            <div class="col-lg-3 col-md-4">
                <label class="jisa-field-label" for="sortOrderInput">
                    <span class="jisa-label-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg></span>
                    <span>Sort Order</span>
                </label>
                <input type="number" name="sort_order" id="sortOrderInput" class="form-control jisa-input" min="0" value="<?= e(old('sort_order', (string) ($product['sort_order'] ?? 0))) ?>">
            </div>

            <div class="col-lg-9 col-md-8">
                <div class="settings-check-strip-wrap">
                    <div class="settings-check-strip">
                        <label class="jisa-check-item" for="is_featured">
                            <input class="form-check-input jisa-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?= !empty($product['is_featured']) ? 'checked' : '' ?>>
                            <span>Show in Home "Our Products"</span>
                        </label>
                        <label class="jisa-check-item" for="is_active">
                            <input class="form-check-input jisa-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= !empty($product['is_active']) ? 'checked' : '' ?>>
                            <span>Active</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="jisa-field-label" for="productImagesInput">
                <span class="jisa-label-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 16l-5-5-4 4-2-2-7 7"/></svg></span>
                <span>Upload Multiple Product Images</span>
            </label>

            <div class="upload-dropzone" id="uploadDropzone" role="button" tabindex="0" aria-label="Upload Multiple Product Images">
                <div class="upload-cloud-icon"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/><path d="M12 12v9"/><path d="m8 16 4-4 4 4"/></svg></div>
                <div class="fs-6"><span class="choose-files-link">Choose Files</span> <span class="fw-medium">or Drag &amp; Drop</span></div>
                <div id="uploadFileStatus" class="small text-muted mt-1">No file chosen</div>
                <div class="small text-muted mt-1" style="font-size: 11.5px;">Supports JPG, JPEG, PNG, WEBP (max 5 MB per image)</div>
                <input type="file" name="images[]" id="productImagesInput" class="d-none" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            </div>

            <div id="uploadValidationError" class="alert alert-warning py-2 px-3 small mt-2 d-none"></div>
            <div id="selectedImagePreviews" class="upload-preview-grid d-none"></div>
        </div>

        <?php if ($isEdit && !empty($images)): ?>
            <div class="mb-4">
                <div class="jisa-field-label"><span>Existing Gallery Images (select Primary)</span></div>
                <div class="row g-3">
                    <?php foreach ($images as $img): ?>
                        <div class="col-md-2 col-4">
                            <div class="border rounded-3 p-2 text-center bg-white">
                                <img src="<?= e(asset_url($img['image_path'])) ?>" class="img-fluid rounded mb-2" style="height:90px;object-fit:cover;">
                                <div class="form-check small mb-1 d-flex justify-content-center gap-1">
                                    <input class="form-check-input" type="radio" name="primary_image_id" id="primary_<?= (int) $img['id'] ?>" value="<?= (int) $img['id'] ?>" <?= !empty($img['is_primary']) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="primary_<?= (int) $img['id'] ?>">Primary</label>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2" onclick="if(confirm('Delete image?')){ document.getElementById('del-img-<?= (int) $img['id'] ?>').submit(); }">Remove</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="jisa-field-label mb-0">
                    <span class="jisa-label-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg></span>
                    <span>Product Specifications</span>
                </label>
                <button type="button" class="btn-add-spec" onclick="addSpecRow()">+ Add Spec</button>
            </div>
            <div id="specsContainer">
                <?php foreach ($specs as $spec): ?>
                    <?php
                    $vals = is_array($spec['values'] ?? null) ? $spec['values'] : [''];
                    $specText = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", implode("\n", $vals)));
                    ?>
                    <div class="row g-2 mb-2 align-items-start spec-row">
                        <div class="col-lg-3 col-md-4"><input type="text" name="spec_icon[]" class="form-control jisa-input" placeholder="fa-solid fa-layer-group" value="<?= e($spec['icon'] ?? 'fa-solid fa-layer-group') ?>"></div>
                        <div class="col-lg-3 col-md-4"><input type="text" name="spec_label[]" class="form-control jisa-input" placeholder="Label (e.g. Sofa Size)" value="<?= e($spec['label'] ?? '') ?>"></div>
                        <div class="col-lg-5 col-md-10"><textarea name="spec_value[]" class="form-control jisa-textarea spec-value-textarea" rows="1" placeholder="Specification value"><?= e($specText) ?></textarea></div>
                        <div class="col-lg-1 col-md-2"><button type="button" class="btn-spec-remove" onclick="removeSpecRow(this)" title="Remove Specification"><i class="fa-solid fa-xmark"></i></button></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="jisa-field-label" for="metaTitleInput"><span>SEO Meta Title (optional)</span></label>
                <input type="text" name="meta_title" id="metaTitleInput" class="form-control jisa-input" placeholder="Leave blank to use default product title" value="<?= e(old('meta_title', $product['meta_title'])) ?>">
            </div>
            <div class="col-md-6">
                <label class="jisa-field-label" for="metaDescInput"><span>SEO Meta Description (optional)</span></label>
                <input type="text" name="meta_description" id="metaDescInput" class="form-control jisa-input" placeholder="Short search description..." value="<?= e(old('meta_description', $product['meta_description'])) ?>">
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2 product-actions-row">
            <button type="submit" class="btn-save-product"><i class="fa-regular fa-floppy-disk"></i><span><?= $isEdit ? 'Update Product' : 'Save Product' ?></span></button>
            <a href="<?= e(route_url('/admin/products')) ?>" class="btn-cancel-product"><i class="fa-solid fa-xmark"></i><span>Cancel</span></a>
        </div>
    </form>

    <?php if ($isEdit): ?>
        <?php foreach ($images as $img): ?>
            <form id="del-img-<?= (int) $img['id'] ?>" action="<?= e(route_url('/admin/products/' . $product['id'] . '/images/' . $img['id'])) ?>" method="post" class="d-none">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
            </form>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php
clear_old_input();
$adminExtraScripts = ($adminExtraScripts ?? '') . <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('productNameInput');
    const slugInput = document.getElementById('productSlugInput');
    let slugManuallyEdited = Boolean(slugInput && slugInput.value.trim() !== '');
    function toSlug(t) { return t.toString().toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-'); }
    if (nameInput && slugInput) {
        nameInput.addEventListener('input', () => { if (!slugManuallyEdited) slugInput.value = toSlug(nameInput.value); });
        slugInput.addEventListener('input', () => { slugManuallyEdited = slugInput.value.trim() !== ''; });
    }

    const dropzone = document.getElementById('uploadDropzone'), fileInput = document.getElementById('productImagesInput'),
          fileStatus = document.getElementById('uploadFileStatus'), previewGrid = document.getElementById('selectedImagePreviews'),
          errorBox = document.getElementById('uploadValidationError');
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'], allowedExts = /\.(jpe?g|png|webp)$/i, maxFileBytes = 5 * 1024 * 1024;
    let selectedFiles = [];
    function formatBytes(b) { return b < 1024 ? b + ' B' : (b < 1048576 ? (b / 1024).toFixed(1) + ' KB' : (b / 1048576).toFixed(2) + ' MB'); }
    function syncInputFiles() {
        const dt = new DataTransfer();
        selectedFiles.forEach((f) => dt.items.add(f));
        fileInput.files = dt.files;
        if (!selectedFiles.length) { fileStatus.textContent = 'No file chosen'; previewGrid.classList.add('d-none'); previewGrid.innerHTML = ''; return; }
        fileStatus.textContent = selectedFiles.length === 1 ? selectedFiles[0].name : selectedFiles.length + ' files selected';
        previewGrid.classList.remove('d-none'); previewGrid.innerHTML = '';
        selectedFiles.forEach((file, index) => {
            const card = document.createElement('div'); card.className = 'upload-preview-card';
            const removeBtn = document.createElement('button'); removeBtn.type = 'button'; removeBtn.className = 'upload-preview-remove'; removeBtn.innerHTML = '&times;';
            removeBtn.addEventListener('click', (e) => { e.stopPropagation(); selectedFiles.splice(index, 1); syncInputFiles(); });
            const img = document.createElement('img'); img.alt = file.name;
            const r = new FileReader(); r.onload = (ev) => { img.src = ev.target.result; }; r.readAsDataURL(file);
            const nm = document.createElement('div'); nm.className = 'upload-preview-name'; nm.textContent = file.name;
            const sz = document.createElement('div'); sz.className = 'upload-preview-size'; sz.textContent = formatBytes(file.size);
            card.append(removeBtn, img, nm, sz); previewGrid.appendChild(card);
        });
    }
    function handleIncomingFiles(fileList) {
        const errors = [];
        Array.from(fileList).forEach((file) => {
            if (!allowedTypes.includes(file.type) && !allowedExts.test(file.name)) { errors.push(file.name + ': unsupported format.'); return; }
            if (file.size > maxFileBytes) { errors.push(file.name + ': exceeds 5 MB limit.'); return; }
            if (!selectedFiles.some((f) => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified)) selectedFiles.push(file);
        });
        errorBox.textContent = errors.join(' '); errorBox.classList.toggle('d-none', !errors.length);
        syncInputFiles();
    }
    if (dropzone && fileInput) {
        dropzone.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', () => handleIncomingFiles(fileInput.files));
        ['dragenter', 'dragover'].forEach((ev) => dropzone.addEventListener(ev, (e) => { e.preventDefault(); dropzone.classList.add('is-dragover'); }));
        ['dragleave', 'drop'].forEach((ev) => dropzone.addEventListener(ev, (e) => { e.preventDefault(); dropzone.classList.remove('is-dragover'); }));
        dropzone.addEventListener('drop', (e) => { if (e.dataTransfer?.files) handleIncomingFiles(e.dataTransfer.files); });
    }
});
function addSpecRow() {
    document.getElementById('specsContainer').insertAdjacentHTML('beforeend',
        `<div class="row g-2 mb-2 align-items-start spec-row">
            <div class="col-lg-3 col-md-4"><input type="text" name="spec_icon[]" class="form-control jisa-input" value="fa-solid fa-layer-group"></div>
            <div class="col-lg-3 col-md-4"><input type="text" name="spec_label[]" class="form-control jisa-input" placeholder="Label (e.g. Sofa Size)"></div>
            <div class="col-lg-5 col-md-10"><textarea name="spec_value[]" class="form-control jisa-textarea spec-value-textarea" rows="1" placeholder="Specification value"></textarea></div>
            <div class="col-lg-1 col-md-2"><button type="button" class="btn-spec-remove" onclick="removeSpecRow(this)" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
        </div>`
    );
}
function removeSpecRow(btn) { const r = btn.closest('.spec-row'); if (r) r.remove(); }
</script>
HTML;
require JISA_ROOT . '/admin/includes/layout_bottom.php';
