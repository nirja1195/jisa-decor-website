<?php
/**
 * Admin Enquiries Management (/admin/enquiries + workflow modal + reminder stats)
 */

declare(strict_types=1);

$action = $action ?? 'index';
$enquiryId = (int) ($enquiryId ?? 0);

$steps = [
    'new'         => 'Step 1: New Enquiry',
    'pending'     => 'Step 2: Pending Review',
    'read'        => 'Step 3: Read / Reviewed',
    'contacted'   => 'Step 4: Connected with Customer',
    'replied'     => 'Step 5: Replied / Quote Sent',
    'in_progress' => 'Step 6: Follow-up / In Progress',
    'resolved'    => 'Step 7: Completed / Resolved',
];

$fmtDateTime = static function (?string $dt, string $format = 'd M Y, h:i A'): ?string {
    if (!$dt) {
        return null;
    }
    $ts = strtotime($dt);
    return $ts !== false ? date($format, $ts) : null;
};

// Handle POST / PATCH / PUT / DELETE actions
if ($action === 'mark_read' && $enquiryId > 0) {
    require_csrf();
    $enq = db_one('SELECT * FROM enquiries WHERE id = ? LIMIT 1', [$enquiryId]);
    if (!$enq) {
        if (wants_json()) {
            json_response(['success' => false, 'message' => 'Enquiry not found.'], 404);
        }
        flash_set('error', 'Enquiry not found.');
        redirect('/admin/enquiries');
    }
    $now = db_now();
    $readAt = $enq['read_at'] ?: $now;
    $newStatus = in_array((string) $enq['status'], ['new', 'pending'], true) ? 'read' : (string) $enq['status'];
    db_exec(
        'UPDATE enquiries SET is_read = 1, read_at = ?, status = ?, updated_at = ? WHERE id = ?',
        [$readAt, $newStatus, $now, $enquiryId]
    );
    if (wants_json()) {
        json_response([
            'success' => true,
            'message' => 'Enquiry marked as read.',
            'status'  => $newStatus,
            'is_read' => true,
            'read_at' => $fmtDateTime($readAt),
        ]);
    }
    flash_set('success', 'Enquiry marked as read.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/enquiries');
}

if ($action === 'status' && $enquiryId > 0) {
    require_csrf();
    $enq = db_one('SELECT * FROM enquiries WHERE id = ? LIMIT 1', [$enquiryId]);
    if (!$enq) {
        flash_set('error', 'Enquiry not found.');
        redirect('/admin/enquiries');
    }
    $newStatus = trim((string) ($_POST['status'] ?? ''));
    if (!isset($steps[$newStatus])) {
        flash_set('error', 'Invalid process step selected.');
        redirect('/admin/enquiries');
    }
    $now = db_now();
    $isRead = (int) $enq['is_read'];
    $readAt = $enq['read_at'];
    $isConnected = (int) $enq['is_connected'];
    $connectedAt = $enq['connected_at'];
    $isReplied = (int) $enq['is_replied'];
    $repliedAt = $enq['replied_at'];

    if (in_array($newStatus, ['read', 'contacted', 'replied', 'in_progress', 'resolved'], true)) {
        $isRead = 1;
        $readAt = $readAt ?: $now;
    }
    if (in_array($newStatus, ['contacted', 'replied', 'resolved'], true)) {
        $isConnected = 1;
        $connectedAt = $connectedAt ?: $now;
    }
    if (in_array($newStatus, ['replied', 'resolved'], true)) {
        $isReplied = 1;
        $repliedAt = $repliedAt ?: $now;
    }

    db_exec(
        'UPDATE enquiries SET status = ?, is_read = ?, read_at = ?, is_connected = ?, connected_at = ?, is_replied = ?, replied_at = ?, updated_at = ? WHERE id = ?',
        [$newStatus, $isRead, $readAt, $isConnected, $connectedAt, $isReplied, $repliedAt, $now, $enquiryId]
    );
    flash_set('success', 'Enquiry process step updated.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/enquiries');
}

