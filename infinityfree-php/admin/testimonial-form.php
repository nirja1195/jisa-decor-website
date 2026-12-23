<?php
/**
 * Admin Add / Edit Testimonial (/admin/cms/testimonials/create | /{id}/edit)
 */

declare(strict_types=1);

$action = $action ?? 'create';
$testimonialId = (int) ($testimonialId ?? 0);
$isEdit = ($action === 'edit' && $testimonialId > 0);
$testimonial = $isEdit ? db_one('SELECT * FROM testimonials WHERE id = ? LIMIT 1', [$testimonialId]) : null;
if ($isEdit && !$testimonial) {
    flash_set('error', 'Testimonial not found.');
    redirect('/admin/cms/testimonials');
}
if (!$testimonial) {
    $testimonial = ['id' => 0, 'quote' => '', 'author_name' => '', 'author_role' => '', 'rating' => 5, 'sort_order' => 0, 'is_active' => 1];
}

$adminPageTitle = $isEdit ? 'Edit Testimonial' : 'Add New Testimonial';
$adminMenu = 'cms-testimonials';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <form action="<?= e(route_url($isEdit ? '/admin/cms/testimonials/' . $testimonial['id'] : '/admin/cms/testimonials')) ?>" method="post">
            <?= csrf_field() ?>
            <?php if ($isEdit): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Customer Quote *</label>
                    <textarea name="quote" rows="4" class="form-control" placeholder="Enter customer feedback quote..." required><?= e(old('quote', $testimonial['quote'] ?? '')) ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Author Name (optional)</label>
                    <input type="text" name="author_name" class="form-control" placeholder="e.g. Rajesh Patel" value="<?= e(old('author_name', $testimonial['author_name'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Author Role / City (optional)</label>
                    <input type="text" name="author_role" class="form-control" placeholder="e.g. Homeowner, Jamnagar" value="<?= e(old('author_role', $testimonial['author_role'] ?? '')) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Rating (1–5)</label>
                    <input type="number" name="rating" class="form-control" min="1" max="5" value="<?= e(old('rating', (string) ($testimonial['rating'] ?? 5))) ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" min="0" value="<?= e(old('sort_order', (string) ($testimonial['sort_order'] ?? 0))) ?>">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= !empty($testimonial['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="is_active">Active (Show on Home Page)</label>
                    </div>
                </div>
                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-jisa px-4">Save Testimonial</button>
                    <a href="<?= e(route_url('/admin/cms/testimonials')) ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php
clear_old_input();
require JISA_ROOT . '/admin/includes/layout_bottom.php';
