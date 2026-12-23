<?php
/**
 * Admin Media Library (/admin/cms/media)
 */

declare(strict_types=1);

$action = $action ?? 'index';
$mediaId = (int) ($mediaId ?? 0);

$humanSize = static function (int $bytes): string {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 1) . ' KB';
    }
    return $bytes . ' B';
};

if ($action === 'sync') {
    require_csrf();
    $added = media_sync_public_images();
    flash_set('success', "Media Library synced ({$added} new asset(s) indexed).");
    redirect('/admin/cms/media');
}

if ($action === 'store') {
    require_csrf();
    $folder = trim((string) ($_POST['folder'] ?? 'library')) ?: 'library';
    $alt = trim((string) ($_POST['alt_text'] ?? ''));
    $files = normalize_files_array($_FILES['files'] ?? null);
    if (empty($files)) {
        flash_set('error', 'Please select at least one file to upload.');
        redirect('/admin/cms/media');
    }
    $count = 0;
    $errors = [];
    foreach ($files as $file) {
        $res = media_store_uploaded($file, $folder, '', $alt !== '' ? $alt : null);
        if ($res['ok']) {
            $count++;
        } else {
            $errors[] = ($file['name'] ?? 'file') . ': ' . ($res['error'] ?? 'Failed');
        }
    }
    if ($count > 0) {
        flash_set('success', "{$count} media file(s) uploaded successfully.");
    }
    if (!empty($errors)) {
        flash_set('error', implode(' | ', $errors));
    }
    redirect('/admin/cms/media');
}

if ($action === 'update' && $mediaId > 0) {
    require_csrf();
    $asset = db_one('SELECT * FROM media_assets WHERE id = ? LIMIT 1', [$mediaId]);
    if (!$asset) {
        flash_set('error', 'Media asset not found.');
        redirect('/admin/cms/media');
    }
    $title = trim((string) ($_POST['title'] ?? ''));
    $alt = trim((string) ($_POST['alt_text'] ?? ''));
    db_exec(
        'UPDATE media_assets SET title = ?, alt_text = ?, updated_at = ? WHERE id = ?',
        [$title !== '' ? $title : null, $alt !== '' ? $alt : null, db_now(), $mediaId]
    );
    if (!empty($_FILES['replacement_file']['name'])) {
        $rep = media_replace_file($asset, $_FILES['replacement_file']);
        if (!$rep['ok']) {
            flash_set('error', 'Replacement failed: ' . $rep['error']);
            redirect($_SERVER['HTTP_REFERER'] ?? '/admin/cms/media');
        }
    }
    flash_set('success', 'Media asset updated.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/cms/media');
}

if ($action === 'destroy' && $mediaId > 0) {
    require_csrf();
    $asset = db_one('SELECT * FROM media_assets WHERE id = ? LIMIT 1', [$mediaId]);
    if ($asset) {
        $path = (string) ($asset['path'] ?? '');
        if ($path !== '' && str_starts_with($path, 'assets/uploads/')) {
            $full = JISA_ROOT . '/' . ltrim($path, '/');
            if (is_file($full)) {
                @unlink($full);
            }
        }
        db_exec('DELETE FROM media_assets WHERE id = ?', [$mediaId]);
        flash_set('success', 'Media asset deleted.');
    }
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/cms/media');
}

// Auto-sync once if empty
if ((int) db_val('SELECT COUNT(*) FROM media_assets', [], 0) === 0) {
    media_sync_public_images();
}