if ($action === 'update' && $enquiryId > 0) {
    require_csrf();
    $enq = db_one('SELECT * FROM enquiries WHERE id = ? LIMIT 1', [$enquiryId]);
    if (!$enq) {
        if (wants_json()) {
            json_response(['success' => false, 'message' => 'Enquiry not found.'], 404);
        }
        flash_set('error', 'Enquiry not found.');
        redirect('/admin/enquiries');
    }
    $status = trim((string) ($_POST['status'] ?? 'new'));
    if (!isset($steps[$status])) {
        flash_set('error', 'Invalid process step selected.');
        redirect('/admin/enquiries');
    }
    $isConnected = !empty($_POST['is_connected']) ? 1 : 0;
    $isReplied = !empty($_POST['is_replied']) ? 1 : 0;
    $isRead = (!empty($_POST['is_read']) || $isConnected || $isReplied || in_array($status, ['read', 'contacted', 'replied', 'in_progress', 'resolved'], true)) ? 1 : 0;

    $reminderRaw = trim((string) ($_POST['reminder_at'] ?? ''));
    $reminderAt = null;
    if ($reminderRaw !== '') {
        $ts = strtotime($reminderRaw);
        if ($ts !== false) {
            $reminderAt = date('Y-m-d H:i:s', $ts);
        }
    }
    $adminNotes = trim((string) ($_POST['admin_notes'] ?? ''));
    $adminNotes = mb_substr($adminNotes, 0, 3000);

    $now = db_now();
    $readAt = $isRead ? ($enq['read_at'] ?: $now) : null;
    $connectedAt = $isConnected ? ($enq['connected_at'] ?: $now) : null;
    $repliedAt = $isReplied ? ($enq['replied_at'] ?: $now) : null;

    db_exec(
        'UPDATE enquiries SET status = ?, is_read = ?, read_at = ?, is_connected = ?, connected_at = ?, is_replied = ?, replied_at = ?, reminder_at = ?, admin_notes = ?, updated_at = ? WHERE id = ?',
        [$status, $isRead, $readAt, $isConnected, $connectedAt, $isReplied, $repliedAt, $reminderAt, $adminNotes !== '' ? $adminNotes : null, $now, $enquiryId]
    );

    if (wants_json()) {
        json_response(['success' => true, 'message' => 'Enquiry updated successfully.']);
    }
    flash_set('success', 'Enquiry updated successfully.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/enquiries');
}

if ($action === 'destroy' && $enquiryId > 0) {
    require_csrf();
    db_exec('DELETE FROM enquiries WHERE id = ?', [$enquiryId]);
    flash_set('success', 'Enquiry deleted.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/enquiries');
}

