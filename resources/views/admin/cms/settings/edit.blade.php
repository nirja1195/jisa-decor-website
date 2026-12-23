@extends('admin.layouts.app')

@section('title', 'Global Site Settings')
@section('page_title', 'Global Site Settings')

@section('content')
<ul class="nav nav-pills gap-2 mb-3">
    @foreach([
        'general' => 'Branding & Favicons',
        'header' => 'Header & Navigation',
        'footer' => 'Footer & Social Links',
        'seo' => 'Default SEO Settings',
    ] as $tabKey => $tabLabel)
        <li class="nav-item">
            <a href="{{ route('admin.cms.settings.edit', ['tab' => $tabKey]) }}"
               class="nav-link rounded-pill px-4 fw-semibold {{ $tab === $tabKey ? 'active' : 'bg-white border text-dark' }}"
               style="{{ $tab === $tabKey ? 'background:linear-gradient(90deg,#F07800 0%,#E87500 100%);box-shadow:0 4px 12px rgba(240,120,0,.24);' : 'border-color:#EBDCCB !important;' }}">
                {{ $tabLabel }}
            </a>
        </li>
    @endforeach
</ul>

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.cms.settings.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="active_tab" value="{{ $tab }}">

            @if($tab === 'general')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Site Name</label>
                        <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="{{ $settings['company_name'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Company Tagline</label>
                        <input type="text" name="company_tagline" class="form-control" value="{{ $settings['company_tagline'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Favicon (32x32)</label>
                        <input type="file" name="favicon_path_file" class="form-control" accept=".png,.ico,.jpg,.jpeg,.webp">
                        @if(!empty($settings['favicon_path']))
                            <img src="{{ asset($settings['favicon_path']) }}" class="mt-2 rounded border p-1 bg-white" style="height:36px;width:36px;object-fit:contain;">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Large App Icon / Favicon (192x192)</label>
                        <input type="file" name="favicon_large_path_file" class="form-control" accept=".png,.jpg,.jpeg,.webp">
                        @if(!empty($settings['favicon_large_path']))
                            <img src="{{ asset($settings['favicon_large_path']) }}" class="mt-2 rounded border p-1 bg-white" style="height:48px;width:48px;object-fit:contain;">
                        @endif
                    </div>
                </div>
            @elseif($tab === 'header')
                <h6 class="fw-bold mb-3">Header Branding &amp; CTA</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Header Logo Text</label>
                        <input type="text" name="header_logo_text" class="form-control" value="{{ $settings['header_logo_text'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Optional Header Logo Image (overrides text)</label>
                        <input type="file" name="header_logo_path_file" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                        @if(!empty($settings['header_logo_path']))
                            <div class="mt-2 d-flex align-items-center gap-3">
                                <img src="{{ asset($settings['header_logo_path']) }}" class="rounded border p-1 bg-white" style="height:38px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remove_header_logo" id="remove_header_logo" value="1">
                                    <label class="form-check-label small text-danger" for="remove_header_logo">Use text logo</label>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Products Menu Label</label>
                        <input type="text" name="header_product_label" class="form-control" value="{{ $settings['header_product_label'] }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">All Products Text</label>
                        <input type="text" name="header_all_products_label" class="form-control" value="{{ $settings['header_all_products_label'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Header Enquiry Button Text</label>
                        <input type="text" name="header_enquiry_text" class="form-control" value="{{ $settings['header_enquiry_text'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Header Enquiry Button URL</label>
                        <input type="text" name="header_enquiry_url" class="form-control" value="{{ $settings['header_enquiry_url'] }}">
                    </div>
                </div>

                <div class="border rounded-3 p-3 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Header Navigation Links</h6>
                        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addLinkRow('navLinksWrap', 'nav')">+ Add Link</button>
                    </div>
                    <div id="navLinksWrap">
                        @foreach($settings['header_menu_items'] ?? [] as $item)
                            <div class="row g-2 mb-2 align-items-center repeat-row">
                                <div class="col-md-4"><input type="text" name="nav_label[]" class="form-control form-control-sm" value="{{ $item['label'] ?? '' }}" placeholder="Label" required></div>
                                <div class="col-md-6"><input type="text" name="nav_url[]" class="form-control form-control-sm" value="{{ $item['url'] ?? '' }}" placeholder="/path or URL" required></div>
                                <div class="col-md-2 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <input type="hidden" name="nav_active[]" value="{{ ($item['is_active'] ?? true) ? '1' : '0' }}">
                                        <input type="checkbox" class="form-check-input" {{ ($item['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <h6 class="fw-bold mb-3">Search &amp; Quote Popup Labels</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Search Popup Title</label>
                        <input type="text" name="search_modal_title" class="form-control" value="{{ $settings['search_modal_title'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Search Popup Subtitle</label>
                        <input type="text" name="search_modal_subtitle" class="form-control" value="{{ $settings['search_modal_subtitle'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Search Input Placeholder</label>
                        <input type="text" name="search_input_placeholder" class="form-control" value="{{ $settings['search_input_placeholder'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Popular Categories Heading</label>
                        <input type="text" name="search_popular_heading" class="form-control" value="{{ $settings['search_popular_heading'] }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Quote Modal Title</label>
                        <input type="text" name="quote_modal_title" class="form-control" value="{{ $settings['quote_modal_title'] }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Quote Submit Text</label>
                        <input type="text" name="quote_modal_button" class="form-control" value="{{ $settings['quote_modal_button'] }}">
                    </div>
                </div>
            @elseif($tab === 'footer')
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Footer Logo</label>
                        <input type="file" name="footer_logo_path_file" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                        @if(!empty($settings['footer_logo_path']))
                            <img src="{{ asset($settings['footer_logo_path']) }}" class="mt-2 rounded border p-1 bg-white" style="height:44px;">
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Footer Company Name</label>
                        <input type="text" name="footer_company_name" class="form-control" value="{{ $settings['footer_company_name'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Contact Column Heading</label>
                        <input type="text" name="footer_contact_heading" class="form-control" value="{{ $settings['footer_contact_heading'] }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Footer Address</label>
                        <textarea name="footer_address" rows="2" class="form-control">{{ $settings['footer_address'] }}</textarea>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Useful Links Heading</label>
                        <input type="text" name="footer_useful_heading" class="form-control" value="{{ $settings['footer_useful_heading'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Category Links Heading</label>
                        <input type="text" name="footer_category_heading" class="form-control" value="{{ $settings['footer_category_heading'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Newsletter Heading</label>
                        <input type="text" name="footer_newsletter_heading" class="form-control" value="{{ $settings['footer_newsletter_heading'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Newsletter Subtitle</label>
                        <input type="text" name="footer_newsletter_subtitle" class="form-control" value="{{ $settings['footer_newsletter_subtitle'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Newsletter Placeholder</label>
                        <input type="text" name="footer_newsletter_placeholder" class="form-control" value="{{ $settings['footer_newsletter_placeholder'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Newsletter Button Text</label>
                        <input type="text" name="footer_newsletter_button" class="form-control" value="{{ $settings['footer_newsletter_button'] }}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Copyright Text</label>
                        <input type="text" name="copyright_text" class="form-control" value="{{ $settings['copyright_text'] }}">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-white h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0">Useful Links</h6>
                                <button type="button" class="btn btn-sm btn-outline-dark" onclick="addLinkRow('usefulLinksWrap', 'useful')">+ Add</button>
                            </div>
                            <div id="usefulLinksWrap">
                                @foreach($settings['footer_useful_links'] ?? [] as $item)
                                    <div class="row g-2 mb-2 align-items-center repeat-row">
                                        <div class="col-4"><input type="text" name="useful_label[]" class="form-control form-control-sm" value="{{ $item['label'] ?? '' }}" required></div>
                                        <div class="col-5"><input type="text" name="useful_url[]" class="form-control form-control-sm" value="{{ $item['url'] ?? '' }}" required></div>
                                        <div class="col-3 text-end">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                <input type="hidden" name="useful_active[]" value="{{ ($item['is_active'] ?? true) ? '1' : '0' }}">
                                                <input type="checkbox" class="form-check-input" {{ ($item['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                                                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-white h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0">Category Links</h6>
                                <button type="button" class="btn btn-sm btn-outline-dark" onclick="addLinkRow('categoryLinksWrap', 'category')">+ Add</button>
                            </div>
                            <div id="categoryLinksWrap">
                                @foreach($settings['footer_category_links'] ?? [] as $item)
                                    <div class="row g-2 mb-2 align-items-center repeat-row">
                                        <div class="col-4"><input type="text" name="category_label[]" class="form-control form-control-sm" value="{{ $item['label'] ?? '' }}" required></div>
                                        <div class="col-5"><input type="text" name="category_url[]" class="form-control form-control-sm" value="{{ $item['url'] ?? '' }}" required></div>
                                        <div class="col-3 text-end">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                <input type="hidden" name="category_active[]" value="{{ ($item['is_active'] ?? true) ? '1' : '0' }}">
                                                <input type="checkbox" class="form-check-input" {{ ($item['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                                                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border rounded-3 p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Social Media Links</h6>
                        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addSocialRow()">+ Add Social Link</button>
                    </div>
                    <div id="socialLinksWrap">
                        @foreach($settings['footer_social_links'] ?? [] as $soc)
                            <div class="row g-2 mb-2 align-items-center repeat-row">
                                <div class="col-md-2">
                                    <select name="social_platform[]" class="form-select form-select-sm">
                                        @foreach(['facebook' => 'Facebook', 'instagram' => 'Instagram', 'map' => 'Location Map', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp', 'linkedin' => 'LinkedIn'] as $pk => $pl)
                                            <option value="{{ $pk }}" {{ ($soc['platform'] ?? 'facebook') === $pk ? 'selected' : '' }}>{{ $pl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3"><input type="text" name="social_label[]" class="form-control form-control-sm" value="{{ $soc['label'] ?? '' }}" placeholder="Aria Label" required></div>
                                <div class="col-md-5"><input type="url" name="social_url[]" class="form-control form-control-sm" value="{{ $soc['url'] ?? '' }}" placeholder="https://..." required></div>
                                <div class="col-md-2 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <input type="hidden" name="social_active[]" value="{{ ($soc['is_active'] ?? true) ? '1' : '0' }}">
                                        <input type="checkbox" class="form-check-input" {{ ($soc['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif($tab === 'seo')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Default Site Meta Title</label>
                        <input type="text" name="seo_default_title" class="form-control" value="{{ $settings['seo_default_title'] }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Default Site Meta Description</label>
                        <textarea name="seo_default_description" rows="3" class="form-control">{{ $settings['seo_default_description'] }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Default Meta Keywords</label>
                        <textarea name="seo_default_keywords" rows="2" class="form-control">{{ $settings['seo_default_keywords'] }}</textarea>
                    </div>
                </div>
            @endif

            <div class="mt-4">
                <button type="submit" class="btn btn-jisa px-4">Save Settings</button>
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

function addLinkRow(containerId, prefix) {
    const wrap = document.getElementById(containerId);
    if (!wrap) return;
    const isNav = prefix === 'nav';
    wrap.insertAdjacentHTML('beforeend', `
        <div class="row g-2 mb-2 align-items-center repeat-row">
            <div class="${isNav ? 'col-md-4' : 'col-4'}"><input type="text" name="${prefix}_label[]" class="form-control form-control-sm" placeholder="Label" required></div>
            <div class="${isNav ? 'col-md-6' : 'col-5'}"><input type="text" name="${prefix}_url[]" class="form-control form-control-sm" placeholder="/path" required></div>
            <div class="${isNav ? 'col-md-2' : 'col-3'} text-end">
                <div class="d-flex align-items-center justify-content-end gap-1">
                    <input type="hidden" name="${prefix}_active[]" value="1">
                    <input type="checkbox" class="form-check-input" checked onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, -1)"><i class="fa-solid fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="moveRepeatRow(this, 1)"><i class="fa-solid fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        </div>
    `);
}

function addSocialRow() {
    const wrap = document.getElementById('socialLinksWrap');
    if (!wrap) return;
    wrap.insertAdjacentHTML('beforeend', `
        <div class="row g-2 mb-2 align-items-center repeat-row">
            <div class="col-md-2">
                <select name="social_platform[]" class="form-select form-select-sm">
                    <option value="facebook">Facebook</option>
                    <option value="instagram">Instagram</option>
                    <option value="map">Location Map</option>
                    <option value="youtube">YouTube</option>
                    <option value="whatsapp">WhatsApp</option>
                    <option value="linkedin">LinkedIn</option>
                </select>
            </div>
            <div class="col-md-3"><input type="text" name="social_label[]" class="form-control form-control-sm" placeholder="Label" required></div>
            <div class="col-md-5"><input type="url" name="social_url[]" class="form-control form-control-sm" placeholder="https://..." required></div>
            <div class="col-md-2 text-end">
                <div class="d-flex align-items-center justify-content-end gap-1">
                    <input type="hidden" name="social_active[]" value="1">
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
