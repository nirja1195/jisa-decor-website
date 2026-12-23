<?php
/**
 * Admin Dealers Listing / Store / Update / Delete
 */

declare(strict_types=1);

$action = $action ?? 'index';
$dealerId = (int) ($dealerId ?? 0);

if ($action === 'store' || $action === 'update') {
    require_csrf();
    $stateTab = trim((string) ($_POST['state_tab'] ?? 'Gujarat'));
    $state = trim((string) ($_POST['state'] ?? ''));
    $city = trim((string) ($_POST['city'] ?? ''));
    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
    $isActive = !empty($_POST['is_active']) ? 1 : 0;

    if ($state === '' || $city === '' || $name === '' || $phone === '') {
        set_old_input($_POST);
        flash_set('error', 'State, City, Dealer Name, and Phone Number are required.');
        redirect($action === 'update' ? "/admin/dealers/{$dealerId}/edit" : '/admin/dealers/create');
    }

    $citySlug = slugify($city);
    $now = db_now();
    if ($action === 'store') {
        db_insert(
            'INSERT INTO dealers (state_tab, state, city, city_slug, name, phone, sort_order, is_active, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [$stateTab, $state, $city, $citySlug, $name, $phone, $sortOrder, $isActive, $now, $now]
        );
        clear_old_input();
        flash_set('success', 'Dealer added successfully.');
        redirect('/admin/dealers');
    }

    db_exec(
        'UPDATE dealers SET state_tab=?, state=?, city=?, city_slug=?, name=?, phone=?, sort_order=?, is_active=?, updated_at=? WHERE id=?',
        [$stateTab, $state, $city, $citySlug, $name, $phone, $sortOrder, $isActive, $now, $dealerId]
    );
    clear_old_input();
    flash_set('success', 'Dealer updated successfully.');
    redirect('/admin/dealers');
}

if ($action === 'destroy') {
    require_csrf();
    db_exec('DELETE FROM dealers WHERE id = ?', [$dealerId]);
    flash_set('success', 'Dealer deleted.');
    redirect('/admin/dealers');
}

$stateFilter = trim((string) ($_GET['state_tab'] ?? ''));
$search = trim((string) ($_GET['search'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));

$where = [];
$params = [];
if ($stateFilter !== '') {
    $where[] = 'state_tab = ?';
    $params[] = $stateFilter;
}
if ($search !== '') {
    $where[] = '(name LIKE ? OR city LIKE ? OR phone LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like);
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$total = (int) db_val("SELECT COUNT(*) FROM dealers{$whereSql}", $params, 0);
$pager = paginate_meta($total, 25, $page);
$dealers = db_all("SELECT * FROM dealers{$whereSql} ORDER BY state_tab ASC, sort_order ASC, id ASC LIMIT {$pager['per_page']} OFFSET {$pager['offset']}", $params);

$adminPageTitle = 'Manage Dealers';
$adminMenu = 'dealers';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="card mb-3">
    <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form method="get" class="d-flex gap-2 flex-wrap align-items-center flex-grow-1">
            <select name="state_tab" class="form-select form-select-sm flex-grow-1" style="max-width:220px;min-width:150px;">
                <option value="">All Regions</option>
                <?php foreach (['Madhya Pradesh', 'Maharastra & Rajasthan', 'Gujarat'] as $st): ?>
                    <option value="<?= e($st) ?>" <?= $stateFilter === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="search" class="form-control form-control-sm flex-grow-1" style="max-width:220px;min-width:140px;" placeholder="Search name or city..." value="<?= e($search) ?>">
            <button class="btn btn-sm btn-dark px-4" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i> Filter</button>
            <?php if ($stateFilter !== '' || $search !== ''): ?>
                <a href="<?= e(route_url('/admin/dealers')) ?>" class="btn btn-sm btn-outline-secondary px-3">Reset</a>
            <?php endif; ?>
        </form>
        <a href="<?= e(route_url('/admin/dealers/create')) ?>" class="btn btn-sm btn-jisa px-4 py-2"><i class="fa-solid fa-plus me-1"></i> Add Dealer</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Dealer Name</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Region Tab</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($dealers)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">No dealers found.</td></tr>
                <?php else: ?>
                    <?php foreach ($dealers as $dealer): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($dealer['name']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($dealer['phone']) ?></span></td>
                            <td><?= e($dealer['city']) ?></td>
                            <td><?= e($dealer['state']) ?></td>
                            <td><span class="badge" style="background:#FFF3E5;color:#9A4D00;border:1px solid #F2D6B8;"><?= e($dealer['state_tab']) ?></span></td>
                            <td><span class="badge bg-<?= !empty($dealer['is_active']) ? 'success' : 'secondary' ?>"><?= !empty($dealer['is_active']) ? 'Active' : 'Hidden' ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= e(route_url('/admin/dealers/' . $dealer['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary px-3 me-1"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                <form action="<?= e(route_url('/admin/dealers/' . $dealer['id'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this dealer?')">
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
    <?php $pgHtml = pagination_html($pager, array_filter(['state_tab' => $stateFilter, 'search' => $search]), '/admin/dealers'); ?>
    <?php if ($pgHtml): ?>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="small text-muted">Showing <?= count($dealers) ?> of <?= (int) $pager['total'] ?> dealers</span>
            <?= $pgHtml ?>
        </div>
    <?php endif; ?>
</div>
<?php require JISA_ROOT . '/admin/includes/layout_bottom.php'; ?>
