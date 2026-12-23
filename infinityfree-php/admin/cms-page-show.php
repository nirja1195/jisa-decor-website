<?php
/**
 * Admin Page Content & Sections List (/admin/cms/pages/{slug})
 */

declare(strict_types=1);

$pageSlug = $pageSlug ?? 'home';
$action = $action ?? 'show';
$sectionId = (int) ($sectionId ?? 0);

$page = db_one('SELECT * FROM cms_pages WHERE slug = ? LIMIT 1', [$pageSlug]);
if (!$page) {
    flash_set('error', 'CMS page not found.');
    redirect('/admin/cms/pages');
}

if ($action === 'update_page') {
    require_csrf();
    $mt = trim((string) ($_POST['meta_title'] ?? ''));
    $md = trim((string) ($_POST['meta_description'] ?? ''));
    $mk = trim((string) ($_POST['meta_keywords'] ?? ''));

    db_exec(
        'UPDATE cms_pages SET meta_title = ?, meta_description = ?, meta_keywords = ?, updated_at = ? WHERE id = ?',
        [$mt !== '' ? $mt : null, $md !== '' ? $md : null, $mk !== '' ? $mk : null, db_now(), (int) $page['id']]
    );

    if ($page['slug'] === 'global') {
        cms_set_setting('seo_default_title', $mt, 'seo');
        cms_set_setting('seo_default_description', $md, 'seo');
        cms_set_setting('seo_default_keywords', $mk, 'seo');
    }

    flash_set('success', 'SEO settings for "' . $page['name'] . '" saved successfully.');
    redirect('/admin/cms/pages/' . $page['slug']);
}

if ($action === 'toggle' && $sectionId > 0) {
    require_csrf();
    $sec = db_one('SELECT * FROM cms_page_sections WHERE id = ? AND cms_page_id = ? LIMIT 1', [$sectionId, (int) $page['id']]);
    if (!$sec) {
        flash_set('error', 'Section not found.');
        redirect('/admin/cms/pages/' . $page['slug']);
    }
    $next = empty($sec['is_active']) ? 1 : 0;
    db_exec('UPDATE cms_page_sections SET is_active = ?, updated_at = ? WHERE id = ?', [$next, db_now(), $sectionId]);
    $sec['is_active'] = $next;
    cms_sync_home_section($sec);
    flash_set('success', 'Section "' . $sec['name'] . '" ' . ($next ? 'enabled' : 'disabled') . '.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/cms/pages/' . $page['slug']);
}

if ($action === 'reorder') {
    require_csrf();
    $sid = (int) ($_POST['section_id'] ?? 0);
    $dir = trim((string) ($_POST['direction'] ?? ''));
    if ($sid > 0 && in_array($dir, ['up', 'down'], true)) {
        $sectionsList = db_all('SELECT id FROM cms_page_sections WHERE cms_page_id = ? ORDER BY sort_order ASC, id ASC', [(int) $page['id']]);
        $index = null;
        foreach ($sectionsList as $i => $row) {
            if ((int) $row['id'] === $sid) {
                $index = $i;
                break;
            }
        }
        if ($index !== null) {
            $swap = $dir === 'up' ? $index - 1 : $index + 1;
            if (isset($sectionsList[$swap])) {
                $tmp = $sectionsList[$index];
                $sectionsList[$index] = $sectionsList[$swap];
                $sectionsList[$swap] = $tmp;
                $now = db_now();
                foreach ($sectionsList as $pos => $row) {
                    db_exec('UPDATE cms_page_sections SET sort_order = ?, updated_at = ? WHERE id = ?', [$pos + 1, $now, (int) $row['id']]);
                }
            }
        }
    }
    flash_set('success', 'Section display order updated.');
    redirect('/admin/cms/pages/' . $page['slug']);
}

$sections = db_all('SELECT * FROM cms_page_sections WHERE cms_page_id = ? ORDER BY sort_order ASC, id ASC', [(int) $page['id']]);

