<?php
/**
 * Admin Signature Collection Management (/admin/signature-collections)
 */

declare(strict_types=1);

$action = $action ?? 'index';
$sigId = (int) ($sigId ?? 0);

$getHomePage = static function (): array {
    $home = db_one("SELECT * FROM cms_pages WHERE slug = 'home' LIMIT 1");
    if ($home) {
        return $home;
    }
    $now = db_now();
    $id = db_insert(
        'INSERT INTO cms_pages (slug, name, route_name, public_url, sort_order, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        ['home', 'Home Page', 'home', '/', 1, 1, $now, $now]
    );
    return db_one('SELECT * FROM cms_pages WHERE id = ? LIMIT 1', [$id]);
};

$ensureSigOwned = static function (int $id): array {
    $row = db_one("SELECT * FROM cms_page_sections WHERE id = ? AND (section_key = 'signature_collection' OR section_key LIKE 'signature_collection_%') LIMIT 1", [$id]);
    if (!$row) {
        flash_set('error', 'Signature Collection section not found.');
        redirect('/admin/signature-collections');
    }
    return $row;
};

if (in_array($action, ['store', 'update'], true)) {
    require_csrf();
    $isEdit = ($action === 'update');
    $existing = $isEdit ? $ensureSigOwned($sigId) : null;

    $eyebrow = trim((string) ($_POST['eyebrow'] ?? ''));
    $title = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $buttonText = trim((string) ($_POST['button_text'] ?? ''));
    $buttonUrl = trim((string) ($_POST['button_url'] ?? ''));
    $imageAlt = trim((string) ($_POST['image_alt'] ?? ''));
    $sortOrder = max(0, (int) ($_POST['sort_order'] ?? ($isEdit ? ($existing['sort_order'] ?? 0) : 4)));
    $isActive = !empty($_POST['is_active']) ? 1 : 0;

    if ($title === '') {
        set_old_input($_POST);
        flash_set('error', 'Main Heading is required.');
        redirect($isEdit ? '/admin/signature-collections/' . $sigId . '/edit' : '/admin/signature-collections/create');
    }

    $homePage = $getHomePage();
    $sectionKey = $isEdit
        ? (string) $existing['section_key']
        : (db_one("SELECT id FROM cms_page_sections WHERE cms_page_id = ? AND section_key = 'signature_collection' LIMIT 1", [(int) $homePage['id']])
            ? 'signature_collection_' . strtolower(bin2hex(random_bytes(3)))
            : 'signature_collection');

    $imagePath = $existing['image_path'] ?? null;
    if ($isEdit && !empty($_POST['remove_image']) && empty($_FILES['image']['name'])) {
        $imagePath = null;
    } elseif (!empty($_FILES['image']['name'])) {
        $res = media_store_uploaded($_FILES['image'], 'banners', $sectionKey, $imageAlt !== '' ? $imageAlt : $title);
        if (!$res['ok']) {
            set_old_input($_POST);
            flash_set('error', 'Image upload failed: ' . $res['error']);
            redirect($isEdit ? '/admin/signature-collections/' . $sigId . '/edit' : '/admin/signature-collections/create');
        }
        $imagePath = $res['asset']['path'];
    }

    $now = db_now();
    if ($isEdit) {
        db_exec(
            'UPDATE cms_page_sections SET name = ?, eyebrow = ?, title = ?, description = ?, button_text = ?, button_url = ?, image_path = ?, image_alt = ?, sort_order = ?, is_active = ?, updated_at = ? WHERE id = ?',
            [
                $title ?: $existing['name'],
                $eyebrow !== '' ? $eyebrow : null,
                $title,
                $description !== '' ? $description : null,
                $buttonText !== '' ? $buttonText : null,
                $buttonUrl !== '' ? $buttonUrl : null,
                $imagePath,
                $imageAlt !== '' ? $imageAlt : null,
                $sortOrder,
                $isActive,
                $now,
                $sigId,
            ]
        );
        $updated = db_one('SELECT * FROM cms_page_sections WHERE id = ? LIMIT 1', [$sigId]);
        if ($updated) {
            cms_sync_home_section($updated);
        }
        clear_old_input();
        flash_set('success', 'Signature Collection updated successfully.');
    } else {
        $newId = db_insert(
            'INSERT INTO cms_page_sections (cms_page_id, section_key, name, eyebrow, title, description, button_text, button_url, image_path, image_alt, sort_order, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                (int) $homePage['id'],
                $sectionKey,
                $title ?: 'Signature Collection',
                $eyebrow !== '' ? $eyebrow : null,
                $title,
                $description !== '' ? $description : null,
                $buttonText !== '' ? $buttonText : null,
                $buttonUrl !== '' ? $buttonUrl : null,
                $imagePath,
                $imageAlt !== '' ? $imageAlt : null,
                $sortOrder,
                $isActive,
                $now,
                $now,
            ]
        );
        $created = db_one('SELECT * FROM cms_page_sections WHERE id = ? LIMIT 1', [$newId]);
        if ($created) {
            cms_sync_home_section($created);
        }
        clear_old_input();
        flash_set('success', 'Signature Collection section created successfully.');
    }
    redirect('/admin/signature-collections');
}

