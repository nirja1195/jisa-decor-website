@extends('admin.layouts.app')

@section('title', 'Edit Section: ' . $section->name)
@section('page_title', $page->name . ' — ' . $section->name)

@section('content')
@php
    $assetUrl = fn (?string $path) => \App\Services\CmsService::assetUrl($path);
    $settings = is_array($section->settings) ? $section->settings : [];
    $items = is_array($section->items) ? $section->items : [];

    $settingsSchema = [
        'products_directory' => [
            'show_all_label' => 'Show All Label',
            'sort_label' => 'Sort Dropdown Label',
        ],
        'category_hero' => [
            'breadcrumb_home' => 'Breadcrumb Home Label',
            'breadcrumb_products' => 'Breadcrumb Products Label',
        ],
        'product_hero' => [
            'breadcrumb_home' => 'Breadcrumb Home Label',
            'breadcrumb_products' => 'Breadcrumb Products Label',
        ],
        'product_main' => [
            'whatsapp_number' => 'WhatsApp Enquiry Number (with country code)',
        ],
        'dealer_hero' => [
            'breadcrumb_home' => 'Breadcrumb Home Label',
        ],
        'dealer_directory' => [
            'city_label' => 'City Selector Label',
            'empty_text' => 'Empty Selection Message',
            'reset_text' => 'Reset Button Label',
        ],
        'catalogue_hero' => [
            'breadcrumb_home' => 'Breadcrumb Home Label',
        ],
        'contact_info_cards' => [
            'phone_label' => 'Phone Card Title',
            'phone' => 'Phone Number (Display)',
            'phone_href' => 'Phone Link (digits/tel)',
            'email_label' => 'Email Card Title',
            'email' => 'Support Email',
            'address_label' => 'Address Card Title',
            'address' => 'Factory / Showroom Address',
            'map_url' => 'Google Maps URL',
            'hours_label' => 'Business Hours Title',
            'hours' => 'Business Hours Text',
        ],
        'global_header' => [
            'product_label' => 'Products Menu Label',
            'all_products_label' => 'All Products Dropdown Label',
        ],
        'global_search_popup' => [
            'search_placeholder' => 'Search Input Placeholder',
            'popular_heading' => 'Popular Categories Heading',
            'quote_title' => 'Quote Prompt Title',
        ],
        'global_footer' => [
            'contact_heading' => 'Contact Column Heading',
            'useful_heading' => 'Useful Links Heading',
            'category_heading' => 'Categories Column Heading',
            'newsletter_heading' => 'Newsletter Heading',
            'newsletter_subtitle' => 'Newsletter Subtitle',
            'newsletter_placeholder' => 'Email Input Placeholder',
            'newsletter_button' => 'Newsletter Submit Button',
            'map_url' => 'Footer Map Link URL',
        ],
    ];
    $activeSettingsFields = $settingsSchema[$section->section_key] ?? [];
    foreach ($settings as $sk => $sv) {
        if (!isset($activeSettingsFields[$sk]) && is_scalar($sv)) {
            $activeSettingsFields[$sk] = ucwords(str_replace('_', ' ', $sk));
        }
    }

    $editorCfg = \App\Services\CmsService::sectionEditorConfig($section->section_key);
    $contentCfg = $editorCfg['content'] ?? [];
    $mediaCfg = $editorCfg['media'] ?? [];
    $showAltField = !empty($editorCfg['image_alt']) && (!empty($mediaCfg['image']) || !empty($mediaCfg['secondary_image']));
    $iconSets = $editorCfg['icons'] ?? [];

    $relatedNotice = match ($section->section_key) {
        'hero_banner' => ['text' => 'Manage sliding hero banners & videos directly in Home Banners.', 'url' => route('admin.banners.index'), 'btn' => 'Manage Home Banners'],
        'signature_collection' => ['text' => 'Manage Signature Collection banners or add extra showcases in Signature Collection.', 'url' => route('admin.signature-collections.index'), 'btn' => 'Manage Signature Collection'],
        'testimonials' => ['text' => 'Add, edit, feature, or reorder individual customer reviews in Customer Reviews.', 'url' => route('admin.cms.testimonials.index'), 'btn' => 'Manage Customer Reviews'],
        'catalogue_grid' => ['text' => 'Manage downloadable PDF catalogues, titles, and covers in Catalogues.', 'url' => route('admin.catalogues.index'), 'btn' => 'Manage Catalogues'],
        'dealer_directory' => ['text' => 'Manage authorized dealer locations, cities, and contacts in Dealers.', 'url' => route('admin.dealers.index'), 'btn' => 'Manage Dealers'],
        default => null,
    };
