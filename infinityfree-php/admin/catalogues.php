<?php
/**
 * Admin Catalogues Management & Downloads Tracking (/admin/catalogues)
 */

declare(strict_types=1);

$action = $action ?? 'index';
$catalogueId = (int) ($catalogueId ?? 0);

if (in_array($action, ['store', 'update'], true)) {
    require_csrf();
    $isEdit = ($action === 'update');
    $existing = $isEdit ? db_one('SELECT * FROM catalogues WHERE id = ? LIMIT 1', [$catalogueId]) : null;
    if ($isEdit && !$existing) {
        flash_set('error', 'Catalogue not found.');
        redirect('/admin/catalogues');
    }

    $title = trim((string) ($_POST['title'] ?? ''));
    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
    $isActive = !empty($_POST['is_active']) ? 1 : 0;

    if ($title === '') {
        set_old_input($_POST);
        flash_set('error', 'Catalogue title is required.');
        redirect($isEdit ? '/admin/catalogues/' . $catalogueId . '/edit' : '/admin/catalogues/create');
    }

    $coverPath = $existing['cover_image_path'] ?? '';
    if (!empty($_FILES['cover_image']['name'])) {
        $up = save_uploaded_file(
            $_FILES['cover_image'],
            'assets/images/catalogues',
            ['jpg', 'jpeg', 'png', 'webp'],
            ['image/jpeg', 'image/png', 'image/webp'],
            5 * 1024 * 1024,
            $title
        );
        if (!$up['ok']) {
            set_old_input($_POST);
            flash_set('error', 'Cover image upload failed: ' . $up['error']);
            redirect($isEdit ? '/admin/catalogues/' . $catalogueId . '/edit' : '/admin/catalogues/create');
        }
        $coverPath = $up['path'];
        media_register_existing($coverPath, $title, 'catalogues');
    } elseif (!$isEdit) {
        set_old_input($_POST);
        flash_set('error', 'Cover image is required.');
        redirect('/admin/catalogues/create');
    }

    $pdfPath = $existing['pdf_path'] ?? '';
    if (!empty($_FILES['pdf_file']['name'])) {
        $up = save_uploaded_file(
            $_FILES['pdf_file'],
            'assets/pdfs',
            ['pdf'],
            ['application/pdf', 'application/x-pdf', 'application/octet-stream'],
            200 * 1024 * 1024,
            $title
        );
        if (!$up['ok']) {
            set_old_input($_POST);
            flash_set('error', 'PDF upload failed: ' . $up['error']);
            redirect($isEdit ? '/admin/catalogues/' . $catalogueId . '/edit' : '/admin/catalogues/create');
        }
        $pdfPath = $up['path'];
    } elseif (!$isEdit) {
        set_old_input($_POST);
        flash_set('error', 'PDF file is required.');
        redirect('/admin/catalogues/create');
    }

    $now = db_now();
    if ($isEdit) {
        db_exec(
            'UPDATE catalogues SET title = ?, sort_order = ?, cover_image_path = ?, pdf_path = ?, is_active = ?, updated_at = ? WHERE id = ?',
            [$title, $sortOrder, $coverPath, $pdfPath, $isActive, $now, $catalogueId]
        );
        clear_old_input();
        flash_set('success', 'Catalogue updated successfully.');
    } else {
        $slug = slugify($title) . '-' . time();
        db_insert(
            'INSERT INTO catalogues (title, slug, cover_image_path, pdf_path, sort_order, download_count, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 0, ?, ?, ?)',
            [$title, $slug, $coverPath, $pdfPath, $sortOrder, $isActive, $now, $now]
        );
        clear_old_input();
        flash_set('success', 'Catalogue created successfully.');
    }
    redirect('/admin/catalogues');
}

if ($action === 'destroy' && $catalogueId > 0) {
    require_csrf();
    db_exec('DELETE FROM catalogues WHERE id = ?', [$catalogueId]);
    flash_set('success', 'Catalogue deleted.');
    redirect('/admin/catalogues');
}

