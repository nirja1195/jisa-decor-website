<?php
/**
 * Admin Pages & Content Management (/admin/cms/pages)
 */

declare(strict_types=1);

$pages = db_all(
    "SELECT p.*,
        (SELECT COUNT(*) FROM cms_page_sections s WHERE s.cms_page_id = p.id) AS sections_count,
        (SELECT COUNT(*) FROM cms_page_sections s WHERE s.cms_page_id = p.id AND s.is_active = 1) AS active_sections_count
     FROM cms_pages p
     ORDER BY p.sort_order ASC, p.id ASC"
);

$adminPageTitle = 'Pages & Content Management';
$adminMenu = 'cms-pages';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted small mb-0">
        Select any website page below to manage its sections, images, text, links, SEO metadata, section order, and visibility.
    </p>
    <a href="<?= e(route_url('/admin/cms/media')) ?>" class="btn btn-sm btn-outline-dark">
        <i class="fa-solid fa-photo-film me-1"></i> Open Media Library
    </a>
</div>

<div class="row g-3">
    <?php foreach ($pages as $page): ?>
        <?php $mt = (string) ($page['meta_title'] ?? ''); $mtShort = mb_strlen($mt) > 70 ? mb_substr($mt, 0, 67) . '...' : $mt; ?>
        <div class="col-xl-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <h5 class="fw-bold mb-1"><?= e($page['name']) ?></h5>
                            <code class="small"><?= e($page['public_url'] ?? '') ?></code>
                        </div>
                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle">
                            <?= (int) ($page['active_sections_count'] ?? 0) ?>/<?= (int) ($page['sections_count'] ?? 0) ?> Active
                        </span>
                    </div>

                    <?php if ($mt !== ''): ?>
                        <p class="small text-muted mb-3"><strong>SEO Title:</strong> <?= e($mtShort) ?></p>
                    <?php endif; ?>

                    <div class="mt-auto d-flex gap-2 pt-2">
                        <a href="<?= e(route_url('/admin/cms/pages/' . $page['slug'])) ?>" class="btn btn-sm btn-jisa flex-grow-1">
                            <i class="fa-solid fa-layer-group me-1"></i> Manage Sections
                        </a>
                        <?php if (!empty($page['public_url'])): ?>
                            <a href="<?= e(route_url($page['public_url'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Live Page">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require JISA_ROOT . '/admin/includes/layout_bottom.php';