@endphp

<!-- Top Navigation & Actions -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('admin.cms.pages.show', $page) }}" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to {{ $page->name }}
        </a>
        <code class="px-2 py-1 rounded bg-white border small">{{ $page->slug }} / {{ $section->section_key }}</code>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button" id="btnLivePreviewTop" class="btn btn-sm btn-outline-dark">
            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Preview
        </button>

        <form action="{{ route('admin.cms.pages.sections.toggle', [$page, $section]) }}" method="post" class="d-inline">
            @csrf
            @method('PATCH')
            @if($section->is_active)
                <button type="submit" class="btn btn-sm btn-outline-warning text-dark">
                    <i class="fa-solid fa-eye-slash me-1"></i> Disable Section
                </button>
            @else
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="fa-solid fa-eye me-1"></i> Enable Section
                </button>
            @endif
        </form>

        @if($page->public_url)
            <a href="{{ url($page->public_url) }}" target="_blank" class="btn btn-sm btn-jisa">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Page
            </a>
        @endif
    </div>
</div>

@if($relatedNotice)
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2 border-0 shadow-sm mb-3" style="background:#FFF3E2;border-left:4px solid #F07800 !important;">
        <div class="small"><i class="fa-solid fa-circle-info text-warning me-2"></i>{{ $relatedNotice['text'] }}</div>
        <a href="{{ $relatedNotice['url'] }}" class="btn btn-sm btn-jisa">{{ $relatedNotice['btn'] }}</a>
    </div>
@endif

<!-- Saved Section Preview -->
<div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-bold text-uppercase text-muted" style="letter-spacing:.06em;"><i class="fa-solid fa-desktop text-warning me-1"></i> Section Preview</span>
            <span class="small text-muted">Click <strong>Preview</strong> to render unsaved edits before saving</span>
        </div>
        <div id="liveSectionPreviewContainer">
            @include('admin.cms.pages.partials.section_preview', ['page' => $page, 'section' => $section])
        </div>
    </div>
</div>

