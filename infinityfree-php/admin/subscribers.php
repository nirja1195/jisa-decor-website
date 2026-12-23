<?php
/**
 * Admin Newsletter Subscribers (/admin/subscribers)
 */

declare(strict_types=1);

$action = $action ?? 'index';
$subscriberId = (int) ($subscriberId ?? 0);

if ($action === 'destroy' && $subscriberId > 0) {
    require_csrf();
    db_exec('DELETE FROM subscribers WHERE id = ?', [$subscriberId]);
    flash_set('success', 'Subscriber removed.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/subscribers');
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$total = (int) db_val('SELECT COUNT(*) FROM subscribers', [], 0);
$meta = paginate_meta($total, 30, $page);
$subscribers = db_all("SELECT * FROM subscribers ORDER BY created_at DESC, id DESC LIMIT {$meta['per_page']} OFFSET {$meta['offset']}");

$adminPageTitle = 'Newsletter Subscribers';
$adminMenu = 'subscribers';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-bold"><i class="fa-solid fa-envelope-open-text text-warning me-2"></i>All Newsletter Subscribers</span>
        <span class="badge bg-light text-dark border"><?= (int) $total ?> Total</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Email Address</th>
                    <th>Status</th>
                    <th>Subscribed At</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($subscribers)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-5">No newsletter subscribers yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($subscribers as $sub): ?>
                        <?php $ts = !empty($sub['created_at']) ? strtotime($sub['created_at']) : false; ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border">#<?= (int) $sub['id'] ?></span></td>
                            <td class="fw-semibold"><?= e($sub['email']) ?></td>
                            <td><span class="badge bg-<?= !empty($sub['is_active']) ? 'success' : 'secondary' ?>"><?= !empty($sub['is_active']) ? 'Active' : 'Inactive' ?></span></td>
                            <td class="small text-muted"><?= $ts ? e(date('d M Y H:i', $ts)) : '—' ?></td>
                            <td class="text-end">
                                <form action="<?= e(route_url('/admin/subscribers/' . $sub['id'])) ?>" method="post" onsubmit="return confirm('Remove subscriber?')">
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
    <?php $pagHtml = pagination_html($meta); if ($pagHtml !== ''): ?>
        <div class="card-footer"><?= $pagHtml ?></div>
    <?php endif; ?>
</div>
<?php require JISA_ROOT . '/admin/includes/layout_bottom.php';
