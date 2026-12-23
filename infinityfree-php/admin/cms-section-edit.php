<?php
/**
 * Admin CMS Section Independent Editor (/admin/cms/pages/{slug}/sections/{id}/edit | PUT)
 */

declare(strict_types=1);

$pageSlug = $pageSlug ?? 'home';
$sectionId = (int) ($sectionId ?? 0);
$action = $action ?? 'edit';

$page = db_one('SELECT * FROM cms_pages WHERE slug = ? LIMIT 1', [$pageSlug]);
$section = $page ? db_one('SELECT * FROM cms_page_sections WHERE id = ? AND cms_page_id = ? LIMIT 1', [$sectionId, (int) $page['id']]) : null;
if (!$page || !$section) {
    flash_set('error', 'CMS section not found.');
    redirect('/admin/cms/pages');
}

if ($action === 'update') {
    require_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    if ($name === '') {
        set_old_input($_POST);
        flash_set('error', 'Section Display Name is required.');
        redirect('/admin/cms/pages/' . $page['slug'] . '/sections/' . $section['id'] . '/edit');
    }

    $folder = 'pages/' . $page['slug'];
    $secKey = (string) $section['section_key'];
    $imgAlt = trim((string) ($_POST['image_alt'] ?? ''));

    $resolveMedia = static function (string $pathInput, string $fileInput, string $removeFlag, ?string $curPath, string $prefix, bool $isVideo = false) use ($folder, $imgAlt): ?string {
        if (!empty($_POST[$removeFlag]) && empty($_FILES[$fileInput]['name'])) {
            return null;
        }
        if (!empty($_FILES[$fileInput]['name'])) {
            $res = media_store_uploaded($_FILES[$fileInput], $folder, $prefix, $imgAlt !== '' ? $imgAlt : null);
            if ($res['ok']) {
                return $res['asset']['path'];
            }
            flash_set('error', 'Media upload error (' . $fileInput . '): ' . ($res['error'] ?? 'Failed'));
            return $curPath;
        }
        if (array_key_exists($pathInput, $_POST)) {
            $val = trim((string) $_POST[$pathInput]);
            return $val !== '' ? $val : null;
        }
        return $curPath;
    };

    $imagePath = $resolveMedia('image_path', 'image_file', 'remove_image', $section['image_path'] ?? null, $secKey);
    $mobileImagePath = $resolveMedia('mobile_image_path', 'mobile_image_file', 'remove_mobile_image', $section['mobile_image_path'] ?? null, $secKey . '-mobile');
    $secondaryImagePath = $resolveMedia('secondary_image_path', 'secondary_image_file', 'remove_secondary_image', $section['secondary_image_path'] ?? null, $secKey . '-sec');
    $videoPath = $resolveMedia('video_path', 'video_file', 'remove_video', $section['video_path'] ?? null, $secKey . '-video', true);

    $existingSettings = json_decode((string) ($section['settings'] ?? '[]'), true);
    if (!is_array($existingSettings)) {
        $existingSettings = [];
    }
    if (is_array($_POST['sec_settings'] ?? null)) {
        $settings = array_merge($existingSettings, $_POST['sec_settings']);
    } else {
        $settings = $existingSettings ?: null;
    }

    // Parse repeatable items based on section_key
    $existingItems = json_decode((string) ($section['items'] ?? 'null'), true);
    $items = $existingItems;

    $parseSimpleCards = static function (string $prefix): array {
        $icons = $_POST[$prefix . '_icon'] ?? [];
        $titles = $_POST[$prefix . '_title'] ?? [];
        $descs = $_POST[$prefix . '_desc'] ?? [];
        $actives = $_POST[$prefix . '_active'] ?? [];
        $rows = [];
        foreach ($titles as $idx => $t) {
            $t = trim((string) $t);
            if ($t === '') {
                continue;
            }
            $row = [
                'icon'      => trim((string) ($icons[$idx] ?? 'default')) ?: 'default',
                'title'     => $t,
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
            if (is_array($descs) && array_key_exists($idx, $descs)) {
                $row['description'] = trim((string) ($descs[$idx] ?? ''));
            }
            $rows[] = $row;
        }
        return $rows;
    };

    $parseLinksList = static function (string $prefix): array {
        $labels = $_POST[$prefix . '_label'] ?? [];
        $urls = $_POST[$prefix . '_url'] ?? [];
        $actives = $_POST[$prefix . '_active'] ?? [];
        $rows = [];
        foreach ($labels as $idx => $l) {
            $l = trim((string) $l);
            $u = trim((string) ($urls[$idx] ?? ''));
            if ($l === '' || $u === '') {
                continue;
            }
            $rows[] = ['label' => $l, 'url' => $u, 'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1'];
        }
        return $rows;
    };

    if ($secKey === 'discover_collection') {
        $existingImgs = $_POST['slide_image_existing'] ?? [];
        $alts = $_POST['slide_alt'] ?? [];
        $positions = $_POST['slide_position'] ?? [];
        $actives = $_POST['slide_active'] ?? [];
        $slideFiles = $_FILES['slide_image_files'] ?? [];
        $slides = [];
        foreach ($alts as $idx => $alt) {
            $img = trim((string) ($existingImgs[$idx] ?? ''));
            if (!empty($slideFiles['name'][$idx]) && (int) ($slideFiles['error'][$idx] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $single = [
                    'name'     => $slideFiles['name'][$idx],
                    'type'     => $slideFiles['type'][$idx] ?? '',
                    'tmp_name' => $slideFiles['tmp_name'][$idx] ?? '',
                    'error'    => $slideFiles['error'][$idx],
                    'size'     => $slideFiles['size'][$idx] ?? 0,
                ];
                $up = media_store_uploaded($single, $folder . '/discover', 'discover-' . ((int) $idx + 1), (string) $alt);
                if ($up['ok']) {
                    $img = $up['asset']['path'];
                }
            }
            if ($img === '') {
                continue;
            }
            $slides[] = [
                'image'     => $img,
                'alt'       => trim((string) $alt) ?: 'Jisa Decor Collection',
                'position'  => trim((string) ($positions[$idx] ?? '')) ?: 'center center',
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }
        $items = $slides;
    } elseif ($secKey === 'explore_categories') {
        $titles = $_POST['cat_title'] ?? [];
        $slugs = $_POST['cat_slug'] ?? [];
        $existingImgs = $_POST['cat_image_existing'] ?? [];
        $alts = $_POST['cat_alt'] ?? [];
        $positions = $_POST['cat_position'] ?? [];
        $actives = $_POST['cat_active'] ?? [];
        $catFiles = $_FILES['cat_image_files'] ?? [];
        $cards = [];
        foreach ($titles as $idx => $t) {
            $t = trim((string) $t);
            $s = trim((string) ($slugs[$idx] ?? ''));
            if ($t === '' || $s === '') {
                continue;
            }
            $img = trim((string) ($existingImgs[$idx] ?? ''));
            if (!empty($catFiles['name'][$idx]) && (int) ($catFiles['error'][$idx] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $single = [
                    'name'     => $catFiles['name'][$idx],
                    'type'     => $catFiles['type'][$idx] ?? '',
                    'tmp_name' => $catFiles['tmp_name'][$idx] ?? '',
                    'error'    => $catFiles['error'][$idx],
                    'size'     => $catFiles['size'][$idx] ?? 0,
                ];
                $up = media_store_uploaded($single, $folder . '/explore', 'explore-' . ((int) $idx + 1), $t);
                if ($up['ok']) {
                    $img = $up['asset']['path'];
                }
            }
            $cards[] = [
                'title'     => $t,
                'slug'      => $s,
                'image'     => $img !== '' ? $img : 'assets/images/categories/explore-bedroom-showroom.jpg',
                'alt'       => trim((string) ($alts[$idx] ?? '')) ?: $t,
                'position'  => trim((string) ($positions[$idx] ?? '')),
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }
        $items = $cards;
    } elseif ($secKey === 'about_jisa') {
        $icons = $_POST['strip_icon'] ?? [];
        $nums = $_POST['strip_num'] ?? [];
        $titles = $_POST['strip_title'] ?? [];
        $actives = $_POST['strip_active'] ?? [];
        $strip = [];
        foreach ($titles as $idx => $t) {
            $t = trim((string) $t);
            if ($t === '') {
                continue;
            }
            $strip[] = [
                'icon'      => trim((string) ($icons[$idx] ?? 'factory')) ?: 'factory',
                'num'       => trim((string) ($nums[$idx] ?? '')),
                'title'     => $t,
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }
        $items = [
            'staff_count'      => trim((string) ($_POST['staff_count'] ?? '150+')),
            'staff_label'      => trim((string) ($_POST['staff_label'] ?? 'Staff Members')),
            'experience_count' => trim((string) ($_POST['experience_count'] ?? '21+')),
            'experience_label' => trim((string) ($_POST['experience_label'] ?? 'Years Experience')),
            'strip'            => $strip,
        ];
    } elseif ($secKey === 'why_choose_us') {
        $items = $parseSimpleCards('feat');
    } elseif ($secKey === 'download_catalogue') {
        $items = $parseSimpleCards('cat_feat');
    } elseif ($secKey === 'about_mvv') {
        $items = $parseSimpleCards('mvv');
    } elseif ($secKey === 'product_main') {
        $items = $parseSimpleCards('badge');
    } elseif ($secKey === 'enquiry_benefits') {
        $items = $parseSimpleCards('benefit');
    } elseif ($secKey === 'global_header') {
        $items = $parseLinksList('nav');
    } elseif ($secKey === 'global_footer') {
        $platforms = $_POST['social_platform'] ?? [];
        $sLabels = $_POST['social_label'] ?? [];
        $sUrls = $_POST['social_url'] ?? [];
        $sActives = $_POST['social_active'] ?? [];
        $socials = [];
        foreach ($sUrls as $idx => $u) {
            $u = trim((string) $u);
            if ($u === '') {
                continue;
            }
            $socials[] = [
                'platform'  => trim((string) ($platforms[$idx] ?? 'globe')) ?: 'globe',
                'label'     => trim((string) ($sLabels[$idx] ?? 'Social')) ?: 'Social',
                'url'       => $u,
                'is_active' => isset($sActives[$idx]) && (string) $sActives[$idx] === '1',
            ];
        }
        $items = [
            'useful_links'   => $parseLinksList('useful'),
            'category_links' => $parseLinksList('category'),
            'social_links'   => $socials,
        ];
    }

    $eyebrow = trim((string) ($_POST['eyebrow'] ?? ''));
    $title = trim((string) ($_POST['title'] ?? ''));
    $subtitle = trim((string) ($_POST['subtitle'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $buttonText = trim((string) ($_POST['button_text'] ?? ''));
    $buttonUrl = trim((string) ($_POST['button_url'] ?? ''));
    $secBtnText = trim((string) ($_POST['secondary_button_text'] ?? ''));
    $secBtnUrl = trim((string) ($_POST['secondary_button_url'] ?? ''));
    $sortOrder = max(0, (int) ($_POST['sort_order'] ?? ($section['sort_order'] ?? 0)));
    $isActive = !empty($_POST['is_active']) ? 1 : 0;

    db_exec(
        'UPDATE cms_page_sections SET name = ?, eyebrow = ?, title = ?, subtitle = ?, description = ?, button_text = ?, button_url = ?, secondary_button_text = ?, secondary_button_url = ?, image_path = ?, mobile_image_path = ?, secondary_image_path = ?, video_path = ?, image_alt = ?, settings = ?, items = ?, sort_order = ?, is_active = ?, updated_at = ? WHERE id = ?',
        [
            $name,
            $eyebrow !== '' ? $eyebrow : null,
            $title !== '' ? $title : null,
            $subtitle !== '' ? $subtitle : null,
            $description !== '' ? $description : null,
            $buttonText !== '' ? $buttonText : null,
            $buttonUrl !== '' ? $buttonUrl : null,
            $secBtnText !== '' ? $secBtnText : null,
            $secBtnUrl !== '' ? $secBtnUrl : null,
            $imagePath,
            $mobileImagePath,
            $secondaryImagePath,
            $videoPath,
            $imgAlt !== '' ? $imgAlt : null,
            $settings !== null ? json_encode($settings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            $items !== null ? json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            $sortOrder,
            $isActive,
            db_now(),
            $sectionId,
        ]
    );

    $updated = db_one('SELECT * FROM cms_page_sections WHERE id = ? LIMIT 1', [$sectionId]);
    if ($updated) {
        cms_sync_home_section($updated);
    }
    if ($page['slug'] === 'contact' && $secKey === 'contact_info_cards' && is_array($settings)) {
        cms_set_setting('contact_phone', (string) ($settings['phone'] ?? ''), 'contact');
        cms_set_setting('contact_phone_href', (string) ($settings['phone_href'] ?? ''), 'contact');
        cms_set_setting('contact_email', (string) ($settings['email'] ?? ''), 'contact');
        cms_set_setting('contact_address', (string) ($settings['address'] ?? ''), 'contact');
        cms_set_setting('map_url', (string) ($settings['map_url'] ?? ''), 'contact');
        cms_set_setting('business_hours', (string) ($settings['hours'] ?? ''), 'contact');
    }

    clear_old_input();
    flash_set('success', 'Section "' . $name . '" updated successfully.');
    redirect('/admin/cms/pages/' . $page['slug'] . '/sections/' . $sectionId . '/edit');
}

// Render edit view
$categories = db_all('SELECT id, name, slug FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, name ASC');
$settings = json_decode((string) ($section['settings'] ?? '[]'), true);
if (!is_array($settings)) {
    $settings = [];
}
$items = json_decode((string) ($section['items'] ?? '[]'), true);
if (!is_array($items)) {
    $items = [];
}
$secKey = (string) ($section['section_key'] ?? '');

$settingsSchema = [
    'products_directory'  => ['show_all_label' => 'Show All Label', 'sort_label' => 'Sort Dropdown Label'],
    'category_hero'       => ['breadcrumb_home' => 'Breadcrumb Home Label', 'breadcrumb_products' => 'Breadcrumb Products Label'],
    'product_hero'        => ['breadcrumb_home' => 'Breadcrumb Home Label', 'breadcrumb_products' => 'Breadcrumb Products Label'],
    'product_main'        => ['whatsapp_number' => 'WhatsApp Enquiry Number (with country code)'],
    'dealer_hero'         => ['breadcrumb_home' => 'Breadcrumb Home Label'],
    'dealer_directory'    => ['city_label' => 'City Selector Label', 'empty_text' => 'Empty Selection Message', 'reset_text' => 'Reset Button Label'],
    'catalogue_hero'      => ['breadcrumb_home' => 'Breadcrumb Home Label'],
    'contact_info_cards'  => [
        'phone_label' => 'Phone Card Title', 'phone' => 'Phone Number (Display)', 'phone_href' => 'Phone Link (digits/tel)',
        'email_label' => 'Email Card Title', 'email' => 'Support Email', 'address_label' => 'Address Card Title',
        'address' => 'Factory / Showroom Address', 'map_url' => 'Google Maps URL', 'hours_label' => 'Business Hours Title', 'hours' => 'Business Hours Text',
    ],
    'global_header'       => ['product_label' => 'Products Menu Label', 'all_products_label' => 'All Products Dropdown Label'],
    'global_search_popup' => ['search_placeholder' => 'Search Input Placeholder', 'popular_heading' => 'Popular Categories Heading', 'quote_title' => 'Quote Prompt Title'],
    'global_footer'       => [
        'contact_heading' => 'Contact Column Heading', 'useful_heading' => 'Useful Links Heading', 'category_heading' => 'Categories Column Heading',
        'newsletter_heading' => 'Newsletter Heading', 'newsletter_subtitle' => 'Newsletter Subtitle',
        'newsletter_placeholder' => 'Email Input Placeholder', 'newsletter_button' => 'Newsletter Submit Button', 'map_url' => 'Footer Map Link URL',
    ],
];
$activeSettingsFields = $settingsSchema[$secKey] ?? [];
foreach ($settings as $sk => $sv) {
    if (!isset($activeSettingsFields[$sk]) && is_scalar($sv)) {
        $activeSettingsFields[$sk] = ucwords(str_replace('_', ' ', (string) $sk));
    }
}

$relatedNotice = match ($secKey) {
    'hero_banner'          => ['text' => 'Manage sliding hero banners & videos directly in Home Banners.', 'url' => '/admin/banners', 'btn' => 'Manage Home Banners'],
    'signature_collection' => ['text' => 'Featured products shown in Signature Collection are controlled per product.', 'url' => '/admin/products', 'btn' => 'Manage Products'],
    'testimonials'         => ['text' => 'Add, edit, or reorder customer testimonials in the Testimonials manager.', 'url' => '/admin/cms/testimonials', 'btn' => 'Manage Testimonials'],
    'catalogue_grid'       => ['text' => 'Manage downloadable PDF catalogues, titles, and covers in Catalogues.', 'url' => '/admin/catalogues', 'btn' => 'Manage Catalogues'],
    'dealer_directory'     => ['text' => 'Manage authorized dealer locations, cities, and contacts in Dealers.', 'url' => '/admin/dealers', 'btn' => 'Manage Dealers'],
    default                => null,
};

$adminPageTitle = ($page['name'] ?? '') . ' — ' . ($section['name'] ?? '');
$adminMenu = 'cms-pages';
require JISA_ROOT . '/admin/includes/layout_top.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= e(route_url('/admin/cms/pages/' . $page['slug'])) ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to <?= e($page['name']) ?>
        </a>
        <code class="px-2 py-1 rounded bg-white border small"><?= e($page['slug']) ?> / <?= e($secKey) ?></code>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button" id="btnLivePreviewTop" class="btn btn-sm btn-outline-dark">
            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Preview
        </button>
        <form action="<?= e(route_url('/admin/cms/pages/' . $page['slug'] . '/sections/' . $section['id'] . '/toggle')) ?>" method="post" class="d-inline">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PATCH">
            <?php if (!empty($section['is_active'])): ?>
                <button type="submit" class="btn btn-sm btn-outline-warning text-dark"><i class="fa-solid fa-eye-slash me-1"></i> Disable Section</button>
            <?php else: ?>
                <button type="submit" class="btn btn-sm btn-success"><i class="fa-solid fa-eye me-1"></i> Enable Section</button>
            <?php endif; ?>
        </form>
        <?php if (!empty($page['public_url'])): ?>
            <a href="<?= e(route_url($page['public_url'])) ?>" target="_blank" class="btn btn-sm btn-jisa">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Page
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($relatedNotice): ?>
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2 border-0 shadow-sm mb-3" style="background:#FFF3E2;border-left:4px solid #F07800 !important;">
        <div class="small"><i class="fa-solid fa-circle-info text-warning me-2"></i><?= e($relatedNotice['text']) ?></div>
        <a href="<?= e(route_url($relatedNotice['url'])) ?>" class="btn btn-sm btn-jisa"><?= e($relatedNotice['btn']) ?></a>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-bold text-uppercase text-muted" style="letter-spacing:.06em;"><i class="fa-solid fa-desktop text-warning me-1"></i> Section Preview</span>
            <span class="small text-muted">Click <strong>Preview</strong> to render unsaved edits before saving</span>
        </div>
        <div id="liveSectionPreviewContainer">
            <?php require JISA_ROOT . '/admin/includes/section-preview-card.php'; ?>
        </div>
    </div>
</div>

<form id="sectionEditForm" action="<?= e(route_url('/admin/cms/pages/' . $page['slug'] . '/sections/' . $section['id'])) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PUT">

    <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>Section Content &amp; Buttons</h6>
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="sectionIsActive" name="is_active" value="1" <?= !empty($section['is_active']) ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="sectionIsActive">Published / Visible on Site</label>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold small">Section Display Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= e(old('name', $section['name'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Eyebrow / Badge Label</label>
                    <input type="text" name="eyebrow" class="form-control" value="<?= e(old('eyebrow', $section['eyebrow'] ?? '')) ?>" placeholder="Optional top label">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Display Order</label>
                    <input type="number" name="sort_order" min="0" class="form-control" value="<?= e(old('sort_order', (string) ($section['sort_order'] ?? 0))) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Heading / Title</label>
                    <input type="text" name="title" class="form-control" value="<?= e(old('title', $section['title'] ?? '')) ?>" placeholder="Main section heading">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" value="<?= e(old('subtitle', $section['subtitle'] ?? '')) ?>" placeholder="Secondary heading / tagline">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Description / Content</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Section body text..."><?= e(old('description', $section['description'] ?? '')) ?></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Primary Button Text</label>
                    <input type="text" name="button_text" class="form-control" value="<?= e(old('button_text', $section['button_text'] ?? '')) ?>" placeholder="e.g. Explore Collection">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Primary Button Link / URL</label>
                    <input type="text" name="button_url" class="form-control" value="<?= e(old('button_url', $section['button_url'] ?? '')) ?>" placeholder="e.g. /products">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Secondary Button Text</label>
                    <input type="text" name="secondary_button_text" class="form-control" value="<?= e(old('secondary_button_text', $section['secondary_button_text'] ?? '')) ?>" placeholder="Optional second CTA">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Secondary Button URL</label>
                    <input type="text" name="secondary_button_url" class="form-control" value="<?= e(old('secondary_button_url', $section['secondary_button_url'] ?? '')) ?>" placeholder="e.g. /contact-us">
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
        <div class="card-header bg-white py-3" style="border-radius:16px 16px 0 0;">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i>Images, Responsive Mobile Banner, Alt Text &amp; Video</h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <?php $imgVal = old('image_path', $section['image_path'] ?? ''); $mobVal = old('mobile_image_path', $section['mobile_image_path'] ?? ''); $secVal = old('secondary_image_path', $section['secondary_image_path'] ?? ''); $vidVal = old('video_path', $section['video_path'] ?? ''); ?>
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 bg-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold small mb-0">Desktop / Primary Image</label>
                            <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'input_image_path', previewId:'prev_image_path', altId:'input_image_alt', type:'image' })">
                                <i class="fa-solid fa-photo-film me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mb-2 text-center bg-light rounded p-2" style="min-height:110px;display:flex;align-items:center;justify-content:center;">
                            <img id="prev_image_path" src="<?= $imgVal ? e(asset_url($imgVal)) : '' ?>" class="img-fluid rounded <?= $imgVal ? '' : 'd-none' ?>" style="max-height:120px;object-fit:contain;">
                            <?php if (!$imgVal): ?><span class="small text-muted">No desktop image set</span><?php endif; ?>
                        </div>
                        <input type="text" id="input_image_path" name="image_path" class="form-control form-control-sm mb-2" value="<?= e($imgVal) ?>" placeholder="assets/images/... or pick from library">
                        <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.svg" class="form-control form-control-sm mb-2" onchange="previewLocalFile(this, 'prev_image_path')">
                        <?php if (!empty($section['image_path'])): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImageChk">
                                <label class="form-check-label small text-danger" for="removeImageChk">Remove current desktop image</label>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-3 p-3 bg-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold small mb-0">Mobile Image (Optional)</label>
                            <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'input_mobile_image_path', previewId:'prev_mobile_image_path', type:'image' })">
                                <i class="fa-solid fa-photo-film me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mb-2 text-center bg-light rounded p-2" style="min-height:110px;display:flex;align-items:center;justify-content:center;">
                            <img id="prev_mobile_image_path" src="<?= $mobVal ? e(asset_url($mobVal)) : '' ?>" class="img-fluid rounded <?= $mobVal ? '' : 'd-none' ?>" style="max-height:120px;object-fit:contain;">
                            <?php if (!$mobVal): ?><span class="small text-muted">Falls back to Desktop Image on mobile</span><?php endif; ?>
                        </div>
                        <input type="text" id="input_mobile_image_path" name="mobile_image_path" class="form-control form-control-sm mb-2" value="<?= e($mobVal) ?>" placeholder="Optional mobile-specific image path">
                        <input type="file" name="mobile_image_file" accept=".jpg,.jpeg,.png,.webp,.svg" class="form-control form-control-sm mb-2" onchange="previewLocalFile(this, 'prev_mobile_image_path')">
                        <?php if (!empty($section['mobile_image_path'])): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_mobile_image" value="1" id="removeMobileImageChk">
                                <label class="form-check-label small text-danger" for="removeMobileImageChk">Remove mobile image</label>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-3 p-3 bg-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold small mb-0">Secondary / Background Image (Optional)</label>
                            <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'input_secondary_image_path', previewId:'prev_secondary_image_path', type:'image' })">
                                <i class="fa-solid fa-photo-film me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mb-2 text-center bg-light rounded p-2" style="min-height:100px;display:flex;align-items:center;justify-content:center;">
                            <img id="prev_secondary_image_path" src="<?= $secVal ? e(asset_url($secVal)) : '' ?>" class="img-fluid rounded <?= $secVal ? '' : 'd-none' ?>" style="max-height:110px;object-fit:contain;">
                            <?php if (!$secVal): ?><span class="small text-muted">No secondary image set</span><?php endif; ?>
                        </div>
                        <input type="text" id="input_secondary_image_path" name="secondary_image_path" class="form-control form-control-sm mb-2" value="<?= e($secVal) ?>" placeholder="Secondary / cutout image path">
                        <input type="file" name="secondary_image_file" accept=".jpg,.jpeg,.png,.webp,.svg" class="form-control form-control-sm mb-2" onchange="previewLocalFile(this, 'prev_secondary_image_path')">
                        <?php if (!empty($section['secondary_image_path'])): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_secondary_image" value="1" id="removeSecondaryImageChk">
                                <label class="form-check-label small text-danger" for="removeSecondaryImageChk">Remove secondary image</label>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-3 p-3 bg-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold small mb-0">Section Video (Optional MP4 / WEBM)</label>
                            <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'input_video_path', previewId:'prev_video_path', type:'video' })">
                                <i class="fa-solid fa-video me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mb-2 text-center bg-light rounded p-2" style="min-height:80px;display:flex;align-items:center;justify-content:center;">
                            <video id="prev_video_path" src="<?= $vidVal ? e(asset_url($vidVal)) : '' ?>" controls muted class="<?= $vidVal ? '' : 'd-none' ?>" style="max-height:95px;max-width:100%;border-radius:6px;"></video>
                            <?php if (!$vidVal): ?><span class="small text-muted">No section video set</span><?php endif; ?>
                        </div>
                        <input type="text" id="input_video_path" name="video_path" class="form-control form-control-sm mb-2" value="<?= e($vidVal) ?>" placeholder="Video file path (MP4/WEBM/OGG)">
                        <input type="file" name="video_file" accept=".mp4,.webm,.ogg,video/mp4,video/webm,video/ogg" class="form-control form-control-sm mb-2">
                        <?php if (!empty($section['video_path'])): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="remove_video" value="1" id="removeVideoChk">
                                <label class="form-check-label small text-danger" for="removeVideoChk">Remove current video</label>
                            </div>
                        <?php endif; ?>
                        <hr class="my-2">
                        <label class="form-label fw-bold small mb-1">Primary Image Alt Text (SEO &amp; Accessibility)</label>
                        <input type="text" id="input_image_alt" name="image_alt" class="form-control form-control-sm" value="<?= e(old('image_alt', $section['image_alt'] ?? '')) ?>" placeholder="Describe the image for SEO & screen readers">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($activeSettingsFields)): ?>
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-sliders text-warning me-2"></i>Section Specific Settings &amp; Labels</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <?php foreach ($activeSettingsFields as $sKey => $sLabel): ?>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold"><?= e((string) $sLabel) ?></label>
                            <input type="text" name="sec_settings[<?= e((string) $sKey) ?>]" class="form-control" value="<?= e((string) ($settings[$sKey] ?? '')) ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($secKey === 'discover_collection'): ?>
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i>Discover Collection Slides</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addSlideRow()"><i class="fa-solid fa-plus me-1"></i> Add Slide</button>
            </div>
            <div class="card-body p-4" id="discoverSlidesContainer">
                <?php foreach ($items as $idx => $slide): ?>
                    <?php $sImg = (string) ($slide['image'] ?? ''); ?>
                    <div class="border rounded-3 p-3 bg-white mb-3 repeat-row" data-idx="<?= (int) $idx ?>">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-2 text-center">
                                <span class="badge bg-light text-dark border mb-1 d-inline-block">Slide #<?= (int) ($idx + 1) ?></span><br>
                                <img id="slide_prev_<?= (int) $idx ?>" src="<?= $sImg !== '' ? e(asset_url($sImg)) : '' ?>" class="img-fluid rounded border <?= $sImg !== '' ? '' : 'd-none' ?>" style="max-height:70px;object-fit:cover;">
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-semibold">Image Path or Upload New Photo</label>
                                <div class="input-group input-group-sm mb-1">
                                    <input type="text" id="slide_img_<?= (int) $idx ?>" name="slide_image_existing[<?= (int) $idx ?>]" class="form-control" value="<?= e($sImg) ?>">
                                    <button type="button" class="btn btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'slide_img_<?= (int) $idx ?>', previewId:'slide_prev_<?= (int) $idx ?>', type:'image' })">Pick</button>
                                </div>
                                <input type="file" name="slide_image_files[<?= (int) $idx ?>]" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" onchange="previewLocalFile(this, 'slide_prev_<?= (int) $idx ?>')">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-semibold">Alt Text</label>
                                <input type="text" name="slide_alt[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($slide['alt'] ?? 'Jisa Decor Collection') ?>" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small fw-semibold">Focus Position</label>
                                <input type="text" name="slide_position[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($slide['position'] ?? 'center center') ?>">
                                <div class="form-check mt-1">
                                    <input type="hidden" name="slide_active[<?= (int) $idx ?>]" value="0">
                                    <input class="form-check-input" type="checkbox" name="slide_active[<?= (int) $idx ?>]" value="1" <?= ($slide['is_active'] ?? true) ? 'checked' : '' ?>>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php elseif ($secKey === 'explore_categories'): ?>
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-layer-group text-warning me-2"></i>Category Spotlight Cards</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addExploreCatRow()"><i class="fa-solid fa-plus me-1"></i> Add Category Card</button>
            </div>
            <div class="card-body p-4" id="exploreCatsContainer">
                <?php foreach ($items as $idx => $card): ?>
                    <?php $cImg = (string) ($card['image'] ?? ''); ?>
                    <div class="border rounded-3 p-3 bg-white mb-3 repeat-row" data-idx="<?= (int) $idx ?>">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-2 text-center">
                                <img id="cat_prev_<?= (int) $idx ?>" src="<?= $cImg !== '' ? e(asset_url($cImg)) : '' ?>" class="img-fluid rounded border <?= $cImg !== '' ? '' : 'd-none' ?>" style="max-height:70px;object-fit:cover;">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-semibold">Card Title</label>
                                <input type="text" name="cat_title[<?= (int) $idx ?>]" class="form-control form-control-sm mb-1" value="<?= e($card['title'] ?? '') ?>" required>
                                <label class="small fw-semibold">Category Slug</label>
                                <input type="text" name="cat_slug[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($card['slug'] ?? '') ?>" list="catSlugsList" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-semibold">Card Image</label>
                                <div class="input-group input-group-sm mb-1">
                                    <input type="text" id="cat_img_<?= (int) $idx ?>" name="cat_image_existing[<?= (int) $idx ?>]" class="form-control" value="<?= e($cImg) ?>">
                                    <button type="button" class="btn btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'cat_img_<?= (int) $idx ?>', previewId:'cat_prev_<?= (int) $idx ?>', type:'image' })">Pick</button>
                                </div>
                                <input type="file" name="cat_image_files[<?= (int) $idx ?>]" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" onchange="previewLocalFile(this, 'cat_prev_<?= (int) $idx ?>')">
                            </div>
                            <div class="col-md-2">
                                <label class="small fw-semibold">Alt Text</label>
                                <input type="text" name="cat_alt[<?= (int) $idx ?>]" class="form-control form-control-sm mb-1" value="<?= e(($card['alt'] ?? '') ?: ($card['title'] ?? '')) ?>">
                                <div class="form-check">
                                    <input type="hidden" name="cat_active[<?= (int) $idx ?>]" value="0">
                                    <input class="form-check-input" type="checkbox" name="cat_active[<?= (int) $idx ?>]" value="1" <?= ($card['is_active'] ?? true) ? 'checked' : '' ?>>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <datalist id="catSlugsList">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c['slug']) ?>"><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </datalist>
            </div>
        </div>
    <?php elseif ($secKey === 'about_jisa'): ?>
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-chart-simple text-warning me-2"></i>About Counters &amp; Feature Strip</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addStripRow()"><i class="fa-solid fa-plus me-1"></i> Add Strip Item</button>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="small fw-semibold">Stat 1 Number</label>
                        <input type="text" name="staff_count" class="form-control" value="<?= e($items['staff_count'] ?? '150+') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-semibold">Stat 1 Label</label>
                        <input type="text" name="staff_label" class="form-control" value="<?= e($items['staff_label'] ?? 'Staff Members') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-semibold">Stat 2 Number</label>
                        <input type="text" name="experience_count" class="form-control" value="<?= e($items['experience_count'] ?? '21+') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-semibold">Stat 2 Label</label>
                        <input type="text" name="experience_label" class="form-control" value="<?= e($items['experience_label'] ?? 'Years Experience') ?>">
                    </div>
                </div>
                <div id="stripContainer">
                    <?php foreach (($items['strip'] ?? []) as $idx => $st): ?>
                        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-2"><input type="text" name="strip_num[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($st['num'] ?? '') ?>" placeholder="01"></div>
                                <div class="col-md-3"><input type="text" name="strip_icon[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($st['icon'] ?? 'factory') ?>" placeholder="icon key"></div>
                                <div class="col-md-5"><input type="text" name="strip_title[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($st['title'] ?? '') ?>" placeholder="Strip title"></div>
                                <div class="col-md-1">
                                    <input type="hidden" name="strip_active[<?= (int) $idx ?>]" value="0">
                                    <input class="form-check-input" type="checkbox" name="strip_active[<?= (int) $idx ?>]" value="1" <?= ($st['is_active'] ?? true) ? 'checked' : '' ?> title="Active">
                                </div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php elseif (in_array($secKey, ['why_choose_us', 'download_catalogue', 'about_mvv', 'product_main', 'enquiry_benefits'], true)): ?>
        <?php
            $prefix = match ($secKey) {
                'why_choose_us'      => 'feat',
                'download_catalogue' => 'cat_feat',
                'about_mvv'          => 'mvv',
                'product_main'       => 'badge',
                'enquiry_benefits'   => 'benefit',
            };
            $hasDesc = in_array($secKey, ['why_choose_us', 'about_mvv', 'enquiry_benefits'], true);
        ?>
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-list-check text-warning me-2"></i>Section Feature / Highlight Cards</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addCardRow('<?= e($prefix) ?>', <?= $hasDesc ? 'true' : 'false' ?>)"><i class="fa-solid fa-plus me-1"></i> Add Item</button>
            </div>
            <div class="card-body p-4" id="cardsContainer">
                <?php foreach ($items as $idx => $row): ?>
                    <div class="border rounded-3 p-3 bg-white mb-2 repeat-row">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-2">
                                <label class="small fw-semibold">Icon</label>
                                <input type="text" name="<?= e($prefix) ?>_icon[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($row['icon'] ?? 'default') ?>">
                            </div>
                            <div class="<?= $hasDesc ? 'col-md-3' : 'col-md-8' ?>">
                                <label class="small fw-semibold">Title</label>
                                <input type="text" name="<?= e($prefix) ?>_title[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($row['title'] ?? '') ?>">
                            </div>
                            <?php if ($hasDesc): ?>
                                <div class="col-md-5">
                                    <label class="small fw-semibold">Description</label>
                                    <input type="text" name="<?= e($prefix) ?>_desc[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($row['description'] ?? '') ?>">
                                </div>
                            <?php endif; ?>
                            <div class="col-md-1 pt-3">
                                <input type="hidden" name="<?= e($prefix) ?>_active[<?= (int) $idx ?>]" value="0">
                                <input class="form-check-input" type="checkbox" name="<?= e($prefix) ?>_active[<?= (int) $idx ?>]" value="1" <?= ($row['is_active'] ?? true) ? 'checked' : '' ?> title="Active">
                            </div>
                            <div class="col-md-1 pt-3 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php elseif ($secKey === 'global_header'): ?>
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-bars text-warning me-2"></i>Header Navigation Links</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addLinkRow('nav', 'navLinksContainer')"><i class="fa-solid fa-plus me-1"></i> Add Nav Link</button>
            </div>
            <div class="card-body p-4" id="navLinksContainer">
                <?php foreach ($items as $idx => $lnk): ?>
                    <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4"><input type="text" name="nav_label[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($lnk['label'] ?? '') ?>" placeholder="Label"></div>
                            <div class="col-md-6"><input type="text" name="nav_url[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($lnk['url'] ?? '') ?>" placeholder="/path"></div>
                            <div class="col-md-1">
                                <input type="hidden" name="nav_active[<?= (int) $idx ?>]" value="0">
                                <input class="form-check-input" type="checkbox" name="nav_active[<?= (int) $idx ?>]" value="1" <?= ($lnk['is_active'] ?? true) ? 'checked' : '' ?>>
                            </div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php elseif ($secKey === 'global_footer'): ?>
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-link text-warning me-2"></i>Footer Links &amp; Social Channels</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="small">Useful Links</strong>
                    <button type="button" class="btn btn-xs btn-outline-dark" onclick="addLinkRow('useful', 'usefulLinksContainer')">+ Add Useful Link</button>
                </div>
                <div id="usefulLinksContainer" class="mb-4">
                    <?php foreach (($items['useful_links'] ?? []) as $idx => $lnk): ?>
                        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-4"><input type="text" name="useful_label[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($lnk['label'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="text" name="useful_url[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($lnk['url'] ?? '') ?>"></div>
                                <div class="col-md-1"><input type="hidden" name="useful_active[<?= (int) $idx ?>]" value="0"><input class="form-check-input" type="checkbox" name="useful_active[<?= (int) $idx ?>]" value="1" <?= ($lnk['is_active'] ?? true) ? 'checked' : '' ?>></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="small">Category Links</strong>
                    <button type="button" class="btn btn-xs btn-outline-dark" onclick="addLinkRow('category', 'categoryLinksContainer')">+ Add Category Link</button>
                </div>
                <div id="categoryLinksContainer" class="mb-4">
                    <?php foreach (($items['category_links'] ?? []) as $idx => $lnk): ?>
                        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-4"><input type="text" name="category_label[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($lnk['label'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="text" name="category_url[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($lnk['url'] ?? '') ?>"></div>
                                <div class="col-md-1"><input type="hidden" name="category_active[<?= (int) $idx ?>]" value="0"><input class="form-check-input" type="checkbox" name="category_active[<?= (int) $idx ?>]" value="1" <?= ($lnk['is_active'] ?? true) ? 'checked' : '' ?>></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="small">Social Media Links</strong>
                    <button type="button" class="btn btn-xs btn-outline-dark" onclick="addSocialRow()">+ Add Social Link</button>
                </div>
                <div id="socialLinksContainer">
                    <?php foreach (($items['social_links'] ?? []) as $idx => $soc): ?>
                        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-3"><input type="text" name="social_platform[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($soc['platform'] ?? 'globe') ?>" placeholder="facebook/instagram/linkedin"></div>
                                <div class="col-md-3"><input type="text" name="social_label[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($soc['label'] ?? '') ?>" placeholder="Aria label"></div>
                                <div class="col-md-4"><input type="text" name="social_url[<?= (int) $idx ?>]" class="form-control form-control-sm" value="<?= e($soc['url'] ?? '') ?>" placeholder="https://..."></div>
                                <div class="col-md-1"><input type="hidden" name="social_active[<?= (int) $idx ?>]" value="0"><input class="form-check-input" type="checkbox" name="social_active[<?= (int) $idx ?>]" value="1" <?= ($soc['is_active'] ?? true) ? 'checked' : '' ?>></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-jisa px-4 py-2 fw-semibold"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
        <button type="button" id="btnLivePreviewBottom" class="btn btn-outline-dark px-4 py-2"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Preview Changes</button>
        <a href="<?= e(route_url('/admin/cms/pages/' . $page['slug'])) ?>" class="btn btn-outline-secondary px-4 py-2"><i class="fa-solid fa-xmark me-1"></i> Cancel</a>
    </div>
</form>

<div class="modal fade" id="sectionPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background:#FFFCF8;border:1px solid #EBDCCB;">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="fa-solid fa-eye text-warning me-2"></i>Live Unsaved Preview</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="sectionPreviewModalBody">
                <div class="text-center py-4 text-muted">Generating preview...</div>
            </div>
        </div>
    </div>
</div>
<?php
clear_old_input();
require JISA_ROOT . '/admin/includes/media-picker-modal.php';
$previewEndpoint = json_encode(route_url('/admin/cms/pages/' . $page['slug'] . '/sections/' . $section['id'] . '/preview'), JSON_UNESCAPED_SLASHES);
$adminExtraScripts = ($adminExtraScripts ?? '') . '<script>window.__SECTION_PREVIEW_URL = ' . $previewEndpoint . ';</script>' . <<<'HTML'
<script>
let rowCounter = 500;
function previewLocalFile(input, imgId) {
    const img = document.getElementById(imgId);
    if (!img || !input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => { img.src = e.target.result; img.classList.remove('d-none'); };
    reader.readAsDataURL(input.files[0]);
}
function addSlideRow() {
    const i = ++rowCounter;
    document.getElementById('discoverSlidesContainer')?.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-3 bg-white mb-3 repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-2 text-center"><img id="slide_prev_${i}" class="img-fluid rounded border d-none" style="max-height:70px;object-fit:cover;"></div>
                <div class="col-md-4">
                    <label class="small fw-semibold">Image Path</label>
                    <div class="input-group input-group-sm mb-1">
                        <input type="text" id="slide_img_${i}" name="slide_image_existing[${i}]" class="form-control">
                        <button type="button" class="btn btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'slide_img_${i}', previewId:'slide_prev_${i}', type:'image' })">Pick</button>
                    </div>
                    <input type="file" name="slide_image_files[${i}]" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" onchange="previewLocalFile(this, 'slide_prev_${i}')">
                </div>
                <div class="col-md-3">
                    <label class="small fw-semibold">Alt Text</label>
                    <input type="text" name="slide_alt[${i}]" class="form-control form-control-sm" value="Jisa Decor Collection" required>
                </div>
                <div class="col-md-2">
                    <label class="small fw-semibold">Focus Position</label>
                    <input type="text" name="slide_position[${i}]" class="form-control form-control-sm" value="center center">
                    <div class="form-check mt-1">
                        <input type="hidden" name="slide_active[${i}]" value="0">
                        <input class="form-check-input" type="checkbox" name="slide_active[${i}]" value="1" checked>
                        <label class="form-check-label small">Active</label>
                    </div>
                </div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
            </div>
        </div>`);
}
function addExploreCatRow() {
    const i = ++rowCounter;
    document.getElementById('exploreCatsContainer')?.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-3 bg-white mb-3 repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-2 text-center"><img id="cat_prev_${i}" class="img-fluid rounded border d-none" style="max-height:70px;object-fit:cover;"></div>
                <div class="col-md-3">
                    <label class="small fw-semibold">Card Title</label>
                    <input type="text" name="cat_title[${i}]" class="form-control form-control-sm mb-1" required>
                    <label class="small fw-semibold">Category Slug</label>
                    <input type="text" name="cat_slug[${i}]" class="form-control form-control-sm" list="catSlugsList" required>
                </div>
                <div class="col-md-4">
                    <label class="small fw-semibold">Card Image</label>
                    <div class="input-group input-group-sm mb-1">
                        <input type="text" id="cat_img_${i}" name="cat_image_existing[${i}]" class="form-control">
                        <button type="button" class="btn btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'cat_img_${i}', previewId:'cat_prev_${i}', type:'image' })">Pick</button>
                    </div>
                    <input type="file" name="cat_image_files[${i}]" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" onchange="previewLocalFile(this, 'cat_prev_${i}')">
                </div>
                <div class="col-md-2">
                    <label class="small fw-semibold">Alt Text</label>
                    <input type="text" name="cat_alt[${i}]" class="form-control form-control-sm mb-1">
                    <div class="form-check">
                        <input type="hidden" name="cat_active[${i}]" value="0">
                        <input class="form-check-input" type="checkbox" name="cat_active[${i}]" value="1" checked>
                        <label class="form-check-label small">Active</label>
                    </div>
                </div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
            </div>
        </div>`);
}
function addStripRow() {
    const i = ++rowCounter;
    document.getElementById('stripContainer')?.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-2"><input type="text" name="strip_num[${i}]" class="form-control form-control-sm" placeholder="05"></div>
                <div class="col-md-3"><input type="text" name="strip_icon[${i}]" class="form-control form-control-sm" value="factory"></div>
                <div class="col-md-5"><input type="text" name="strip_title[${i}]" class="form-control form-control-sm" placeholder="Title"></div>
                <div class="col-md-1"><input type="hidden" name="strip_active[${i}]" value="0"><input class="form-check-input" type="checkbox" name="strip_active[${i}]" value="1" checked></div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
        </div>`);
}
function addCardRow(prefix, hasDesc) {
    const i = ++rowCounter;
    const descCol = hasDesc ? `<div class="col-md-5"><label class="small fw-semibold">Description</label><input type="text" name="${prefix}_desc[${i}]" class="form-control form-control-sm"></div>` : '';
    const titleClass = hasDesc ? 'col-md-3' : 'col-md-8';
    document.getElementById('cardsContainer')?.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-3 bg-white mb-2 repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-2"><label class="small fw-semibold">Icon</label><input type="text" name="${prefix}_icon[${i}]" class="form-control form-control-sm" value="default"></div>
                <div class="${titleClass}"><label class="small fw-semibold">Title</label><input type="text" name="${prefix}_title[${i}]" class="form-control form-control-sm"></div>
                ${descCol}
                <div class="col-md-1 pt-3"><input type="hidden" name="${prefix}_active[${i}]" value="0"><input class="form-check-input" type="checkbox" name="${prefix}_active[${i}]" value="1" checked></div>
                <div class="col-md-1 pt-3 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
            </div>
        </div>`);
}
function addLinkRow(prefix, containerId) {
    const i = ++rowCounter;
    document.getElementById(containerId)?.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-4"><input type="text" name="${prefix}_label[${i}]" class="form-control form-control-sm" placeholder="Label"></div>
                <div class="col-md-6"><input type="text" name="${prefix}_url[${i}]" class="form-control form-control-sm" placeholder="/url"></div>
                <div class="col-md-1"><input type="hidden" name="${prefix}_active[${i}]" value="0"><input class="form-check-input" type="checkbox" name="${prefix}_active[${i}]" value="1" checked></div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
            </div>
        </div>`);
}
function addSocialRow() {
    const i = ++rowCounter;
    document.getElementById('socialLinksContainer')?.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-3"><input type="text" name="social_platform[${i}]" class="form-control form-control-sm" value="globe"></div>
                <div class="col-md-3"><input type="text" name="social_label[${i}]" class="form-control form-control-sm" placeholder="Label"></div>
                <div class="col-md-4"><input type="text" name="social_url[${i}]" class="form-control form-control-sm" placeholder="https://..."></div>
                <div class="col-md-1"><input type="hidden" name="social_active[${i}]" value="0"><input class="form-check-input" type="checkbox" name="social_active[${i}]" value="1" checked></div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
            </div>
        </div>`);
}
async function triggerLivePreview() {
    const form = document.getElementById('sectionEditForm');
    const modalEl = document.getElementById('sectionPreviewModal');
    const bodyEl = document.getElementById('sectionPreviewModalBody');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    bodyEl.innerHTML = '<div class="text-center py-4 text-muted">Generating live preview...</div>';
    modal.show();

    const fd = new FormData();
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    fd.append('_token', csrf);
    ['name', 'eyebrow', 'title', 'subtitle', 'description', 'button_text', 'button_url', 'secondary_button_text', 'secondary_button_url', 'image_path', 'mobile_image_path', 'secondary_image_path', 'video_path', 'image_alt'].forEach(f => {
        const el = form.querySelector(`[name="${f}"]`);
        if (el) fd.append(f, el.value);
    });

    try {
        const res = await fetch(window.__SECTION_PREVIEW_URL, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd
        });
        const data = await res.json();
        bodyEl.innerHTML = data.html || '<div class="alert alert-danger">Preview unavailable.</div>';
        if (data.html) document.getElementById('liveSectionPreviewContainer').innerHTML = data.html;
    } catch (err) {
        bodyEl.innerHTML = '<div class="alert alert-danger">Failed to load preview.</div>';
    }
}
document.getElementById('btnLivePreviewTop')?.addEventListener('click', triggerLivePreview);
document.getElementById('btnLivePreviewBottom')?.addEventListener('click', triggerLivePreview);
</script>
HTML;
require JISA_ROOT . '/admin/includes/layout_bottom.php';