$search = trim((string) ($_GET['search'] ?? ''));
$type = trim((string) ($_GET['type'] ?? ''));
$folder = trim((string) ($_GET['folder'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));

$where = [];
$params = [];
if ($search !== '') {
    $like = '%' . $search . '%';
    $where[] = '(filename LIKE ? OR original_name LIKE ? OR alt_text LIKE ? OR title LIKE ?)';
    array_push($params, $like, $like, $like, $like);
}
if (in_array($type, ['image', 'video'], true)) {
    $where[] = 'media_type = ?';
    $params[] = $type;
}
if ($folder !== '') {
    $where[] = 'folder = ?';
    $params[] = $folder;
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$total = (int) db_val("SELECT COUNT(*) FROM media_assets {$whereSql}", $params, 0);
$meta = paginate_meta($total, 24, $page);
$assets = db_all("SELECT * FROM media_assets {$whereSql} ORDER BY id DESC LIMIT {$meta['per_page']} OFFSET {$meta['offset']}", $params);
$folders = array_column(db_all("SELECT DISTINCT folder FROM media_assets WHERE folder IS NOT NULL AND folder != '' ORDER BY folder ASC"), 'folder');

$adminPageTitle = 'Media Library';
$adminMenu = 'cms-media';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-cloud-arrow-up text-warning me-2"></i>Upload New Images or Videos</h6>
            <form action="<?= e(route_url('/admin/cms/media/sync')) ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-dark">
                    <i class="fa-solid fa-rotate me-1"></i> Sync Existing Site Assets
                </button>
            </form>
        </div>

        <form action="<?= e(route_url('/admin/cms/media')) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Select Multiple Files (JPG, PNG, WEBP, SVG, MP4, WEBM)</label>
                    <input type="file" name="files[]" id="mediaLibUploadInput" class="form-control" multiple accept=".jpg,.jpeg,.png,.webp,.svg,.ico,.mp4,.webm,.ogg" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Folder</label>
                    <input type="text" name="folder" class="form-control" value="library" placeholder="library">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Default Alt Text (optional)</label>
                    <input type="text" name="alt_text" class="form-control" placeholder="Descriptive alt text">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-jisa w-100"><i class="fa-solid fa-upload me-1"></i> Upload</button>
                </div>
            </div>
            <div id="mediaBeforeSavePreview" class="d-flex flex-wrap gap-2 mt-3"></div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:14px;">
    <div class="card-body py-2 px-3">
        <form method="get" class="row g-2 align-items-center">
            <div class="col-md-5 col-12">
                <input type="text" name="search" class="form-control form-control-sm" value="<?= e($search) ?>" placeholder="Search by filename, title, or alt text...">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Media</option>
                    <option value="image" <?= $type === 'image' ? 'selected' : '' ?>>Images</option>
                    <option value="video" <?= $type === 'video' ? 'selected' : '' ?>>Videos</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="folder" class="form-select form-select-sm">
                    <option value="">All Folders</option>
                    <?php foreach ($folders as $f): ?>
                        <option value="<?= e($f) ?>" <?= $folder === $f ? 'selected' : '' ?>><?= e($f) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark flex-grow-1">Filter</button>
                <?php if ($search !== '' || $type !== '' || $folder !== ''): ?>
                    <a href="<?= e(route_url('/admin/cms/media')) ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    <?php if (empty($assets)): ?>
        <div class="col-12">
            <div class="alert alert-light border text-center py-4">No media files found. Upload files above or click "Sync Existing Site Assets".</div>
        </div>
    <?php else: ?>
        <?php foreach ($assets as $asset): ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:14px;overflow:hidden;">
                    <div style="height:155px;background:#F7EFE7;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;">
                        <?php if (($asset['media_type'] ?? '') === 'video'): ?>
                            <video controls style="max-height:100%;max-width:100%;"><source src="<?= e(asset_url($asset['path'])) ?>"></video>
                        <?php else: ?>
                            <img src="<?= e(asset_url($asset['path'])) ?>" alt="<?= e($asset['alt_text'] ?? '') ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php endif; ?>
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-2"><?= e(strtoupper((string) ($asset['media_type'] ?? 'IMAGE'))) ?></span>
                    </div>
                    <div class="card-body p-3 d-flex flex-column">
                        <div class="fw-semibold small text-truncate" title="<?= e($asset['filename']) ?>"><?= e($asset['filename']) ?></div>
                        <div class="text-muted mb-2" style="font-size:11.5px;">
                            <?= e($humanSize((int) ($asset['file_size'] ?? 0))) ?>
                            <?php if (!empty($asset['width']) && !empty($asset['height'])): ?>
                                &bull; <?= (int) $asset['width'] ?>&times;<?= (int) $asset['height'] ?>px
                            <?php endif; ?>
                            &bull; <code><?= e($asset['folder'] ?? 'library') ?></code>
                        </div>

                        <form action="<?= e(route_url('/admin/cms/media/' . $asset['id'])) ?>" method="post" enctype="multipart/form-data" class="mt-auto">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="text" name="title" class="form-control form-control-sm mb-1" value="<?= e($asset['title'] ?? '') ?>" placeholder="Title">
                            <input type="text" name="alt_text" class="form-control form-control-sm mb-2" value="<?= e($asset['alt_text'] ?? '') ?>" placeholder="Alt text">
                            <input type="file" name="replacement_file" class="form-control form-control-sm mb-2" accept=".jpg,.jpeg,.png,.webp,.svg,.ico,.mp4,.webm,.ogg" title="Replace file">
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-jisa flex-grow-1">Save</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard?.writeText('<?= e($asset['path']) ?>')" title="Copy Path">
                                    <i class="fa-regular fa-copy"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="if(confirm('Delete this media asset?')) document.getElementById('del-media-<?= (int) $asset['id'] ?>').submit();" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </form>
                        <form id="del-media-<?= (int) $asset['id'] ?>" action="<?= e(route_url('/admin/cms/media/' . $asset['id'])) ?>" method="post" class="d-none">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE">
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php
$qp = array_filter(['search' => $search, 'type' => $type, 'folder' => $folder], static fn ($v) => $v !== '');
$pagHtml = pagination_html($meta, $qp);
if ($pagHtml !== ''):
?>
    <div class="mt-3"><?= $pagHtml ?></div>
<?php endif; ?>

<?php
$adminExtraScripts = ($adminExtraScripts ?? '') . <<<'HTML'
<script>
document.getElementById('mediaLibUploadInput')?.addEventListener('change', function (e) {
    const wrap = document.getElementById('mediaBeforeSavePreview');
    if (!wrap) return;
    wrap.innerHTML = '';
    Array.from(e.target.files || []).forEach((file) => {
        const box = document.createElement('div');
        box.className = 'border rounded p-1 bg-white text-center';
        box.style.width = '100px';
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.style.cssText = 'width:100%;height:64px;object-fit:cover;border-radius:4px;';
            const reader = new FileReader();
            reader.onload = (ev) => { img.src = ev.target.result; };
            reader.readAsDataURL(file);
            box.appendChild(img);
        } else {
            box.innerHTML = '<div class="py-3 small text-muted"><i class="fa-solid fa-film"></i></div>';
        }
        const lbl = document.createElement('div');
        lbl.className = 'small text-truncate mt-1';
        lbl.style.fontSize = '11px';
        lbl.textContent = file.name;
        box.appendChild(lbl);
        wrap.appendChild(box);
    });
});
</script>
HTML;
require JISA_ROOT . '/admin/includes/layout_bottom.php';
