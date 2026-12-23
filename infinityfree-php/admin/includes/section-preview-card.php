<?php
/**
 * Shared Section Preview Card Renderer
 * Expects $page (array) and $section (array).
 */
$imgUrl = !empty($section['image_path']) ? asset_url($section['image_path']) : '';
$mobUrl = !empty($section['mobile_image_path']) ? asset_url($section['mobile_image_path']) : '';
$secUrl = !empty($section['secondary_image_path']) ? asset_url($section['secondary_image_path']) : '';
$vidUrl = !empty($section['video_path']) ? asset_url($section['video_path']) : '';
$items = is_array($section['items'] ?? null) ? $section['items'] : (json_decode((string) ($section['items'] ?? '[]'), true) ?: []);
$settings = is_array($section['settings'] ?? null) ? $section['settings'] : (json_decode((string) ($section['settings'] ?? '[]'), true) ?: []);
$secKey = (string) ($section['section_key'] ?? '');
$descStr = (string) ($section['description'] ?? '');
$descLim = mb_strlen($descStr) > 260 ? mb_substr($descStr, 0, 257) . '...' : $descStr;
?>
<div class="border rounded-3 p-3 bg-white">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 mb-3 border-bottom">
        <div>
            <span class="badge bg-warning-subtle text-dark border me-1"><?= e($page['name'] ?? '') ?></span>
            <strong><?= e($section['name'] ?? '') ?></strong>
            <code class="small ms-2 text-muted"><?= e($secKey) ?></code>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge <?= !empty($section['is_active']) ? 'bg-success' : 'bg-secondary' ?>">
                <?= !empty($section['is_active']) ? 'Published / Visible' : 'Disabled / Hidden' ?>
            </span>
            <span class="badge bg-light text-dark border">Order #<?= (int) ($section['sort_order'] ?? 0) ?></span>
        </div>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-md-7">
            <?php if (!empty($section['eyebrow'])): ?>
                <div class="text-uppercase fw-bold small mb-1" style="color:#E87500;letter-spacing:.08em;"><?= e($section['eyebrow']) ?></div>
            <?php endif; ?>
            <?php if (!empty($section['title'])): ?>
                <h5 class="fw-bold mb-1" style="color:#211A16;"><?= e($section['title']) ?></h5>
            <?php endif; ?>
            <?php if (!empty($section['subtitle'])): ?>
                <div class="fw-semibold text-muted small mb-2"><?= e($section['subtitle']) ?></div>
            <?php endif; ?>
            <?php if ($descStr !== ''): ?>
                <p class="small text-secondary mb-3" style="white-space:pre-line;"><?= e($descLim) ?></p>
            <?php endif; ?>

            <?php if (!empty($section['button_text']) || !empty($section['secondary_button_text'])): ?>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?php if (!empty($section['button_text'])): ?>
                        <span class="btn btn-sm btn-jisa disabled">
                            <?= e($section['button_text']) ?>
                            <?php if (!empty($section['button_url'])): ?>
                                <small class="opacity-75 ms-1">(<?= e($section['button_url']) ?>)</small>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($section['secondary_button_text'])): ?>
                        <span class="btn btn-sm btn-outline-dark disabled">
                            <?= e($section['secondary_button_text']) ?>
                            <?php if (!empty($section['secondary_button_url'])): ?>
                                <small class="opacity-75 ms-1">(<?= e($section['secondary_button_url']) ?>)</small>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($settings)): ?>
                <div class="small mb-2">
                    <div class="fw-semibold text-muted mb-1">Section Options:</div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($settings as $k => $v): ?>
                            <?php if (is_scalar($v) && (string) $v !== ''): ?>
                                <?php $sv = (string) $v; $svLim = mb_strlen($sv) > 40 ? mb_substr($sv, 0, 37) . '...' : $sv; ?>
                                <span class="badge bg-light text-dark border fw-normal"><?= e((string) $k) ?>: <strong><?= e($svLim) ?></strong></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($items)): ?>
                <div class="small">
                    <div class="fw-semibold text-muted mb-1">Structured Items:</div>
                    <?php if ($secKey === 'about_jisa'): ?>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-warning-subtle text-dark border"><?= e($items['staff_count'] ?? '150+') ?> <?= e($items['staff_label'] ?? 'Staff Members') ?></span>
                            <span class="badge bg-warning-subtle text-dark border"><?= e($items['experience_count'] ?? '21+') ?> <?= e($items['experience_label'] ?? 'Years Experience') ?></span>
                            <span class="badge bg-light text-dark border"><?= count($items['strip'] ?? []) ?> Strip Cards</span>
                        </div>
                    <?php elseif ($secKey === 'global_footer'): ?>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-light text-dark border"><?= count($items['useful_links'] ?? []) ?> Useful Links</span>
                            <span class="badge bg-light text-dark border"><?= count($items['category_links'] ?? []) ?> Category Links</span>
                            <span class="badge bg-light text-dark border"><?= count($items['social_links'] ?? []) ?> Social Links</span>
                        </div>
                    <?php else: ?>
                        <span class="badge bg-light text-dark border"><?= count($items) ?> items configured</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-5">
            <div class="row g-2">
                <?php if ($imgUrl !== ''): ?>
                    <div class="col-6">
                        <div class="border rounded p-1 bg-light text-center">
                            <img src="<?= e($imgUrl) ?>" alt="<?= e(($section['image_alt'] ?? '') ?: ($section['title'] ?? '')) ?>" style="width:100%;height:90px;object-fit:cover;border-radius:6px;">
                            <div class="small text-muted mt-1" style="font-size:11px;">Desktop Image</div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($mobUrl !== ''): ?>
                    <div class="col-6">
                        <div class="border rounded p-1 bg-light text-center">
                            <img src="<?= e($mobUrl) ?>" alt="Mobile preview" style="width:100%;height:90px;object-fit:cover;border-radius:6px;">
                            <div class="small text-muted mt-1" style="font-size:11px;">Mobile Image</div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($secUrl !== ''): ?>
                    <div class="col-6">
                        <div class="border rounded p-1 bg-light text-center">
                            <img src="<?= e($secUrl) ?>" alt="Secondary preview" style="width:100%;height:90px;object-fit:cover;border-radius:6px;">
                            <div class="small text-muted mt-1" style="font-size:11px;">Secondary Image</div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($vidUrl !== ''): ?>
                    <div class="col-12">
                        <div class="border rounded p-1 bg-dark text-white text-center">
                            <video src="<?= e($vidUrl) ?>" controls muted style="width:100%;max-height:110px;border-radius:6px;"></video>
                            <div class="small text-light mt-1" style="font-size:11px;">Section Video</div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($imgUrl === '' && $mobUrl === '' && $secUrl === '' && $vidUrl === ''): ?>
                    <div class="col-12">
                        <div class="border rounded p-3 text-center text-muted small bg-light">No primary image or video set for this section.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