if ($action === 'toggle' && $sigId > 0) {
    require_csrf();
    $item = $ensureSigOwned($sigId);
    $next = empty($item['is_active']) ? 1 : 0;
    db_exec('UPDATE cms_page_sections SET is_active = ?, updated_at = ? WHERE id = ?', [$next, db_now(), $sigId]);
    $item['is_active'] = $next;
    cms_sync_home_section($item);
    flash_set('success', 'Signature Collection visibility updated.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/signature-collections');
}

if ($action === 'destroy' && $sigId > 0) {
    require_csrf();
    $item = $ensureSigOwned($sigId);
    db_exec('DELETE FROM cms_page_sections WHERE id = ?', [$sigId]);
    if (($item['section_key'] ?? '') === 'signature_collection') {
        db_exec("DELETE FROM home_sections WHERE section_key = 'signature_collection'");
    }
    flash_set('success', 'Signature Collection section deleted.');
    redirect('/admin/signature-collections');
}

$homePage = $getHomePage();
$collections = db_all(
    "SELECT * FROM cms_page_sections WHERE cms_page_id = ? AND (section_key = 'signature_collection' OR section_key LIKE 'signature_collection_%') ORDER BY sort_order ASC, id ASC",
    [(int) $homePage['id']]
);

$adminPageTitle = 'Signature Collection Management';
$adminMenu = 'signature-collections';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted small mb-0">Manage the Signature Collection section(s) displayed on the public JISA DECOR homepage.</p>
    <a href="<?= e(route_url('/admin/signature-collections/create')) ?>" class="btn btn-sm btn-jisa">
        <i class="fa-solid fa-plus me-1"></i> Add Signature Collection
    </a>
</div>

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#FCEAD6;">
                <tr>
                    <th style="width:76px;">Order</th>
                    <th style="width:155px;">Featured Image</th>
                    <th>Section Details</th>
                    <th>Button CTA</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($collections)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            No Signature Collection sections found. Click <strong>Add Signature Collection</strong> to create one.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($collections as $item): ?>
                        <?php $desc = (string) ($item['description'] ?? ''); ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border fw-semibold"><?= (int) $item['sort_order'] ?></span></td>
                            <td>
                                <img
                                    src="<?= e(asset_url($item['image_path'] ?? '', 'assets/images/banners/signature-collection.jpg')) ?>"
                                    alt="<?= e(($item['image_alt'] ?? '') ?: ($item['title'] ?? '')) ?>"
                                    style="width:136px;height:46px;object-fit:cover;border-radius:8px;border:1px solid #EBDCCB;"
                                >
                            </td>
                            <td>
                                <?php if (!empty($item['eyebrow'])): ?>
                                    <div class="small fw-bold text-uppercase" style="color:#F07800;letter-spacing:.04em;"><?= e($item['eyebrow']) ?></div>
                                <?php endif; ?>
                                <div class="fw-bold text-dark"><?= e(($item['title'] ?? '') ?: '—') ?></div>
                                <?php if ($desc !== ''): ?>
                                    <div class="small text-muted"><?= e(mb_strlen($desc) > 90 ? mb_substr($desc, 0, 87) . '...' : $desc) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($item['button_text'])): ?>
                                    <span class="badge bg-white text-dark border"><?= e($item['button_text']) ?></span>
                                    <div class="small text-muted mt-1"><code><?= e(($item['button_url'] ?? '') ?: '/products?series=signature') ?></code></div>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="<?= e(route_url('/admin/signature-collections/' . $item['id'] . '/toggle')) ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="PATCH">
                                    <button type="submit" class="badge border-0 <?= !empty($item['is_active']) ? 'bg-success' : 'bg-secondary' ?>" style="cursor:pointer;" title="Click to toggle Active/Inactive">
                                        <?= !empty($item['is_active']) ? 'Active' : 'Inactive' ?>
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= e(route_url('/admin/signature-collections/' . $item['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="<?= e(route_url('/admin/signature-collections/' . $item['id'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this Signature Collection section permanently?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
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
<?php require JISA_ROOT . '/admin/includes/layout_bottom.php';
