<?php
/**
 * Admin Customer Testimonials CMS (/admin/cms/testimonials)
 */

declare(strict_types=1);

$action = $action ?? 'index';
$testimonialId = (int) ($testimonialId ?? 0);

if (in_array($action, ['store', 'update'], true)) {
    require_csrf();
    $isEdit = ($action === 'update');
    if ($isEdit && !db_one('SELECT id FROM testimonials WHERE id = ? LIMIT 1', [$testimonialId])) {
        flash_set('error', 'Testimonial not found.');
        redirect('/admin/cms/testimonials');
    }

    $quote = trim((string) ($_POST['quote'] ?? ''));
    $authorName = trim((string) ($_POST['author_name'] ?? ''));
    $authorRole = trim((string) ($_POST['author_role'] ?? ''));
    $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
    $sortOrder = max(0, (int) ($_POST['sort_order'] ?? 0));
    $isActive = !empty($_POST['is_active']) ? 1 : 0;

    if ($quote === '') {
        set_old_input($_POST);
        flash_set('error', 'Customer quote is required.');
        redirect($isEdit ? '/admin/cms/testimonials/' . $testimonialId . '/edit' : '/admin/cms/testimonials/create');
    }

    $now = db_now();
    if ($isEdit) {
        db_exec(
            'UPDATE testimonials SET quote = ?, author_name = ?, author_role = ?, rating = ?, sort_order = ?, is_active = ?, updated_at = ? WHERE id = ?',
            [mb_substr($quote, 0, 2000), $authorName !== '' ? $authorName : null, $authorRole !== '' ? $authorRole : null, $rating, $sortOrder, $isActive, $now, $testimonialId]
        );
        clear_old_input();
        flash_set('success', 'Testimonial updated successfully.');
    } else {
        db_insert(
            'INSERT INTO testimonials (quote, author_name, author_role, rating, sort_order, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [mb_substr($quote, 0, 2000), $authorName !== '' ? $authorName : null, $authorRole !== '' ? $authorRole : null, $rating, $sortOrder, $isActive, $now, $now]
        );
        clear_old_input();
        flash_set('success', 'Testimonial added successfully.');
    }
    redirect('/admin/cms/testimonials');
}

if ($action === 'toggle' && $testimonialId > 0) {
    require_csrf();
    $item = db_one('SELECT id, is_active FROM testimonials WHERE id = ? LIMIT 1', [$testimonialId]);
    if ($item) {
        $next = empty($item['is_active']) ? 1 : 0;
        db_exec('UPDATE testimonials SET is_active = ?, updated_at = ? WHERE id = ?', [$next, db_now(), $testimonialId]);
        flash_set('success', 'Testimonial visibility updated.');
    }
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/cms/testimonials');
}

if ($action === 'reorder') {
    require_csrf();
    $tid = (int) ($_POST['testimonial_id'] ?? 0);
    $dir = trim((string) ($_POST['direction'] ?? ''));
    if ($tid > 0 && in_array($dir, ['up', 'down'], true)) {
        $items = db_all('SELECT id FROM testimonials ORDER BY sort_order ASC, id ASC');
        $index = null;
        foreach ($items as $i => $row) {
            if ((int) $row['id'] === $tid) {
                $index = $i;
                break;
            }
        }
        if ($index !== null) {
            $swap = $dir === 'up' ? $index - 1 : $index + 1;
            if (isset($items[$swap])) {
                $tmp = $items[$index];
                $items[$index] = $items[$swap];
                $items[$swap] = $tmp;
                $now = db_now();
                foreach ($items as $pos => $row) {
                    db_exec('UPDATE testimonials SET sort_order = ?, updated_at = ? WHERE id = ?', [$pos + 1, $now, (int) $row['id']]);
                }
            }
        }
    }
    flash_set('success', 'Testimonial order updated.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/cms/testimonials');
}

if ($action === 'destroy' && $testimonialId > 0) {
    require_csrf();
    db_exec('DELETE FROM testimonials WHERE id = ?', [$testimonialId]);
    flash_set('success', 'Testimonial deleted.');
    redirect('/admin/cms/testimonials');
}

$testimonials = db_all('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC');
$adminPageTitle = 'Customer Testimonials';
$adminMenu = 'cms-testimonials';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted small mb-0">Create, edit, reorder, enable/disable, or delete testimonials shown on the Home page.</p>
    <a href="<?= e(route_url('/admin/cms/testimonials/create')) ?>" class="btn btn-sm btn-jisa">
        <i class="fa-solid fa-plus me-1"></i> Add Testimonial
    </a>
</div>

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#FCEAD6;">
                <tr>
                    <th style="width:100px;">Order</th>
                    <th>Quote</th>
                    <th>Author</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($testimonials)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No testimonials created yet.</td></tr>
                <?php else: ?>
                    <?php $totalT = count($testimonials); foreach ($testimonials as $idx => $item): ?>
                        <?php $q = (string) ($item['quote'] ?? ''); $qShort = mb_strlen($q) > 130 ? mb_substr($q, 0, 127) . '...' : $q; ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-light text-dark border"><?= (int) $item['sort_order'] ?></span>
                                    <form action="<?= e(route_url('/admin/cms/testimonials/reorder')) ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="testimonial_id" value="<?= (int) $item['id'] ?>">
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" <?= $idx === 0 ? 'disabled' : '' ?> title="Move Up">
                                            <i class="fa-solid fa-arrow-up small"></i>
                                        </button>
                                    </form>
                                    <form action="<?= e(route_url('/admin/cms/testimonials/reorder')) ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="testimonial_id" value="<?= (int) $item['id'] ?>">
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" <?= $idx === $totalT - 1 ? 'disabled' : '' ?> title="Move Down">
                                            <i class="fa-solid fa-arrow-down small"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td style="max-width:440px;"><?= e($qShort) ?></td>
                            <td>
                                <?php if (!empty($item['author_name'])): ?>
                                    <div class="fw-semibold"><?= e($item['author_name']) ?></div>
                                    <?php if (!empty($item['author_role'])): ?><div class="small text-muted"><?= e($item['author_role']) ?></div><?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-warning text-nowrap">
                                <?php $r = (int) ($item['rating'] ?? 5); for ($s = 1; $s <= 5; $s++): ?>
                                    <i class="fa-<?= $s <= $r ? 'solid' : 'regular' ?> fa-star small"></i>
                                <?php endfor; ?>
                            </td>
                            <td>
                                <form action="<?= e(route_url('/admin/cms/testimonials/' . $item['id'] . '/toggle')) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="PATCH">
                                    <button type="submit" class="btn btn-sm <?= !empty($item['is_active']) ? 'btn-success' : 'btn-outline-secondary' ?> py-0 px-2">
                                        <?= !empty($item['is_active']) ? 'Active' : 'Hidden' ?>
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= e(route_url('/admin/cms/testimonials/' . $item['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                <form action="<?= e(route_url('/admin/cms/testimonials/' . $item['id'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this testimonial?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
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