<!-- Independent Section Edit Form -->
<form id="sectionEditForm" action="{{ route('admin.cms.pages.sections.update', [$page, $section]) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- 1. Content & Text Fields -->
    <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>Section Content &amp; Visibility</h6>
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="sectionIsActive" name="is_active" value="1" {{ old('is_active', $section->is_active) ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold" for="sectionIsActive">Published / Visible on Site</label>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="{{ isset($contentCfg['eyebrow']) ? 'col-md-5' : 'col-md-9' }}">
                    <label class="form-label fw-semibold small">Section Admin Label <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $section->name) }}" required>
                </div>
                @if(isset($contentCfg['eyebrow']))
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">{{ $contentCfg['eyebrow'] }}</label>
                        <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $section->eyebrow) }}" placeholder="Optional top label">
                    </div>
                @endif
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Display Order</label>
                    <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $section->sort_order) }}">
                </div>

                @if(isset($contentCfg['title']))
                    <div class="{{ isset($contentCfg['subtitle']) ? 'col-md-6' : 'col-12' }}">
                        <label class="form-label fw-semibold small">{{ $contentCfg['title'] }}</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $section->title) }}" placeholder="Main section heading">
                    </div>
                @endif
                @if(isset($contentCfg['subtitle']))
                    <div class="{{ isset($contentCfg['title']) ? 'col-md-6' : 'col-12' }}">
                        <label class="form-label fw-semibold small">{{ $contentCfg['subtitle'] }}</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $section->subtitle) }}" placeholder="Secondary heading / tagline">
                    </div>
                @endif

                @if(isset($contentCfg['description']))
                    <div class="col-12">
                        <label class="form-label fw-semibold small">{{ $contentCfg['description'] }}</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Section body text...">{{ old('description', $section->description) }}</textarea>
                    </div>
                @endif

                @if(isset($contentCfg['button_text']))
                    <div class="{{ isset($contentCfg['button_url']) ? 'col-md-6' : 'col-md-6' }}">
                        <label class="form-label fw-semibold small">{{ $contentCfg['button_text'] }}</label>
                        <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $section->button_text) }}" placeholder="e.g. Explore Collection">
                    </div>
                @endif
                @if(isset($contentCfg['button_url']))
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">{{ $contentCfg['button_url'] }}</label>
                        <input type="text" name="button_url" class="form-control" value="{{ old('button_url', $section->button_url) }}" placeholder="e.g. /products">
                    </div>
                @endif
                @if(isset($contentCfg['secondary_button_text']))
                    <div class="{{ isset($contentCfg['secondary_button_url']) ? 'col-md-6' : 'col-md-6' }}">
                        <label class="form-label fw-semibold small">{{ $contentCfg['secondary_button_text'] }}</label>
                        <input type="text" name="secondary_button_text" class="form-control" value="{{ old('secondary_button_text', $section->secondary_button_text) }}" placeholder="Secondary button label">
                    </div>
                @endif
                @if(isset($contentCfg['secondary_button_url']))
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">{{ $contentCfg['secondary_button_url'] }}</label>
                        <input type="text" name="secondary_button_url" class="form-control" value="{{ old('secondary_button_url', $section->secondary_button_url) }}" placeholder="e.g. /contact">
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 2. Media & Responsive Assets (Only shown for sections that actually use section media) -->
    @if(!empty($mediaCfg))
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i>Section Images{{ isset($mediaCfg['video']) ? ' & Video' : '' }}</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    @if(isset($mediaCfg['image']))
                        <div class="{{ count($mediaCfg) === 1 ? 'col-12' : 'col-md-6' }}">
                            <div class="border rounded-3 p-3 bg-white h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold small mb-0">{{ $mediaCfg['image']['label'] }}</label>
                                    <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'input_image_path', previewId:'prev_image_path', altId:'input_image_alt', type:'image' })">
                                        <i class="fa-solid fa-photo-film me-1"></i> Media Library
                                    </button>
                                </div>
                                <div class="small text-muted mb-2">Recommended: {{ $mediaCfg['image']['recommended'] }}</div>
                                <div class="mb-2 text-center bg-light rounded p-2" style="min-height:110px;display:flex;align-items:center;justify-content:center;">
                                    <img id="prev_image_path" src="{{ $assetUrl($section->image_path) ?? '' }}" class="img-fluid rounded {{ $section->image_path ? '' : 'd-none' }}" style="max-height:120px;object-fit:contain;">
                                    @if(!$section->image_path)
                                        <span class="small text-muted">No image selected</span>
                                    @endif
                                </div>
                                <input type="text" id="input_image_path" name="image_path" class="form-control form-control-sm mb-2" value="{{ old('image_path', $section->image_path) }}" placeholder="assets/images/... or pick from library">
                                <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.svg" class="form-control form-control-sm mb-2" onchange="previewLocalFile(this, 'prev_image_path')">
                                @if($section->image_path)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImageChk">
                                        <label class="form-check-label small text-danger" for="removeImageChk">Remove current image</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(isset($mediaCfg['mobile_image']))
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 bg-white h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold small mb-0">{{ $mediaCfg['mobile_image']['label'] }}</label>
                                    <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'input_mobile_image_path', previewId:'prev_mobile_image_path', type:'image' })">
                                        <i class="fa-solid fa-photo-film me-1"></i> Media Library
                                    </button>
                                </div>
                                <div class="small text-muted mb-2">Recommended: {{ $mediaCfg['mobile_image']['recommended'] }}</div>
                                <div class="mb-2 text-center bg-light rounded p-2" style="min-height:110px;display:flex;align-items:center;justify-content:center;">
                                    <img id="prev_mobile_image_path" src="{{ $assetUrl($section->mobile_image_path) ?? '' }}" class="img-fluid rounded {{ $section->mobile_image_path ? '' : 'd-none' }}" style="max-height:120px;object-fit:contain;">
                                    @if(!$section->mobile_image_path)
                                        <span class="small text-muted">Falls back to Desktop Image on mobile</span>
                                    @endif
                                </div>
                                <input type="text" id="input_mobile_image_path" name="mobile_image_path" class="form-control form-control-sm mb-2" value="{{ old('mobile_image_path', $section->mobile_image_path) }}" placeholder="Optional mobile-specific image path">
                                <input type="file" name="mobile_image_file" accept=".jpg,.jpeg,.png,.webp,.svg" class="form-control form-control-sm mb-2" onchange="previewLocalFile(this, 'prev_mobile_image_path')">
                                @if($section->mobile_image_path)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_mobile_image" value="1" id="removeMobileImageChk">
                                        <label class="form-check-label small text-danger" for="removeMobileImageChk">Remove mobile image</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(isset($mediaCfg['secondary_image']))
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 bg-white h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold small mb-0">{{ $mediaCfg['secondary_image']['label'] }}</label>
                                    <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'input_secondary_image_path', previewId:'prev_secondary_image_path', type:'image' })">
                                        <i class="fa-solid fa-photo-film me-1"></i> Media Library
                                    </button>
                                </div>
                                <div class="small text-muted mb-2">Recommended: {{ $mediaCfg['secondary_image']['recommended'] }}</div>
                                <div class="mb-2 text-center bg-light rounded p-2" style="min-height:110px;display:flex;align-items:center;justify-content:center;">
                                    <img id="prev_secondary_image_path" src="{{ $assetUrl($section->secondary_image_path) ?? '' }}" class="img-fluid rounded {{ $section->secondary_image_path ? '' : 'd-none' }}" style="max-height:110px;object-fit:contain;">
                                    @if(!$section->secondary_image_path)
                                        <span class="small text-muted">No secondary image set</span>
                                    @endif
                                </div>
                                <input type="text" id="input_secondary_image_path" name="secondary_image_path" class="form-control form-control-sm mb-2" value="{{ old('secondary_image_path', $section->secondary_image_path) }}" placeholder="Secondary image path">
                                <input type="file" name="secondary_image_file" accept=".jpg,.jpeg,.png,.webp,.svg" class="form-control form-control-sm mb-2" onchange="previewLocalFile(this, 'prev_secondary_image_path')">
                                @if($section->secondary_image_path)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_secondary_image" value="1" id="removeSecondaryImageChk">
                                        <label class="form-check-label small text-danger" for="removeSecondaryImageChk">Remove secondary image</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(isset($mediaCfg['video']))
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 bg-white h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold small mb-0">{{ $mediaCfg['video']['label'] }}</label>
                                    <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'input_video_path', previewId:'prev_video_path', type:'video' })">
                                        <i class="fa-solid fa-video me-1"></i> Media Library
                                    </button>
                                </div>
                                <div class="small text-muted mb-2">{{ $mediaCfg['video']['recommended'] }}</div>
                                <div class="mb-2 text-center bg-light rounded p-2" style="min-height:80px;display:flex;align-items:center;justify-content:center;">
                                    <video id="prev_video_path" src="{{ $assetUrl($section->video_path) ?? '' }}" controls muted class="{{ $section->video_path ? '' : 'd-none' }}" style="max-height:95px;max-width:100%;border-radius:6px;"></video>
                                    @if(!$section->video_path)
                                        <span class="small text-muted">No video set</span>
                                    @endif
                                </div>
                                <input type="text" id="input_video_path" name="video_path" class="form-control form-control-sm mb-2" value="{{ old('video_path', $section->video_path) }}" placeholder="Video file path (MP4/WEBM/OGG)">
                                <input type="file" name="video_file" accept=".mp4,.webm,.ogg,video/mp4,video/webm,video/ogg" class="form-control form-control-sm mb-2">
                                @if($section->video_path)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_video" value="1" id="removeVideoChk">
                                        <label class="form-check-label small text-danger" for="removeVideoChk">Remove current video</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($showAltField)
                        <div class="col-12">
                            <label class="form-label fw-bold small mb-1">Image Alt Text (SEO &amp; Accessibility, optional)</label>
                            <input type="text" id="input_image_alt" name="image_alt" class="form-control form-control-sm" value="{{ old('image_alt', $section->image_alt) }}" placeholder="Describe the image for SEO & screen readers">
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- 3. Section-Specific Options -->
    @if(!empty($activeSettingsFields))
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-sliders text-warning me-2"></i>Section Specific Settings &amp; Labels</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    @foreach($activeSettingsFields as $sKey => $sLabel)
                        @if($sKey === 'address')
                            <div class="col-12">
                                <label class="form-label small fw-semibold">{{ $sLabel }}</label>
                                <textarea name="sec_settings[{{ $sKey }}]" rows="3" class="form-control">{{ old('sec_settings.' . $sKey, $settings[$sKey] ?? '') }}</textarea>
                            </div>
                        @else
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">{{ $sLabel }}</label>
                                <input type="text" name="sec_settings[{{ $sKey }}]" class="form-control" value="{{ old('sec_settings.' . $sKey, $settings[$sKey] ?? '') }}">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- 4. Repeatable Items Editors -->
    @if($section->section_key === 'discover_collection')
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i>Discover Collection Slides</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addSlideRow()"><i class="fa-solid fa-plus me-1"></i> Add Slide</button>
            </div>
            <div class="card-body p-4" id="discoverSlidesContainer">
                @foreach($items as $idx => $slide)
                    <div class="border rounded-3 p-3 bg-white mb-3 repeat-row" data-idx="{{ $idx }}">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-2 text-center">
                                <span class="badge bg-light text-dark border mb-1 d-inline-block">Slide #{{ $idx + 1 }}</span><br>
                                <img id="slide_prev_{{ $idx }}" src="{{ $assetUrl($slide['image'] ?? null) ?? '' }}" class="img-fluid rounded border {{ !empty($slide['image']) ? '' : 'd-none' }}" style="max-height:70px;object-fit:cover;">
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-semibold">Image Path or Upload New Photo</label>
                                <div class="input-group input-group-sm mb-1">
                                    <input type="text" id="slide_img_{{ $idx }}" name="slide_image_existing[{{ $idx }}]" class="form-control" value="{{ $slide['image'] ?? '' }}">
                                    <button type="button" class="btn btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'slide_img_{{ $idx }}', previewId:'slide_prev_{{ $idx }}', type:'image' })">Pick</button>
                                </div>
                                <input type="file" name="slide_image_files[{{ $idx }}]" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" onchange="previewLocalFile(this, 'slide_prev_{{ $idx }}')">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-semibold">Alt Text</label>
                                <input type="text" name="slide_alt[{{ $idx }}]" class="form-control form-control-sm" value="{{ $slide['alt'] ?? 'Jisa Decor Collection' }}" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small fw-semibold">Focus Position</label>
                                <input type="text" name="slide_position[{{ $idx }}]" class="form-control form-control-sm" value="{{ $slide['position'] ?? 'center center' }}">
                                <div class="form-check mt-1">
                                    <input type="hidden" name="slide_active[{{ $idx }}]" value="0">
                                    <input class="form-check-input" type="checkbox" name="slide_active[{{ $idx }}]" value="1" {{ ($slide['is_active'] ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif($section->section_key === 'explore_categories')
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-layer-group text-warning me-2"></i>Category Spotlight Cards</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addExploreCatRow()"><i class="fa-solid fa-plus me-1"></i> Add Category Card</button>
            </div>
            <div class="card-body p-4" id="exploreCatsContainer">
                @foreach($items as $idx => $card)
                    <div class="border rounded-3 p-3 bg-white mb-3 repeat-row" data-idx="{{ $idx }}">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-2 text-center">
                                <img id="cat_prev_{{ $idx }}" src="{{ $assetUrl($card['image'] ?? null) ?? '' }}" class="img-fluid rounded border {{ !empty($card['image']) ? '' : 'd-none' }}" style="max-height:70px;object-fit:cover;">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-semibold">Card Title</label>
                                <input type="text" name="cat_title[{{ $idx }}]" class="form-control form-control-sm mb-1" value="{{ $card['title'] ?? '' }}" required>
                                <label class="small fw-semibold">Category Slug</label>
                                <input type="text" name="cat_slug[{{ $idx }}]" class="form-control form-control-sm" value="{{ $card['slug'] ?? '' }}" list="catSlugsList" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-semibold">Card Image</label>
                                <div class="input-group input-group-sm mb-1">
                                    <input type="text" id="cat_img_{{ $idx }}" name="cat_image_existing[{{ $idx }}]" class="form-control" value="{{ $card['image'] ?? '' }}">
                                    <button type="button" class="btn btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'cat_img_{{ $idx }}', previewId:'cat_prev_{{ $idx }}', type:'image' })">Pick</button>
                                </div>
                                <input type="file" name="cat_image_files[{{ $idx }}]" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" onchange="previewLocalFile(this, 'cat_prev_{{ $idx }}')">
                            </div>
                            <div class="col-md-2">
                                <label class="small fw-semibold">Alt Text</label>
                                <input type="text" name="cat_alt[{{ $idx }}]" class="form-control form-control-sm mb-1" value="{{ $card['alt'] ?? ($card['title'] ?? '') }}">
                                <div class="form-check">
                                    <input type="hidden" name="cat_active[{{ $idx }}]" value="0">
                                    <input class="form-check-input" type="checkbox" name="cat_active[{{ $idx }}]" value="1" {{ ($card['is_active'] ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                @endforeach
                <datalist id="catSlugsList">
                    @foreach($categories as $c)
                        <option value="{{ $c->slug }}">{{ $c->name }}</option>
                    @endforeach
                </datalist>
            </div>
        </div>
    @elseif($section->section_key === 'about_jisa')
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-chart-simple text-warning me-2"></i>About Counters &amp; Feature Strip</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addStripRow()"><i class="fa-solid fa-plus me-1"></i> Add Strip Item</button>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="small fw-semibold">Stat 1 Number</label>
                        <input type="text" name="staff_count" class="form-control" value="{{ $items['staff_count'] ?? '150+' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-semibold">Stat 1 Label</label>
                        <input type="text" name="staff_label" class="form-control" value="{{ $items['staff_label'] ?? 'Staff Members' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-semibold">Stat 2 Number</label>
                        <input type="text" name="experience_count" class="form-control" value="{{ $items['experience_count'] ?? '21+' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-semibold">Stat 2 Label</label>
                        <input type="text" name="experience_label" class="form-control" value="{{ $items['experience_label'] ?? 'Years Experience' }}">
                    </div>
                </div>
                <div id="stripContainer">
                    @foreach(($items['strip'] ?? []) as $idx => $st)
                        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-2">
                                    <input type="text" name="strip_num[{{ $idx }}]" class="form-control form-control-sm" value="{{ $st['num'] ?? '' }}" placeholder="01">
                                </div>
                                <div class="col-md-3">
                                    @php $stripIconOpts = $iconSets['about_jisa_strip'] ?? []; @endphp
                                    <select name="strip_icon[{{ $idx }}]" class="form-select form-select-sm">
                                        @foreach($stripIconOpts as $ik => $il)
                                            <option value="{{ $ik }}" {{ ($st['icon'] ?? 'factory') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="strip_title[{{ $idx }}]" class="form-control form-control-sm" value="{{ $st['title'] ?? '' }}" placeholder="Strip title">
                                </div>
                                <div class="col-md-1">
                                    <input type="hidden" name="strip_active[{{ $idx }}]" value="0">
                                    <input class="form-check-input" type="checkbox" name="strip_active[{{ $idx }}]" value="1" {{ ($st['is_active'] ?? true) ? 'checked' : '' }} title="Active">
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @elseif(in_array($section->section_key, ['why_choose_us', 'download_catalogue', 'about_mvv', 'product_main', 'enquiry_benefits'], true))
        @php
            $prefix = match ($section->section_key) {
                'why_choose_us' => 'feat',
                'download_catalogue' => 'cat_feat',
                'about_mvv' => 'mvv',
                'product_main' => 'badge',
                'enquiry_benefits' => 'benefit',
            };
            $hasDesc = in_array($section->section_key, ['why_choose_us', 'about_mvv', 'enquiry_benefits'], true);
            $cardIconOpts = $iconSets[$section->section_key] ?? [];
        @endphp
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-list-check text-warning me-2"></i>Section Feature / Highlight Cards</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addCardRow('{{ $prefix }}', {{ $hasDesc ? 'true' : 'false' }})"><i class="fa-solid fa-plus me-1"></i> Add Item</button>
            </div>
            <div class="card-body p-4" id="cardsContainer">
                @foreach($items as $idx => $row)
                    <div class="border rounded-3 p-3 bg-white mb-2 repeat-row">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-3">
                                <label class="small fw-semibold">Icon</label>
                                @if(!empty($cardIconOpts))
                                    <select name="{{ $prefix }}_icon[{{ $idx }}]" class="form-select form-select-sm">
                                        @foreach($cardIconOpts as $ik => $il)
                                            <option value="{{ $ik }}" {{ ($row['icon'] ?? '') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" name="{{ $prefix }}_icon[{{ $idx }}]" class="form-control form-control-sm" value="{{ $row['icon'] ?? 'default' }}">
                                @endif
                            </div>
                            <div class="{{ $hasDesc ? 'col-md-3' : 'col-md-7' }}">
                                <label class="small fw-semibold">Title</label>
                                <input type="text" name="{{ $prefix }}_title[{{ $idx }}]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}">
                            </div>
                            @if($hasDesc)
                                <div class="col-md-4">
                                    <label class="small fw-semibold">Description</label>
                                    <input type="text" name="{{ $prefix }}_desc[{{ $idx }}]" class="form-control form-control-sm" value="{{ $row['description'] ?? '' }}">
                                </div>
                            @endif
                            <div class="col-md-1 pt-3">
                                <input type="hidden" name="{{ $prefix }}_active[{{ $idx }}]" value="0">
                                <input class="form-check-input" type="checkbox" name="{{ $prefix }}_active[{{ $idx }}]" value="1" {{ ($row['is_active'] ?? true) ? 'checked' : '' }} title="Active">
                            </div>
                            <div class="col-md-1 pt-3 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif($section->section_key === 'global_header')
        <div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:16px 16px 0 0;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-bars text-warning me-2"></i>Header Navigation Links</h6>
                <button type="button" class="btn btn-sm btn-jisa" onclick="addLinkRow('nav', 'navLinksContainer')"><i class="fa-solid fa-plus me-1"></i> Add Nav Link</button>
            </div>
            <div class="card-body p-4" id="navLinksContainer">
                @foreach($items as $idx => $lnk)
                    <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4"><input type="text" name="nav_label[{{ $idx }}]" class="form-control form-control-sm" value="{{ $lnk['label'] ?? '' }}" placeholder="Label"></div>
                            <div class="col-md-6"><input type="text" name="nav_url[{{ $idx }}]" class="form-control form-control-sm" value="{{ $lnk['url'] ?? '' }}" placeholder="/path"></div>
                            <div class="col-md-1">
                                <input type="hidden" name="nav_active[{{ $idx }}]" value="0">
                                <input class="form-check-input" type="checkbox" name="nav_active[{{ $idx }}]" value="1" {{ ($lnk['is_active'] ?? true) ? 'checked' : '' }}>
                            </div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif($section->section_key === 'global_footer')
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
                    @foreach(($items['useful_links'] ?? []) as $idx => $lnk)
                        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-4"><input type="text" name="useful_label[{{ $idx }}]" class="form-control form-control-sm" value="{{ $lnk['label'] ?? '' }}"></div>
                                <div class="col-md-6"><input type="text" name="useful_url[{{ $idx }}]" class="form-control form-control-sm" value="{{ $lnk['url'] ?? '' }}"></div>
                                <div class="col-md-1"><input type="hidden" name="useful_active[{{ $idx }}]" value="0"><input class="form-check-input" type="checkbox" name="useful_active[{{ $idx }}]" value="1" {{ ($lnk['is_active'] ?? true) ? 'checked' : '' }}></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="small">Category Links</strong>
                    <button type="button" class="btn btn-xs btn-outline-dark" onclick="addLinkRow('category', 'categoryLinksContainer')">+ Add Category Link</button>
                </div>
                <div id="categoryLinksContainer" class="mb-4">
                    @foreach(($items['category_links'] ?? []) as $idx => $lnk)
                        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-4"><input type="text" name="category_label[{{ $idx }}]" class="form-control form-control-sm" value="{{ $lnk['label'] ?? '' }}"></div>
                                <div class="col-md-6"><input type="text" name="category_url[{{ $idx }}]" class="form-control form-control-sm" value="{{ $lnk['url'] ?? '' }}"></div>
                                <div class="col-md-1"><input type="hidden" name="category_active[{{ $idx }}]" value="0"><input class="form-check-input" type="checkbox" name="category_active[{{ $idx }}]" value="1" {{ ($lnk['is_active'] ?? true) ? 'checked' : '' }}></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="small">Social Media Links</strong>
                    <button type="button" class="btn btn-xs btn-outline-dark" onclick="addSocialRow()">+ Add Social Link</button>
                </div>
                <div id="socialLinksContainer">
                    @foreach(($items['social_links'] ?? []) as $idx => $soc)
                        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-3"><input type="text" name="social_platform[{{ $idx }}]" class="form-control form-control-sm" value="{{ $soc['platform'] ?? 'globe' }}" placeholder="facebook/instagram/linkedin"></div>
                                <div class="col-md-3"><input type="text" name="social_label[{{ $idx }}]" class="form-control form-control-sm" value="{{ $soc['label'] ?? '' }}" placeholder="Aria label"></div>
                                <div class="col-md-4"><input type="text" name="social_url[{{ $idx }}]" class="form-control form-control-sm" value="{{ $soc['url'] ?? '' }}" placeholder="https://..."></div>
                                <div class="col-md-1"><input type="hidden" name="social_active[{{ $idx }}]" value="0"><input class="form-check-input" type="checkbox" name="social_active[{{ $idx }}]" value="1" {{ ($soc['is_active'] ?? true) ? 'checked' : '' }}></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-trash"></i></button></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Action Bar -->
    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-jisa px-4 py-2 fw-semibold">
            <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
        </button>
        <button type="button" id="btnLivePreviewBottom" class="btn btn-outline-dark px-4 py-2">
            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Preview Changes
        </button>
        <a href="{{ route('admin.cms.pages.show', $page) }}" class="btn btn-outline-secondary px-4 py-2">
            <i class="fa-solid fa-xmark me-1"></i> Cancel
        </a>
    </div>
</form>

<!-- Preview Modal -->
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

@include('admin.cms.partials.media_picker_modal')

@push('scripts')
<script>
let rowCounter = 500;

function previewLocalFile(input, imgId) {
    const img = document.getElementById(imgId);
    if (!img || !input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        img.src = e.target.result;
        img.classList.remove('d-none');
    };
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
    const stripOpts = @json($iconSets['about_jisa_strip'] ?? []);
    const optsHtml = Object.entries(stripOpts).map(([k, v]) => `<option value="${k}">${v}</option>`).join('');
    document.getElementById('stripContainer')?.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-2 bg-white mb-2 repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-2"><input type="text" name="strip_num[${i}]" class="form-control form-control-sm" placeholder="05"></div>
                <div class="col-md-3"><select name="strip_icon[${i}]" class="form-select form-select-sm">${optsHtml}</select></div>
                <div class="col-md-5"><input type="text" name="strip_title[${i}]" class="form-control form-control-sm" placeholder="Title"></div>
                <div class="col-md-1"><input type="hidden" name="strip_active[${i}]" value="0"><input class="form-check-input" type="checkbox" name="strip_active[${i}]" value="1" checked></div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
        </div>`);
}

function addCardRow(prefix, hasDesc) {
    const i = ++rowCounter;
    const cardIconOpts = @json($iconSets[$section->section_key] ?? []);
    const hasIcons = Object.keys(cardIconOpts).length > 0;
    const iconHtml = hasIcons
        ? `<select name="${prefix}_icon[${i}]" class="form-select form-select-sm">${Object.entries(cardIconOpts).map(([k, v]) => `<option value="${k}">${v}</option>`).join('')}</select>`
        : `<input type="text" name="${prefix}_icon[${i}]" class="form-control form-control-sm" value="default">`;
    const descCol = hasDesc ? `<div class="col-md-4"><label class="small fw-semibold">Description</label><input type="text" name="${prefix}_desc[${i}]" class="form-control form-control-sm"></div>` : '';
    const titleClass = hasDesc ? 'col-md-3' : 'col-md-7';
    document.getElementById('cardsContainer')?.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-3 bg-white mb-2 repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-3"><label class="small fw-semibold">Icon</label>${iconHtml}</div>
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
    ['name', 'eyebrow', 'title', 'subtitle', 'description', 'button_text', 'button_url', 'secondary_button_text', 'secondary_button_url', 'image_path', 'mobile_image_path', 'secondary_image_path', 'video_path', 'image_alt'].forEach(f => {
        const el = form.querySelector(`[name="${f}"]`);
        if (el) fd.append(f, el.value);
    });

    try {
        const res = await fetch(@json(route('admin.cms.pages.sections.preview', [$page, $section])), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: fd
        });
        const data = await res.json();
        bodyEl.innerHTML = data.html || '<div class="alert alert-danger">Preview unavailable.</div>';
        document.getElementById('liveSectionPreviewContainer').innerHTML = data.html || document.getElementById('liveSectionPreviewContainer').innerHTML;
    } catch (err) {
        bodyEl.innerHTML = '<div class="alert alert-danger">Failed to load preview.</div>';
    }
}

document.getElementById('btnLivePreviewTop')?.addEventListener('click', triggerLivePreview);
document.getElementById('btnLivePreviewBottom')?.addEventListener('click', triggerLivePreview);
</script>
@endpush
@endsection
