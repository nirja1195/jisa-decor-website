<?php
/**
 * Admin Add / Edit Home Banner
 */

declare(strict_types=1);

$action = $action ?? 'create';
$bannerId = (int) ($bannerId ?? 0);
$isEdit = ($action === 'edit' && $bannerId > 0);
$banner = $isEdit ? db_one('SELECT * FROM banners WHERE id = ? LIMIT 1', [$bannerId]) : null;
if ($isEdit && !$banner) {
    flash_set('error', 'Banner not found.');
    redirect('/admin/banners');
}
if (!$banner) {
    $banner = ['id' => 0, 'subtitle' => '', 'title' => '', 'button_text' => 'Explore Now', 'button_url' => '/products', 'sort_order' => 0, 'image_path' => '', 'thumb_path' => '', 'video_path' => '', 'is_active' => 1];
}

$adminPageTitle = $isEdit ? 'Edit Banner' : 'Add Home Banner';
$adminMenu = 'banners';
require JISA_ROOT . '/admin/includes/layout_top.php';
$imgPathVal = old('image_path', $banner['image_path'] ?? '');
?>
<div class="card">
    <div class="card-body p-4">
        <form action="<?= e(route_url($isEdit ? '/admin/banners/' . $banner['id'] : '/admin/banners')) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php if ($isEdit): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" value="<?= e(old('subtitle', $banner['subtitle'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Main Heading *</label>
                    <input type="text" name="title" class="form-control" value="<?= e(old('title', $banner['title'] ?? '')) ?>" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Button Text *</label>
                    <input type="text" name="button_text" class="form-control" value="<?= e(old('button_text', ($banner['button_text'] ?? '') ?: 'Explore Now')) ?>" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Button URL *</label>
                    <input type="text" name="button_url" class="form-control" value="<?= e(old('button_url', ($banner['button_url'] ?? '') ?: '/products')) ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= e(old('sort_order', (string) ($banner['sort_order'] ?? 0))) ?>">
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-semibold mb-0">Banner Image <?= $isEdit ? '' : '*' ?></label>
                        <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'banner_image_path', previewId:'prev_banner_image', type:'image' })">
                            <i class="fa-solid fa-photo-film me-1"></i> Media Library
                        </button>
                    </div>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control mb-2" onchange="previewBannerImg(this, 'prev_banner_image')">
                    <input type="text" id="banner_image_path" name="image_path" class="form-control form-control-sm" value="<?= e($imgPathVal) ?>" placeholder="Or pick from Media Library / paste path">
                    <div class="mt-2">
                        <img id="prev_banner_image" src="<?= $imgPathVal ? e(asset_url($imgPathVal)) : '' ?>" alt="Banner preview" class="img-fluid rounded border <?= $imgPathVal ? '' : 'd-none' ?>" style="max-height:110px;object-fit:cover;">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Thumbnail Image (optional)</label>
                    <input type="file" name="thumb" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control mb-2" onchange="previewBannerImg(this, 'prev_thumb_image')">
                    <div class="mt-2">
                        <img id="prev_thumb_image" src="<?= !empty($banner['thumb_path']) ? e(asset_url($banner['thumb_path'])) : '' ?>" alt="Thumbnail preview" class="img-fluid rounded border <?= !empty($banner['thumb_path']) ? '' : 'd-none' ?>" style="max-height:110px;object-fit:cover;">
                    </div>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Slide Video (optional MP4 / WEBM, overrides image in hero slider)</label>
                    <input type="file" name="video" class="form-control" accept="video/mp4,video/webm,video/ogg">
                    <?php if ($isEdit && !empty($banner['video_path'])): ?>
                        <div class="mt-2 d-flex align-items-center gap-3">
                            <span class="small text-muted">Current video: <code><?= e($banner['video_path']) ?></code></span>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_video" id="remove_video" value="1">
                                <label class="form-check-label small text-danger" for="remove_video">Remove video</label>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= !empty($banner['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-jisa px-4" type="submit">Save Banner</button>
                    <a href="<?= e(route_url('/admin/banners')) ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php
clear_old_input();
require JISA_ROOT . '/admin/includes/media-picker-modal.php';
$adminExtraScripts = ($adminExtraScripts ?? '') . <<<'HTML'
<script>
function previewBannerImg(input, imgId) {
    const img = document.getElementById(imgId);
    if (!img || !input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => { img.src = e.target.result; img.classList.remove('d-none'); };
    reader.readAsDataURL(input.files[0]);
}
</script>
HTML;
require JISA_ROOT . '/admin/includes/layout_bottom.php';