$catalogues = db_all('SELECT * FROM catalogues ORDER BY sort_order ASC, id ASC');
$search = trim((string) ($_GET['q'] ?? ''));
$dlParams = [];
$dlWhere = '';
if ($search !== '') {
    $dlWhere = 'WHERE d.name LIKE ? OR d.phone LIKE ?';
    $dlParams = ['%' . $search . '%', '%' . $search . '%'];
}
$recentDownloads = db_all(
    "SELECT d.*, c.title AS catalogue_title FROM catalogue_downloads d LEFT JOIN catalogues c ON c.id = d.catalogue_id {$dlWhere} ORDER BY d.downloaded_at DESC, d.id DESC LIMIT 50",
    $dlParams
);

$adminPageTitle = 'Manage Catalogues & Downloads';
$adminMenu = 'catalogues';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="card mb-3">
    <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted fw-semibold">
            <i class="fa-solid fa-book-open text-warning me-2"></i>Manage downloadable PDF catalogues &amp; customer download leads
        </span>
        <a href="<?= e(route_url('/admin/catalogues/create')) ?>" class="btn btn-sm btn-jisa px-4 py-2">
            <i class="fa-solid fa-plus me-1"></i> Add Catalogue
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span class="fw-bold"><i class="fa-solid fa-layer-group text-warning me-2"></i>Catalogues</span>
        <span class="badge bg-light text-dark border"><?= count($catalogues) ?> Catalogues</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Downloads</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($catalogues)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-5">No catalogues found.</td></tr>
                <?php else: ?>
                    <?php foreach ($catalogues as $cat): ?>
                        <tr>
                            <td>
                                <img src="<?= e(asset_url($cat['cover_image_path'] ?? '')) ?>" alt="<?= e($cat['title']) ?>" style="width:54px;height:62px;object-fit:contain;border-radius:12px;border:1px solid #EBDCCB;background:#FFF8F1;padding:3px;">
                            </td>
                            <td class="fw-semibold"><?= e($cat['title']) ?></td>
                            <td><span class="badge" style="background:#FFF0DF;color:#C85A00;border:1px solid #F2D2B0;"><?= (int) $cat['download_count'] ?> Downloads</span></td>
                            <td><span class="badge bg-<?= !empty($cat['is_active']) ? 'success' : 'secondary' ?>"><?= !empty($cat['is_active']) ? 'Active' : 'Hidden' ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= e(asset_url($cat['pdf_path'] ?? '')) ?>" target="_blank" class="btn btn-sm btn-outline-secondary px-3 me-1">
                                    <i class="fa-solid fa-file-pdf me-1"></i>PDF
                                </a>
                                <a href="<?= e(route_url('/admin/catalogues/' . $cat['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary px-3 me-1">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                </a>
                                <form action="<?= e(route_url('/admin/catalogues/' . $cat['id'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this catalogue?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="btn btn-sm btn-outline-danger px-3" type="submit">
                                        <i class="fa-solid fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-bold"><i class="fa-solid fa-download text-warning me-2"></i>Recent Catalogue Downloads</span>
        <form action="<?= e(route_url('/admin/catalogues')) ?>" method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm" style="min-width: 280px;">
                <input type="text" name="q" value="<?= e($search) ?>" class="form-control" placeholder="Search customer name or phone...">
                <button class="btn btn-dark px-3" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
            <?php if ($search !== ''): ?>
                <a href="<?= e(route_url('/admin/catalogues')) ?>" class="btn btn-sm btn-outline-secondary px-3">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Catalogue</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>IP</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentDownloads)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">No downloads tracked yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentDownloads as $dl): ?>
                        <?php $ts = !empty($dl['downloaded_at']) ? strtotime($dl['downloaded_at']) : false; ?>
                        <tr>
                            <td class="fw-semibold"><?= e(($dl['catalogue_title'] ?? '') ?: 'Deleted') ?></td>
                            <td><?= e(($dl['name'] ?? '') ?: '—') ?></td>
                            <td><?= e(($dl['phone'] ?? '') ?: '—') ?></td>
                            <td><?= e(($dl['city'] ?? '') ?: '—') ?></td>
                            <td><code class="px-2 py-1 rounded-pill bg-light border"><?= e($dl['ip_address'] ?? '') ?></code></td>
                            <td class="small text-muted"><?= $ts ? e(date('d M Y H:i', $ts)) : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require JISA_ROOT . '/admin/includes/layout_bottom.php';