// Listing & Filters
$search = trim((string) ($_GET['search'] ?? ''));
$source = trim((string) ($_GET['source'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));
$reminder = trim((string) ($_GET['reminder'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));

$where = [];
$params = [];

if ($source !== '') {
    $where[] = 'e.source = ?';
    $params[] = $source;
}
if ($statusFilter !== '') {
    $where[] = 'e.status = ?';
    $params[] = $statusFilter;
}
if ($reminder !== '') {
    $nowStr = db_now();
    if ($reminder === 'pending') {
        $where[] = "e.status != 'resolved' AND (e.is_read = 0 OR e.is_connected = 0 OR e.is_replied = 0 OR (e.reminder_at IS NOT NULL AND e.reminder_at <= ?))";
        $params[] = $nowStr;
    } elseif ($reminder === 'unread') {
        $where[] = 'e.is_read = 0';
    } elseif ($reminder === 'not_connected') {
        $where[] = "e.status != 'resolved' AND e.is_connected = 0";
    } elseif ($reminder === 'not_replied') {
        $where[] = "e.status != 'resolved' AND e.is_replied = 0";
    }
}
if ($search !== '') {
    $like = '%' . $search . '%';
    $where[] = '(e.full_name LIKE ? OR e.firm_name LIKE ? OR e.phone LIKE ? OR e.email LIKE ? OR e.city LIKE ? OR e.product_name LIKE ? OR e.product_category LIKE ? OR e.message LIKE ?)';
    array_push($params, $like, $like, $like, $like, $like, $like, $like, $like);
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$total = (int) db_val("SELECT COUNT(*) FROM enquiries e {$whereSql}", $params, 0);
$meta = paginate_meta($total, 25, $page);
$enquiries = db_all(
    "SELECT e.* FROM enquiries e {$whereSql} ORDER BY e.created_at DESC, e.id DESC LIMIT {$meta['per_page']} OFFSET {$meta['offset']}",
    $params
);

$nowStr = db_now();
$summary = [
    'total'             => (int) db_val('SELECT COUNT(*) FROM enquiries', [], 0),
    'unread'            => (int) db_val('SELECT COUNT(*) FROM enquiries WHERE is_read = 0', [], 0),
    'not_connected'     => (int) db_val("SELECT COUNT(*) FROM enquiries WHERE status != 'resolved' AND is_connected = 0", [], 0),
    'not_replied'       => (int) db_val("SELECT COUNT(*) FROM enquiries WHERE status != 'resolved' AND is_replied = 0", [], 0),
    'pending_reminders' => (int) db_val(
        "SELECT COUNT(*) FROM enquiries WHERE status != 'resolved' AND (is_read = 0 OR is_connected = 0 OR is_replied = 0 OR (reminder_at IS NOT NULL AND reminder_at <= ?))",
        [$nowStr],
        0
    ),
];

$adminPageTitle = 'Manage Enquiries';
$adminMenu = 'enquiries';
$adminExtraStyles = <<<'CSS'
<style>
    .enquiry-row { cursor: pointer; transition: background-color 0.15s ease; }
    .enquiry-row.is-unread { background-color: #fffbeb; border-left: 4px solid #f59e0b; }
    .enquiry-row.is-unread td:first-child { font-weight: 600; }
    .enquiry-row:hover { background-color: #FFF6EC !important; }
    .summary-pill { border-radius: 20px; border: 1px solid #EBDCCB; background: #FFFCF8; padding: 14px 18px; display: block; text-decoration: none; color: inherit; box-shadow: 0 4px 14px rgba(73, 36, 15, 0.04); transition: border-color 0.15s, box-shadow 0.15s, transform 0.15s; }
    .summary-pill:hover, .summary-pill.active-filter { border-color: #F07800; box-shadow: 0 6px 18px rgba(240, 120, 0, 0.16); color: inherit; transform: translateY(-1px); }
</style>
CSS;

require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<?php if ($summary['pending_reminders'] > 0): ?>
    <div class="alert alert-warning border-warning d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-sm mb-3">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-bell fa-shake text-warning fs-5"></i>
            <div>
                <strong>Follow-up Reminder:</strong>
                <strong><?= (int) $summary['pending_reminders'] ?></strong> enquiry<?= $summary['pending_reminders'] === 1 ? '' : 's' ?> pending action
                <span class="text-muted ms-1">
                    (<?= (int) $summary['unread'] ?> unread, <?= (int) $summary['not_connected'] ?> not connected, <?= (int) $summary['not_replied'] ?> not replied)
                </span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <?php if ($reminder !== 'pending'): ?>
                <a href="<?= e(route_url('/admin/enquiries?reminder=pending')) ?>" class="btn btn-sm btn-dark">Show Pending Reminders</a>
            <?php else: ?>
                <a href="<?= e(route_url('/admin/enquiries')) ?>" class="btn btn-sm btn-outline-dark">Show All Enquiries</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<div class="row g-2 mb-3">
    <div class="col-6 col-md">
        <a href="<?= e(route_url('/admin/enquiries')) ?>" class="summary-pill <?= ($reminder === '' && $statusFilter === '') ? 'active-filter' : '' ?>">
            <div class="small text-muted">Total Enquiries</div>
            <div class="fs-4 fw-bold"><?= (int) $summary['total'] ?></div>
        </a>
    </div>
    <div class="col-6 col-md">
        <a href="<?= e(route_url('/admin/enquiries?reminder=unread')) ?>" class="summary-pill <?= $reminder === 'unread' ? 'active-filter' : '' ?>">
            <div class="small text-muted">Unread</div>
            <div class="fs-4 fw-bold text-warning"><?= (int) $summary['unread'] ?></div>
        </a>
    </div>
    <div class="col-6 col-md">
        <a href="<?= e(route_url('/admin/enquiries?reminder=not_connected')) ?>" class="summary-pill <?= $reminder === 'not_connected' ? 'active-filter' : '' ?>">
            <div class="small text-muted">Not Connected</div>
            <div class="fs-4 fw-bold text-danger"><?= (int) $summary['not_connected'] ?></div>
        </a>
    </div>
    <div class="col-6 col-md">
        <a href="<?= e(route_url('/admin/enquiries?reminder=not_replied')) ?>" class="summary-pill <?= $reminder === 'not_replied' ? 'active-filter' : '' ?>">
            <div class="small text-muted">Not Replied</div>
            <div class="fs-4 fw-bold text-danger"><?= (int) $summary['not_replied'] ?></div>
        </a>
    </div>
    <div class="col-12 col-md">
        <a href="<?= e(route_url('/admin/enquiries?reminder=pending')) ?>" class="summary-pill <?= $reminder === 'pending' ? 'active-filter' : '' ?>">
            <div class="small text-muted">Pending Reminders</div>
            <div class="fs-4 fw-bold text-primary"><?= (int) $summary['pending_reminders'] ?></div>
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-3 px-3">
        <form method="get" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" value="<?= e($search) ?>" placeholder="Search name, phone, city, product...">
            </div>
            <div class="col-md-2">
                <select name="source" class="form-select form-select-sm">
                    <option value="">All Sources</option>
                    <?php foreach (['popup', 'page', 'contact', 'product'] as $src): ?>
                        <option value="<?= e($src) ?>" <?= $source === $src ? 'selected' : '' ?>><?= e(ucfirst($src)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Process Steps</option>
                    <?php foreach ($steps as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $statusFilter === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="reminder" class="form-select form-select-sm">
                    <option value="">All Follow-ups</option>
                    <option value="pending" <?= $reminder === 'pending' ? 'selected' : '' ?>>Pending Reminders</option>
                    <option value="unread" <?= $reminder === 'unread' ? 'selected' : '' ?>>Unread Only</option>
                    <option value="not_connected" <?= $reminder === 'not_connected' ? 'selected' : '' ?>>Not Connected</option>
                    <option value="not_replied" <?= $reminder === 'not_replied' ? 'selected' : '' ?>>Not Replied</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-sm btn-dark flex-grow-1" type="submit">Filter</button>
                <?php if ($search !== '' || $source !== '' || $statusFilter !== '' || $reminder !== ''): ?>
                    <a href="<?= e(route_url('/admin/enquiries')) ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <span class="small text-muted">
            <i class="fa-solid fa-hand-pointer me-1 text-warning"></i> Click any enquiry row to open full details, mark as read, track connect/reply, and update process step.
        </span>
        <span class="badge bg-light text-dark border">Showing <?= count($enquiries) ?> of <?= (int) $total ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Name / Firm</th>
                    <th>Contact</th>
                    <th>City</th>
                    <th>Category / Product</th>
                    <th>Message</th>
                    <th>Read / Connect / Reply</th>
                    <th>Process Step</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($enquiries)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No enquiries found matching the selected filters.</td></tr>
                <?php else: ?>
                    <?php foreach ($enquiries as $enq): ?>
                        <?php
                            $st = (string) ($enq['status'] ?? 'new');
                            $remAt = $enq['reminder_at'] ?? null;
                            $remTs = $remAt ? strtotime($remAt) : false;
                            $payload = [
                                'id'              => (int) $enq['id'],
                                'source'          => ucfirst((string) ($enq['source'] ?? 'page')),
                                'full_name'       => (string) ($enq['full_name'] ?? ''),
                                'firm_name'       => $enq['firm_name'] ?? '',
                                'email'           => $enq['email'] ?? '',
                                'phone'           => (string) ($enq['phone'] ?? ''),
                                'city'            => $enq['city'] ?? '',
                                'product_display' => ($enq['product_name'] ?: ($enq['product_category'] ?: '')),
                                'message'         => $enq['message'] ?? '',
                                'status'          => $st,
                                'step_label'      => $steps[$st] ?? ucfirst(str_replace('_', ' ', $st)),
                                'is_read'         => !empty($enq['is_read']),
                                'read_at'         => $fmtDateTime($enq['read_at'] ?? null),
                                'is_connected'    => !empty($enq['is_connected']),
                                'connected_at'    => $fmtDateTime($enq['connected_at'] ?? null),
                                'is_replied'      => !empty($enq['is_replied']),
                                'replied_at'      => $fmtDateTime($enq['replied_at'] ?? null),
                                'reminder_at'     => $remTs ? date('Y-m-d\TH:i', $remTs) : '',
                                'reminder_display'=> $fmtDateTime($remAt),
                                'admin_notes'     => $enq['admin_notes'] ?? '',
                                'created_at'      => $fmtDateTime($enq['created_at'] ?? null) ?? '',
                                'update_url'      => route_url('/admin/enquiries/' . $enq['id']),
                                'mark_read_url'   => route_url('/admin/enquiries/' . $enq['id'] . '/mark-read'),
                            ];
                            $msg = (string) ($enq['message'] ?? '');
                            $msgShort = mb_strlen($msg) > 85 ? mb_substr($msg, 0, 82) . '...' : $msg;
                        ?>
                        <tr class="enquiry-row <?= empty($enq['is_read']) ? 'is-unread' : '' ?>" data-enquiry="<?= e(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <strong><?= e($enq['full_name']) ?></strong>
                                    <?php if (empty($enq['is_read'])): ?>
                                        <span class="badge bg-warning text-dark js-unread-badge">UNREAD</span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($enq['firm_name'])): ?>
                                    <div class="small text-muted"><?= e($enq['firm_name']) ?></div>
                                <?php endif; ?>
                                <span class="badge bg-secondary mt-1"><?= e(ucfirst((string) ($enq['source'] ?? 'page'))) ?></span>
                            </td>
                            <td>
                                <div>
                                    <a href="tel:<?= e($enq['phone']) ?>" class="text-decoration-none fw-semibold" onclick="event.stopPropagation()">
                                        <i class="fa-solid fa-phone me-1 small text-success"></i><?= e($enq['phone']) ?>
                                    </a>
                                </div>
                                <?php if (!empty($enq['email'])): ?>
                                    <div class="small text-muted">
                                        <a href="mailto:<?= e($enq['email']) ?>" class="text-muted text-decoration-none" onclick="event.stopPropagation()"><?= e($enq['email']) ?></a>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?= e(($enq['city'] ?? '') ?: '—') ?></td>
                            <td><?= e(($enq['product_name'] ?: ($enq['product_category'] ?: '—'))) ?></td>
                            <td style="max-width:220px;"><div class="small"><?= e($msgShort !== '' ? $msgShort : '—') ?></div></td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge <?= !empty($enq['is_read']) ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning text-dark' ?>">
                                            <?= !empty($enq['is_read']) ? 'Read' : 'Unread' ?>
                                        </span>
                                        <span class="badge <?= !empty($enq['is_connected']) ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                                            <?= !empty($enq['is_connected']) ? 'Connected' : 'Not Connected' ?>
                                        </span>
                                        <span class="badge <?= !empty($enq['is_replied']) ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                                            <?= !empty($enq['is_replied']) ? 'Replied' : 'Not Replied' ?>
                                        </span>
                                    </div>
                                    <?php if ($remTs && $st !== 'resolved'): ?>
                                        <div class="small <?= $remTs <= time() ? 'text-danger fw-semibold' : 'text-muted' ?>">
                                            <i class="fa-regular fa-clock me-1"></i>Reminder: <?= e(date('d M, h:i A', $remTs)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td onclick="event.stopPropagation()">
                                <form action="<?= e(route_url('/admin/enquiries/' . $enq['id'] . '/status')) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="PATCH">
                                    <select name="status" class="form-select form-select-sm" style="min-width:190px;" onchange="this.form.submit()">
                                        <?php foreach ($steps as $key => $label): ?>
                                            <option value="<?= e($key) ?>" <?= $st === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                            <td class="small text-nowrap"><?= e($fmtDateTime($enq['created_at'] ?? null) ?? '—') ?></td>
                            <td class="text-end text-nowrap" onclick="event.stopPropagation()">
                                <button type="button" class="btn btn-sm btn-jisa me-1 js-open-enquiry">Open</button>
                                <form action="<?= e(route_url('/admin/enquiries/' . $enq['id'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this enquiry?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
        $qp = array_filter(['search' => $search, 'source' => $source, 'status' => $statusFilter, 'reminder' => $reminder], static fn ($v) => $v !== '');
        $pagHtml = pagination_html($meta, $qp);
        if ($pagHtml !== ''):
    ?>
        <div class="card-footer bg-white"><?= $pagHtml ?></div>
    <?php endif; ?>
</div>

<!-- Enquiry Details & Workflow Modal -->
<div class="modal fade" id="enquiryDetailModal" tabindex="-1" aria-labelledby="enquiryDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <div>
                    <h5 class="modal-title mb-0" id="enquiryDetailModalLabel">
                        Enquiry #<span id="modalEnqId"></span> — <span id="modalEnqName"></span>
                    </h5>
                    <div class="small text-white-50 mt-1">
                        Source: <span id="modalEnqSource" class="badge bg-warning text-dark"></span>
                        <span class="ms-2">Received: <span id="modalEnqCreated"></span></span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="modalEnquiryForm" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PATCH">
                <div class="modal-body">
                    <div id="modalReminderAlert" class="alert alert-warning d-none align-items-center justify-content-between gap-2 py-2">
                        <div>
                            <i class="fa-solid fa-bell me-1"></i>
                            <span id="modalReminderText">Reminder: Action pending for this enquiry.</span>
                        </div>
                        <button type="button" id="modalQuickMarkReadBtn" class="btn btn-sm btn-dark d-none">
                            <i class="fa-solid fa-check me-1"></i> Mark as Read
                        </button>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="small text-muted text-uppercase fw-bold mb-2">Customer Details</div>
                                <div class="mb-1"><strong>Name:</strong> <span id="modalDetailName"></span></div>
                                <div class="mb-1"><strong>Firm:</strong> <span id="modalDetailFirm"></span></div>
                                <div class="mb-1"><strong>City:</strong> <span id="modalDetailCity"></span></div>
                                <div class="mb-1"><strong>Product / Category:</strong> <span id="modalDetailProduct"></span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="small text-muted text-uppercase fw-bold mb-2">Contact & Quick Actions</div>
                                <div class="mb-2"><strong>Phone:</strong> <span id="modalDetailPhone"></span></div>
                                <div class="mb-3"><strong>Email:</strong> <span id="modalDetailEmail"></span></div>
                                <div class="d-flex flex-wrap gap-2">
                                    <a id="modalCallLink" href="#" class="btn btn-sm btn-success"><i class="fa-solid fa-phone me-1"></i> Call</a>
                                    <a id="modalWhatsappLink" href="#" target="_blank" class="btn btn-sm btn-outline-success"><i class="fa-brands fa-whatsapp me-1"></i> WhatsApp</a>
                                    <a id="modalEmailLink" href="#" class="btn btn-sm btn-outline-primary d-none"><i class="fa-solid fa-envelope me-1"></i> Reply by Email</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded p-3 mb-3 bg-white">
                        <div class="small text-muted text-uppercase fw-bold mb-1">Enquiry Message</div>
                        <div id="modalDetailMessage" class="mb-0" style="white-space: pre-wrap;"></div>
                    </div>

                    <div class="border rounded p-3 bg-light">
                        <div class="small text-muted text-uppercase fw-bold mb-3">Read, Connect, Reply & Process Step</div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch p-2 border rounded bg-white">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="modalIsRead" name="is_read" value="1">
                                    <label class="form-check-label fw-semibold" for="modalIsRead">Enquiry Read</label>
                                    <div class="small text-muted mt-1" id="modalReadAt">Not read yet</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch p-2 border rounded bg-white">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="modalIsConnected" name="is_connected" value="1">
                                    <label class="form-check-label fw-semibold" for="modalIsConnected">Connected</label>
                                    <div class="small text-muted mt-1" id="modalConnectedAt">Not connected yet</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch p-2 border rounded bg-white">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="modalIsReplied" name="is_replied" value="1">
                                    <label class="form-check-label fw-semibold" for="modalIsReplied">Replied</label>
                                    <div class="small text-muted mt-1" id="modalRepliedAt">Not replied yet</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="modalProcessStep" class="form-label fw-semibold">Process Step</label>
                                <select name="status" id="modalProcessStep" class="form-select">
                                    <?php foreach ($steps as $key => $label): ?>
                                        <option value="<?= e($key) ?>"><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="modalReminderAt" class="form-label fw-semibold">Follow-up Reminder Date & Time</label>
                                <input type="datetime-local" name="reminder_at" id="modalReminderAt" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="modalAdminNotes" class="form-label fw-semibold">Admin Notes / Reply Summary</label>
                                <textarea name="admin_notes" id="modalAdminNotes" rows="3" class="form-control" placeholder="Add call summary, quote details, or next follow-up notes..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-jisa"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
$adminExtraScripts = ($adminExtraScripts ?? '') . <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('enquiryDetailModal');
    if (!modalEl) return;

    const bsModal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('modalEnquiryForm');
    const isReadInput = document.getElementById('modalIsRead');
    const isConnectedInput = document.getElementById('modalIsConnected');
    const isRepliedInput = document.getElementById('modalIsReplied');
    const stepSelect = document.getElementById('modalProcessStep');
    const quickMarkReadBtn = document.getElementById('modalQuickMarkReadBtn');
    const reminderAlert = document.getElementById('modalReminderAlert');
    const reminderText = document.getElementById('modalReminderText');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    let activeRow = null;
    let activeData = null;

    function updateModalReminderNotice() {
        const pending = [];
        if (!isReadInput.checked) pending.push('Not Read');
        if (!isConnectedInput.checked) pending.push('Not Connected');
        if (!isRepliedInput.checked) pending.push('Not Replied');

        if (pending.length > 0 && stepSelect.value !== 'resolved') {
            reminderAlert.classList.remove('d-none');
            reminderAlert.classList.add('d-flex');
            reminderText.textContent = 'Reminder: ' + pending.join(', ') + ' — please follow up with this enquiry.';
        } else {
            reminderAlert.classList.add('d-none');
            reminderAlert.classList.remove('d-flex');
        }

        if (!isReadInput.checked) {
            quickMarkReadBtn.classList.remove('d-none');
        } else {
            quickMarkReadBtn.classList.add('d-none');
        }
    }

    function openEnquiryModal(row) {
        const data = JSON.parse(row.dataset.enquiry);
        activeRow = row;
        activeData = data;

        form.action = data.update_url;
        document.getElementById('modalEnqId').textContent = data.id;
        document.getElementById('modalEnqName').textContent = data.full_name;
        document.getElementById('modalEnqSource').textContent = data.source;
        document.getElementById('modalEnqCreated').textContent = data.created_at;

        document.getElementById('modalDetailName').textContent = data.full_name || '—';
        document.getElementById('modalDetailFirm').textContent = data.firm_name || '—';
        document.getElementById('modalDetailCity').textContent = data.city || '—';
        document.getElementById('modalDetailProduct').textContent = data.product_display || '—';
        document.getElementById('modalDetailPhone').textContent = data.phone || '—';
        document.getElementById('modalDetailEmail').textContent = data.email || '—';
        document.getElementById('modalDetailMessage').textContent = data.message || 'No message provided.';

        const cleanDigits = (data.phone || '').replace(/[^0-9]/g, '');
        document.getElementById('modalCallLink').href = 'tel:' + (data.phone || '');
        document.getElementById('modalWhatsappLink').href = cleanDigits ? ('https://wa.me/' + cleanDigits) : '#';

        const emailLink = document.getElementById('modalEmailLink');
        if (data.email) {
            emailLink.href = 'mailto:' + data.email + '?subject=' + encodeURIComponent('Re: Your Enquiry with Jisa Decor');
            emailLink.classList.remove('d-none');
        } else {
            emailLink.classList.add('d-none');
        }

        isReadInput.checked = Boolean(data.is_read);
        isConnectedInput.checked = Boolean(data.is_connected);
        isRepliedInput.checked = Boolean(data.is_replied);

        document.getElementById('modalReadAt').textContent = data.read_at ? ('Read on ' + data.read_at) : 'Not read yet';
        document.getElementById('modalConnectedAt').textContent = data.connected_at ? ('Connected on ' + data.connected_at) : 'Not connected yet';
        document.getElementById('modalRepliedAt').textContent = data.replied_at ? ('Replied on ' + data.replied_at) : 'Not replied yet';

        stepSelect.value = data.status || 'new';
        document.getElementById('modalReminderAt').value = data.reminder_at || '';
        document.getElementById('modalAdminNotes').value = data.admin_notes || '';

        updateModalReminderNotice();
        bsModal.show();
    }

    document.querySelectorAll('.enquiry-row').forEach(function (row) {
        row.addEventListener('click', function () {
            openEnquiryModal(row);
        });
    });

    document.querySelectorAll('.js-open-enquiry').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const row = btn.closest('.enquiry-row');
            if (row) openEnquiryModal(row);
        });
    });

    isReadInput.addEventListener('change', function () {
        if (isReadInput.checked && (stepSelect.value === 'new' || stepSelect.value === 'pending')) {
            stepSelect.value = 'read';
        }
        updateModalReminderNotice();
    });

    isConnectedInput.addEventListener('change', function () {
        if (isConnectedInput.checked) {
            isReadInput.checked = true;
            if (['new', 'pending', 'read'].includes(stepSelect.value)) {
                stepSelect.value = 'contacted';
            }
        }
        updateModalReminderNotice();
    });

    isRepliedInput.addEventListener('change', function () {
        if (isRepliedInput.checked) {
            isReadInput.checked = true;
            if (['new', 'pending', 'read', 'contacted'].includes(stepSelect.value)) {
                stepSelect.value = 'replied';
            }
        }
        updateModalReminderNotice();
    });

    stepSelect.addEventListener('change', updateModalReminderNotice);

    quickMarkReadBtn.addEventListener('click', async function () {
        if (!activeData) return;
        quickMarkReadBtn.disabled = true;
        try {
            const resp = await fetch(activeData.mark_read_url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ _token: csrfToken }),
            });
            if (resp.ok) {
                const json = await resp.json();
                isReadInput.checked = true;
                activeData.is_read = true;
                activeData.read_at = json.read_at || 'Just now';
                activeData.status = json.status || activeData.status;
                stepSelect.value = activeData.status;
                document.getElementById('modalReadAt').textContent = 'Read on ' + activeData.read_at;
                if (activeRow) {
                    activeRow.classList.remove('is-unread');
                    activeRow.dataset.enquiry = JSON.stringify(activeData);
                    const badge = activeRow.querySelector('.js-unread-badge');
                    if (badge) badge.remove();
                }
                updateModalReminderNotice();
            }
        } finally {
            quickMarkReadBtn.disabled = false;
        }
    });
});
</script>
HTML;
require JISA_ROOT . '/admin/includes/layout_bottom.php';
