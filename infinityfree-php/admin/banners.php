<?php
/**
 * Admin Home Banners List / Store / Update / Delete
 */

declare(strict_types=1);

$action = $action ?? 'index';
$bannerId = (int) ($bannerId ?? 0);

if ($action === 'store' || $action === 'update') {
    require_csrf();
    $subtitle = trim((string) ($_POST['subtitle'] ?? ''));
    $title = trim((string) ($_POST['title'] ?? ''));
    $btnText = trim((string) ($_POST['button_text'] ?? 'Explore Now'));
    $btnUrl = trim((string) ($_POST['button_url'] ?? '/products'));
    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
    $isActive = !empty($_POST['is_active']) ? 1 : 0;
    $imagePathInput = trim((string) ($_POST['image_path'] ?? ''));

    if ($title === '' || $btnText === '' || $btnUrl === '') {
        set_old_input($_POST);
        flash_set('error', 'Main Heading, Button Text, and Button URL are required.');
        redirect($action === 'update' ? "/admin/banners/{$bannerId}/edit" : '/admin/banners/create');
    }

    $existing = $action === 'update' ? db_one('SELECT * FROM banners WHERE id = ? LIMIT 1', [$bannerId]) : null;
    if ($action === 'update' && !$existing) {
        flash_set('error', 'Banner not found.');
        redirect('/admin/banners');
    }

    $imagePath = $existing['image_path'] ?? '';
    $thumbPath = $existing['thumb_path'] ?? null;
    $videoPath = $existing['video_path'] ?? null;

    if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $up = save_uploaded_file($_FILES['image'], 'assets/images/banners', ['jpg', 'jpeg', 'png', 'webp'], ['image/jpeg', 'image/png', 'image/webp'], 20971520, 'banner-' . $title);
        if (!$up['ok']) {
            set_old_input($_POST);
            flash_set('error', $up['error'] ?? 'Banner image upload failed.');
            redirect($action === 'update' ? "/admin/banners/{$bannerId}/edit" : '/admin/banners/create');
        }
        $imagePath = $up['path'];
    } elseif ($imagePathInput !== '') {
        $imagePath = $imagePathInput;
    }

    if ($action === 'store' && $imagePath === '') {
        set_old_input($_POST);
        flash_set('error', 'Please upload a Banner Image or select one from the Media Library.');
        redirect('/admin/banners/create');
    }

    if (!empty($_FILES['thumb']) && ($_FILES['thumb']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $up = save_uploaded_file($_FILES['thumb'], 'assets/images/banners', ['jpg', 'jpeg', 'png', 'webp'], ['image/jpeg', 'image/png', 'image/webp'], 10485760, 'thumb-' . $title);
        if ($up['ok']) {
            $thumbPath = $up['path'];
        }
    }

    if (!empty($_POST['remove_video'])) {
        $videoPath = null;
    } elseif (!empty($_FILES['video']) && ($_FILES['video']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $up = save_uploaded_file($_FILES['video'], 'assets/uploads/banners', ['mp4', 'webm', 'ogg'], ['video/mp4', 'video/webm', 'video/ogg'], 52428800, 'banner-video');
        if ($up['ok']) {
            $videoPath = $up['path'];
        }
    }

    $now = db_now();
    if ($action === 'store') {
        db_insert(
            'INSERT INTO banners (subtitle, title, button_text, button_url, image_path, thumb_path, video_path, sort_order, is_active, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)',
            [$subtitle, $title, $btnText, $btnUrl, $imagePath, $thumbPath, $videoPath, $sortOrder, $isActive, $now, $now]
        );
        clear_old_input();
        flash_set('success', 'Banner created successfully.');
        redirect('/admin/banners');
    }

    db_exec(
        'UPDATE banners SET subtitle=?, title=?, button_text=?, button_url=?, image_path=?, thumb_path=?, video_path=?, sort_order=?, is_active=?, updated_at=? WHERE id=?',
        [$subtitle, $title, $btnText, $btnUrl, $imagePath, $thumbPath, $videoPath, $sortOrder, $isActive, $now, $bannerId]
    );
    clear_old_input();
    flash_set('success', 'Banner updated successfully.');
    redirect('/admin/banners');
}

if ($action === 'destroy') {
    require_csrf();
    db_exec('DELETE FROM banners WHERE id = ?', [$bannerId]);
    flash_set('success', 'Banner deleted.');
    redirect('/admin/banners');
}

// INDEX
$banners = db_all('SELECT * FROM banners ORDER BY sort_order ASC, id ASC');
$discoverSec = cms_page_section('home', 'discover_collection');

$adminPageTitle = 'Manage Home Page Banners';
$adminMenu = 'banners';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<?php if ($discoverSec): ?>
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2 border-0 shadow-sm mb-3" style="background:#FFF3E2;border:1px solid #F3DEC8 !important;">
        <div class="small">
            <i class="fa-solid fa-images text-warning me-2"></i>
            Looking to change the 4 <strong>"DISCOVER OUR COLLECTION"</strong> photos (01 / 04 – 04 / 04) on the Home Page?
        </div>
        <a href="<?= e(route_url('/admin/cms/pages/home/sections/' . $discoverSec['id'] . '/edit')) ?>" class="btn btn-sm btn-jisa px-3">
            <i class="fa-solid fa-pen-to-square me-1"></i> Edit 4 Discover Collection Photos
        </a>
    </div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted fw-semibold"><i class="fa-solid fa-panorama text-warning me-2"></i>Hero Slider Banners shown at the top of the public Home Page</span>
        <a href="<?= e(route_url('/admin/banners/create')) ?>" class="btn btn-sm btn-jisa px-4 py-2"><i class="fa-solid fa-plus me-1"></i> Add Banner</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Subtitle</th>
                    <th>Title</th>
                    <th>Button CTA</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($banners)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">No home banners configured yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($banners as $banner): ?>
                        <tr>
                            <td><img src="<?= e(asset_url($banner['image_path'] ?? '')) ?>" alt="<?= e($banner['title']) ?>" style="width:96px;height:52px;object-fit:cover;border-radius:16px;border:1px solid #EBDCCB;"></td>
                            <td class="small text-muted"><?= e($banner['subtitle'] ?? '') ?></td>
                            <td class="fw-semibold"><?= e($banner['title']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($banner['button_text']) ?></span> <code class="small ms-1"><?= e($banner['button_url']) ?></code></td>
                            <td><span class="badge bg-light text-dark border"><?= (int) $banner['sort_order'] ?></span></td>
                            <td><span class="badge bg-<?= !empty($banner['is_active']) ? 'success' : 'secondary' ?>"><?= !empty($banner['is_active']) ? 'Active' : 'Hidden' ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= e(route_url('/admin/banners/' . $banner['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary px-3 me-1"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                <form action="<?= e(route_url('/admin/banners/' . $banner['id'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this banner?')">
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
</div>
<?php require JISA_ROOT . '/admin/includes/layout_bottom.php'; ?>