$adminPageTitle = 'Page Content: ' . $page['name'];
$adminMenu = 'cms-pages';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="<?= e(route_url('/admin/cms/pages')) ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> All Pages
        </a>
        <code class="px-2 py-1 rounded bg-white border"><?= e($page['public_url'] ?? '') ?></code>
    </div>
    <div class="d-flex gap-2">
        <?php if ($page['slug'] === 'home'): ?>
            <a href="<?= e(route_url('/admin/banners')) ?>" class="btn btn-sm btn-outline-dark">Home Banners &amp; Videos</a>
            <a href="<?= e(route_url('/admin/cms/testimonials')) ?>" class="btn btn-sm btn-outline-dark">Testimonials</a>
        <?php elseif (in_array($page['slug'], ['products', 'category', 'product_detail'], true)): ?>
            <a href="<?= e(route_url('/admin/products')) ?>" class="btn btn-sm btn-outline-dark">Manage Products</a>
            <a href="<?= e(route_url('/admin/categories')) ?>" class="btn btn-sm btn-outline-dark">Manage Categories</a>
        <?php elseif ($page['slug'] === 'dealer'): ?>
            <a href="<?= e(route_url('/admin/dealers')) ?>" class="btn btn-sm btn-outline-dark">Manage Dealers</a>
        <?php elseif ($page['slug'] === 'catalogue'): ?>
            <a href="<?= e(route_url('/admin/catalogues')) ?>" class="btn btn-sm btn-outline-dark">Manage Catalogues</a>
        <?php endif; ?>
        <?php if (!empty($page['public_url'])): ?>
            <a href="<?= e(route_url($page['public_url'])) ?>" target="_blank" class="btn btn-sm btn-jisa">
                <i class="fa-solid fa-eye me-1"></i> View Live Page
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="fa-solid fa-magnifying-glass text-warning me-2"></i>Page SEO Settings</h6>
        <form action="<?= e(route_url('/admin/cms/pages/' . $page['slug'])) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control form-control-sm" value="<?= e(old('meta_title', $page['meta_title'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Meta Description</label>
                    <input type="text" name="meta_description" class="form-control form-control-sm" value="<?= e(old('meta_description', $page['meta_description'] ?? '')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Meta Keywords</label>
                    <input type="text" name="meta_keywords" class="form-control form-control-sm" value="<?= e(old('meta_keywords', $page['meta_keywords'] ?? '')) ?>">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-dark w-100">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;overflow:hidden;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="fa-solid fa-layer-group text-warning me-2"></i>Sections in <?= e($page['name']) ?></h6>
        <span class="small text-muted">Edit any section independently, reorder, preview, or toggle visibility</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#FCEAD6;">
                <tr>
                    <th style="width:110px;">Order</th>
                    <th>Section Name</th>
                    <th>Preview</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $totalS = count($sections); foreach ($sections as $idx => $sec): ?>
                    <?php
                        $prevText = ($sec['title'] ?? '') ?: (($sec['eyebrow'] ?? '') ?: (($sec['subtitle'] ?? '') ?: 'Configured section'));
                        $prevShort = mb_strlen($prevText) > 60 ? mb_substr($prevText, 0, 57) . '...' : $prevText;
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-light text-dark border"><?= (int) $sec['sort_order'] ?></span>
                                <form action="<?= e(route_url('/admin/cms/pages/' . $page['slug'] . '/sections/reorder')) ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="section_id" value="<?= (int) $sec['id'] ?>">
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" <?= $idx === 0 ? 'disabled' : '' ?> title="Move Up">
                                        <i class="fa-solid fa-arrow-up small"></i>
                                    </button>
                                </form>
                                <form action="<?= e(route_url('/admin/cms/pages/' . $page['slug'] . '/sections/reorder')) ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="section_id" value="<?= (int) $sec['id'] ?>">
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" <?= $idx === $totalS - 1 ? 'disabled' : '' ?> title="Move Down">
                                        <i class="fa-solid fa-arrow-down small"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold"><?= e($sec['name']) ?></div>
                            <code class="small"><?= e($sec['section_key']) ?></code>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <?php if (!empty($sec['image_path'])): ?>
                                    <img src="<?= e(asset_url($sec['image_path'])) ?>" alt="" style="height:38px;width:62px;object-fit:cover;border-radius:6px;border:1px solid #EBDCCB;">
                                <?php endif; ?>
                                <div class="small text-muted"><?= e($prevShort) ?></div>
                            </div>
                        </td>
                        <td>
                            <form action="<?= e(route_url('/admin/cms/pages/' . $page['slug'] . '/sections/' . $sec['id'] . '/toggle')) ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="PATCH">
                                <button type="submit" class="btn btn-sm <?= !empty($sec['is_active']) ? 'btn-success' : 'btn-outline-secondary' ?> py-0 px-2">
                                    <?= !empty($sec['is_active']) ? 'Enabled' : 'Disabled' ?>
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= e(route_url('/admin/cms/pages/' . $page['slug'] . '/sections/' . $sec['id'] . '/edit')) ?>" class="btn btn-sm btn-jisa">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Section
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
clear_old_input();
require JISA_ROOT . '/admin/includes/layout_bottom.php';
