<?php
/**
 * Admin Add / Edit Dealer
 */

declare(strict_types=1);

$action = $action ?? 'create';
$dealerId = (int) ($dealerId ?? 0);
$isEdit = ($action === 'edit' && $dealerId > 0);
$dealer = $isEdit ? db_one('SELECT * FROM dealers WHERE id = ? LIMIT 1', [$dealerId]) : null;
if ($isEdit && !$dealer) {
    flash_set('error', 'Dealer not found.');
    redirect('/admin/dealers');
}
if (!$dealer) {
    $dealer = ['id' => 0, 'state_tab' => 'Gujarat', 'state' => '', 'city' => '', 'name' => '', 'phone' => '', 'sort_order' => 0, 'is_active' => 1];
}

$adminPageTitle = $isEdit ? 'Edit Dealer' : 'Add Dealer';
$adminMenu = 'dealers';
require JISA_ROOT . '/admin/includes/layout_top.php';
$selStateTab = old('state_tab', $dealer['state_tab'] ?? 'Gujarat');
?>
<div class="card">
    <div class="card-body p-4">
        <form action="<?= e(route_url($isEdit ? '/admin/dealers/' . $dealer['id'] : '/admin/dealers')) ?>" method="post">
            <?= csrf_field() ?>
            <?php if ($isEdit): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Region Tab *</label>
                    <select name="state_tab" class="form-select" required>
                        <?php foreach (['Madhya Pradesh', 'Maharastra & Rajasthan', 'Gujarat'] as $st): ?>
                            <option value="<?= e($st) ?>" <?= $selStateTab === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">State Name *</label>
                    <input type="text" name="state" class="form-control" value="<?= e(old('state', $dealer['state'] ?? '')) ?>" placeholder="e.g. Gujarat" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">City *</label>
                    <input type="text" name="city" class="form-control" value="<?= e(old('city', $dealer['city'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Dealer Name *</label>
                    <input type="text" name="name" class="form-control" value="<?= e(old('name', $dealer['name'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Phone Number *</label>
                    <input type="text" name="phone" class="form-control" value="<?= e(old('phone', $dealer['phone'] ?? '')) ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= e(old('sort_order', (string) ($dealer['sort_order'] ?? 0))) ?>">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= !empty($dealer['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-jisa px-4" type="submit">Save Dealer</button>
                    <a href="<?= e(route_url('/admin/dealers')) ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php clear_old_input(); require JISA_ROOT . '/admin/includes/layout_bottom.php'; ?>
