@extends('admin.layouts.app')

@section('title', 'Edit Section: ' . $section->name)
@section('page_title', 'Edit Home Section: ' . $section->name)

@section('content')
<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.cms.home-sections.update', $section) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Section Admin Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $section->name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Section Key</label>
                    <input type="text" class="form-control bg-light" value="{{ $section->section_key }}" disabled>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $section->sort_order ?? 0) }}">
                </div>
                <div class="col-md-2 d-flex align-items-end pb-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="sec_is_active" value="1" {{ old('is_active', $section->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="sec_is_active">Enabled</label>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Eyebrow / Tagline</label>
                    <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $section->eyebrow) }}" placeholder="e.g. 01 — EXPLORE BY CATEGORY">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Main Title / Heading</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $section->title) }}" placeholder="Section heading">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $section->subtitle) }}" placeholder="Optional subtitle">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Description / Paragraphs</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Use new lines for separate paragraphs where applicable...">{{ old('description', $section->description) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Button Text (optional)</label>
                    <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $section->button_text) }}" placeholder="e.g. Learn More">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Button URL (optional)</label>
                    <input type="text" name="button_url" class="form-control" value="{{ old('button_url', $section->button_url) }}" placeholder="e.g. /products">
                </div>
            </div>

            @if(in_array($section->section_key, ['signature_collection', 'about_jisa', 'why_choose_us', 'download_catalogue'], true))
                <div class="border rounded-3 p-3 bg-white mb-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-image text-warning me-2"></i>Section Images</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                {{ $section->section_key === 'download_catalogue' ? 'Front Booklet Cover Image' : ($section->section_key === 'about_jisa' ? 'Factory / Primary Image' : 'Primary Image') }}
                            </label>
                            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            @if($section->image_path)
                                <div class="mt-2 d-flex align-items-center gap-3">
                                    <img src="{{ asset($section->image_path) }}" alt="" style="height:56px;width:96px;object-fit:cover;border-radius:8px;border:1px solid #EBDCCB;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                        <label class="form-check-label small text-danger" for="remove_image">Remove image</label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if(in_array($section->section_key, ['about_jisa', 'download_catalogue'], true))
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    {{ $section->section_key === 'download_catalogue' ? 'Back Booklet Cover Image' : 'Secondary Image (Bedroom Photo)' }}
                                </label>
                                <input type="file" name="secondary_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                @if($section->secondary_image_path)
                                    <div class="mt-2 d-flex align-items-center gap-3">
                                        <img src="{{ asset($section->secondary_image_path) }}" alt="" style="height:56px;width:96px;object-fit:cover;border-radius:8px;border:1px solid #EBDCCB;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_secondary_image" id="remove_secondary_image" value="1">
                                            <label class="form-check-label small text-danger" for="remove_secondary_image">Remove secondary image</label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Section-Specific Repeatable Item Editors --}}
            @if($section->section_key === 'hero_banner')
                <div class="alert alert-info small mb-4">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Hero slides (images, videos &amp; order) are managed in <a href="{{ route('admin.banners.index') }}" class="fw-bold">Home Banners</a>.
                </div>
            @endif

            @if($section->section_key === 'testimonials')
                <div class="alert alert-info small mb-4">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Individual customer testimonial quotes are managed in <a href="{{ route('admin.cms.testimonials.index') }}" class="fw-bold">Testimonials CMS</a>.
                </div>
            @endif

            @if($section->section_key === 'discover_collection')
                <div class="border rounded-3 p-3 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i>Discover Collection Slides</h6>
                        <button type="button" class="btn btn-sm btn-jisa" onclick="addDiscoverSlide()">+ Add Slide</button>
                    </div>
                    <div id="discoverSlidesWrap">
                        @foreach($section->items ?? [] as $slide)
                            <div class="border rounded-3 p-3 mb-2 bg-light repeat-row">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-2">
                                        @if(!empty($slide['image']))
                                            <img src="{{ asset($slide['image']) }}" alt="" style="height:54px;width:100%;object-fit:cover;border-radius:6px;">
                                        @endif
                                        <input type="hidden" name="slide_image_existing[]" value="{{ $slide['image'] ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-1">Replace Image</label>
                                        <input type="file" name="slide_image_files[]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-1">Alt Text</label>
                                        <input type="text" name="slide_alt[]" class="form-control form-control-sm" value="{{ $slide['alt'] ?? '' }}" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1">Image Position</label>
                                        <input type="text" name="slide_position[]" class="form-control form-control-sm" value="{{ $slide['position'] ?? 'center center' }}">
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <div class="d-flex align-items-center justify-content-end gap-2 mt-3">
                                            <input type="hidden" name="slide_active[]" value="{{ ($slide['is_active'] ?? true) ? '1' : '0' }}">
                                            <input type="checkbox" class="form-check-input" {{ ($slide['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'" title="Active">
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)" title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)" title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($section->section_key === 'explore_categories')
                <div class="border rounded-3 p-3 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="fa-solid fa-layer-group text-warning me-2"></i>Explore Category Cards</h6>
                        <button type="button" class="btn btn-sm btn-jisa" onclick="addExploreCard()">+ Add Category Card</button>
                    </div>
                    <div id="exploreCardsWrap">
                        @foreach($section->items ?? [] as $card)
                            <div class="border rounded-3 p-3 mb-2 bg-light repeat-row">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-1">
                                        @if(!empty($card['image']))
                                            <img src="{{ asset($card['image']) }}" alt="" style="height:48px;width:100%;object-fit:cover;border-radius:6px;">
                                        @endif
                                        <input type="hidden" name="cat_image_existing[]" value="{{ $card['image'] ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1">Display Title</label>
                                        <input type="text" name="cat_title[]" class="form-control form-control-sm" value="{{ $card['title'] ?? '' }}" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1">Category Slug</label>
                                        <select name="cat_slug[]" class="form-select form-select-sm" required>
                                            @foreach($categories as $c)
                                                <option value="{{ $c->slug }}" {{ ($card['slug'] ?? '') === $c->slug ? 'selected' : '' }}>{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-1">Replace Image</label>
                                        <input type="file" name="cat_image_files[]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1">Alt / Position</label>
                                        <input type="text" name="cat_alt[]" class="form-control form-control-sm mb-1" value="{{ $card['alt'] ?? '' }}" placeholder="Alt text">
                                        <input type="text" name="cat_position[]" class="form-control form-control-sm" value="{{ $card['position'] ?? '' }}" placeholder="e.g. center 75%">
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <div class="d-flex align-items-center justify-content-end gap-1 mt-2">
                                            <input type="hidden" name="cat_active[]" value="{{ ($card['is_active'] ?? true) ? '1' : '0' }}">
                                            <input type="checkbox" class="form-check-input" {{ ($card['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'" title="Active">
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)" title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)" title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($section->section_key === 'about_jisa')
                @php $aboutItems = $section->items ?? []; @endphp
                <div class="border rounded-3 p-3 bg-white mb-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-chart-simple text-warning me-2"></i>Highlight Counters &amp; Statistics Strip</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Staff Counter Number</label>
                            <input type="text" name="staff_count" class="form-control form-control-sm" value="{{ $aboutItems['staff_count'] ?? '150+' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Staff Counter Label</label>
                            <input type="text" name="staff_label" class="form-control form-control-sm" value="{{ $aboutItems['staff_label'] ?? 'Staff Members' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Experience Counter Number</label>
                            <input type="text" name="experience_count" class="form-control form-control-sm" value="{{ $aboutItems['experience_count'] ?? '21+' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Experience Counter Label</label>
                            <input type="text" name="experience_label" class="form-control form-control-sm" value="{{ $aboutItems['experience_label'] ?? 'Years Experience' }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold small">Bottom Statistics Strip Items</span>
                        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addStripStat()">+ Add Stat</button>
                    </div>
                    <div id="aboutStripWrap">
                        @foreach($aboutItems['strip'] ?? [] as $st)
                            <div class="row g-2 mb-2 align-items-center repeat-row">
                                <div class="col-md-3">
                                    <select name="strip_icon[]" class="form-select form-select-sm">
                                        @foreach(['factory' => 'Factory', 'users' => 'Staff / Users', 'layers' => 'Series / Layers', 'handshake' => 'Handshake / Customers'] as $ik => $il)
                                            <option value="{{ $ik }}" {{ ($st['icon'] ?? 'factory') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="strip_num[]" class="form-control form-control-sm" value="{{ $st['num'] ?? '' }}" placeholder="Number (e.g. 150+)">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="strip_title[]" class="form-control form-control-sm" value="{{ $st['title'] ?? '' }}" placeholder="Title" required>
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <input type="hidden" name="strip_active[]" value="{{ ($st['is_active'] ?? true) ? '1' : '0' }}">
                                        <input type="checkbox" class="form-check-input" {{ ($st['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($section->section_key === 'why_choose_us')
                <div class="border rounded-3 p-3 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="fa-solid fa-star text-warning me-2"></i>Feature Cards</h6>
                        <button type="button" class="btn btn-sm btn-jisa" onclick="addWhyFeature()">+ Add Feature</button>
                    </div>
                    <div id="whyFeaturesWrap">
                        @foreach($section->items ?? [] as $feat)
                            <div class="row g-2 mb-2 align-items-center repeat-row">
                                <div class="col-md-2">
                                    <select name="feat_icon[]" class="form-select form-select-sm">
                                        @foreach(['award' => 'Award Medal', 'design' => 'Pencil & Ruler', 'layers' => 'Layers', 'badge' => 'Badge Check', 'handshake' => 'Handshake', 'headset' => 'Support Headset'] as $ik => $il)
                                            <option value="{{ $ik }}" {{ ($feat['icon'] ?? 'award') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="feat_title[]" class="form-control form-control-sm" value="{{ $feat['title'] ?? '' }}" placeholder="Feature title" required>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="feat_desc[]" class="form-control form-control-sm" value="{{ $feat['description'] ?? '' }}" placeholder="Short description">
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <input type="hidden" name="feat_active[]" value="{{ ($feat['is_active'] ?? true) ? '1' : '0' }}">
                                        <input type="checkbox" class="form-check-input" {{ ($feat['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($section->section_key === 'download_catalogue')
                <div class="border rounded-3 p-3 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="fa-solid fa-list-check text-warning me-2"></i>Catalogue Highlight Rows</h6>
                        <button type="button" class="btn btn-sm btn-jisa" onclick="addCatFeature()">+ Add Highlight</button>
                    </div>
                    <div id="catFeaturesWrap">
                        @foreach($section->items ?? [] as $cf)
                            <div class="row g-2 mb-2 align-items-center repeat-row">
                                <div class="col-md-3">
                                    <select name="cat_feat_icon[]" class="form-select form-select-sm">
                                        @foreach(['book' => 'Open Book', 'grid' => 'Grid Specs', 'pdf' => 'PDF Document'] as $ik => $il)
                                            <option value="{{ $ik }}" {{ ($cf['icon'] ?? 'book') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-7">
                                    <input type="text" name="cat_feat_title[]" class="form-control form-control-sm" value="{{ $cf['title'] ?? '' }}" placeholder="Highlight label" required>
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <input type="hidden" name="cat_feat_active[]" value="{{ ($cf['is_active'] ?? true) ? '1' : '0' }}">
                                        <input type="checkbox" class="form-check-input" {{ ($cf['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-jisa px-4">Save Section</button>
                <a href="{{ route('admin.cms.home-sections.index') }}" class="btn btn-outline-secondary">Back to Sections</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function moveRepeatRow(btn, dir) {
    const row = btn.closest('.repeat-row');
    if (!row || !row.parentElement) return;
    if (dir < 0 && row.previousElementSibling) {
        row.parentElement.insertBefore(row, row.previousElementSibling);
    } else if (dir > 0 && row.nextElementSibling) {
        row.parentElement.insertBefore(row.nextElementSibling, row);
    }
}

function addDiscoverSlide() {
    const wrap = document.getElementById('discoverSlidesWrap');
    if (!wrap) return;
    wrap.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-3 mb-2 bg-light repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-2"><span class="small text-muted">New Slide</span><input type="hidden" name="slide_image_existing[]" value=""></div>
                <div class="col-md-3"><label class="form-label small mb-1">Upload Image</label><input type="file" name="slide_image_files[]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" required></div>
                <div class="col-md-3"><label class="form-label small mb-1">Alt Text</label><input type="text" name="slide_alt[]" class="form-control form-control-sm" placeholder="Slide description" required></div>
                <div class="col-md-2"><label class="form-label small mb-1">Image Position</label><input type="text" name="slide_position[]" class="form-control form-control-sm" value="center center"></div>
                <div class="col-md-2 text-end">
                    <div class="d-flex align-items-center justify-content-end gap-2 mt-3">
                        <input type="hidden" name="slide_active[]" value="1">
                        <input type="checkbox" class="form-check-input" checked onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                </div>
            </div>
        </div>
    `);
}

function addExploreCard() {
    const wrap = document.getElementById('exploreCardsWrap');
    if (!wrap) return;
    const options = `@foreach($categories as $c)<option value="{{ $c->slug }}">{{ e($c->name) }}</option>@endforeach`;
    wrap.insertAdjacentHTML('beforeend', `
        <div class="border rounded-3 p-3 mb-2 bg-light repeat-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-1"><span class="small text-muted">New</span><input type="hidden" name="cat_image_existing[]" value=""></div>
                <div class="col-md-2"><label class="form-label small mb-1">Display Title</label><input type="text" name="cat_title[]" class="form-control form-control-sm" placeholder="e.g. SOFA" required></div>
                <div class="col-md-2"><label class="form-label small mb-1">Category Slug</label><select name="cat_slug[]" class="form-select form-select-sm" required>${options}</select></div>
                <div class="col-md-3"><label class="form-label small mb-1">Upload Image</label><input type="file" name="cat_image_files[]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp"></div>
                <div class="col-md-2"><label class="form-label small mb-1">Alt / Position</label><input type="text" name="cat_alt[]" class="form-control form-control-sm mb-1" placeholder="Alt text"><input type="text" name="cat_position[]" class="form-control form-control-sm" placeholder="Position"></div>
                <div class="col-md-2 text-end">
                    <div class="d-flex align-items-center justify-content-end gap-1 mt-2">
                        <input type="hidden" name="cat_active[]" value="1">
                        <input type="checkbox" class="form-check-input" checked onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                </div>
            </div>
        </div>
    `);
}

function addStripStat() {
    const wrap = document.getElementById('aboutStripWrap');
    if (!wrap) return;
    wrap.insertAdjacentHTML('beforeend', `
        <div class="row g-2 mb-2 align-items-center repeat-row">
            <div class="col-md-3">
                <select name="strip_icon[]" class="form-select form-select-sm">
                    <option value="factory">Factory</option>
                    <option value="users">Staff / Users</option>
                    <option value="layers">Series / Layers</option>
                    <option value="handshake">Handshake / Customers</option>
                </select>
            </div>
            <div class="col-md-2"><input type="text" name="strip_num[]" class="form-control form-control-sm" placeholder="Number"></div>
            <div class="col-md-5"><input type="text" name="strip_title[]" class="form-control form-control-sm" placeholder="Stat title" required></div>
            <div class="col-md-2 text-end">
                <div class="d-flex align-items-center justify-content-end gap-1">
                    <input type="hidden" name="strip_active[]" value="1">
                    <input type="checkbox" class="form-check-input" checked onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        </div>
    `);
}

function addWhyFeature() {
    const wrap = document.getElementById('whyFeaturesWrap');
    if (!wrap) return;
    wrap.insertAdjacentHTML('beforeend', `
        <div class="row g-2 mb-2 align-items-center repeat-row">
            <div class="col-md-2">
                <select name="feat_icon[]" class="form-select form-select-sm">
                    <option value="award">Award Medal</option>
                    <option value="design">Pencil & Ruler</option>
                    <option value="layers">Layers</option>
                    <option value="badge">Badge Check</option>
                    <option value="handshake">Handshake</option>
                    <option value="headset">Support Headset</option>
                </select>
            </div>
            <div class="col-md-3"><input type="text" name="feat_title[]" class="form-control form-control-sm" placeholder="Feature title" required></div>
            <div class="col-md-5"><input type="text" name="feat_desc[]" class="form-control form-control-sm" placeholder="Short description"></div>
            <div class="col-md-2 text-end">
                <div class="d-flex align-items-center justify-content-end gap-1">
                    <input type="hidden" name="feat_active[]" value="1">
                    <input type="checkbox" class="form-check-input" checked onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        </div>
    `);
}

function addCatFeature() {
    const wrap = document.getElementById('catFeaturesWrap');
    if (!wrap) return;
    wrap.insertAdjacentHTML('beforeend', `
        <div class="row g-2 mb-2 align-items-center repeat-row">
            <div class="col-md-3">
                <select name="cat_feat_icon[]" class="form-select form-select-sm">
                    <option value="book">Open Book</option>
                    <option value="grid">Grid Specs</option>
                    <option value="pdf">PDF Document</option>
                </select>
            </div>
            <div class="col-md-7"><input type="text" name="cat_feat_title[]" class="form-control form-control-sm" placeholder="Highlight label" required></div>
            <div class="col-md-2 text-end">
                <div class="d-flex align-items-center justify-content-end gap-1">
                    <input type="hidden" name="cat_feat_active[]" value="1">
                    <input type="checkbox" class="form-check-input" checked onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        </div>
    `);
}
</script>
@endpush
