@extends('admin.layouts.app')

@section('title', 'Page Content CMS')
@section('page_title', 'Public Pages Content CMS')

@section('content')
<ul class="nav nav-pills gap-2 mb-3">
    @foreach([
        'about' => 'About Page',
        'contact' => 'Contact Page',
        'products' => 'Products & Category Pages',
        'dealer' => 'Dealer Page',
        'catalogue' => 'Catalogue Page',
        'enquiry' => 'Enquiry Page',
    ] as $tabKey => $tabLabel)
        <li class="nav-item">
            <a href="{{ route('admin.cms.pages.edit', ['tab' => $tabKey]) }}"
               class="nav-link {{ $tab === $tabKey ? 'active' : 'bg-white border text-dark' }}"
               style="{{ $tab === $tabKey ? 'background:#F07800;' : 'border-color:#EBDCCB !important;' }}">
                {{ $tabLabel }}
            </a>
        </li>
    @endforeach
</ul>

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.cms.pages.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="active_tab" value="{{ $tab }}">

            @if($tab === 'about')
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-image text-warning me-2"></i>About Hero Banner</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Eyebrow</label>
                        <input type="text" name="about_hero_eyebrow" class="form-control" value="{{ $settings['about_hero_eyebrow'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Title</label>
                        <input type="text" name="about_hero_title" class="form-control" value="{{ $settings['about_hero_title'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Subtitle</label>
                        <input type="text" name="about_hero_subtitle" class="form-control" value="{{ $settings['about_hero_subtitle'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hero Background Image</label>
                        <input type="file" name="about_hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['about_hero_image']))
                            <img src="{{ asset($settings['about_hero_image']) }}" class="mt-2 rounded" style="height:56px;width:110px;object-fit:cover;">
                        @endif
                    </div>
                </div>

                <h6 class="fw-bold mb-3"><i class="fa-solid fa-book-open text-warning me-2"></i>Who We Are Section</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Section Eyebrow</label>
                        <input type="text" name="about_story_eyebrow" class="form-control" value="{{ $settings['about_story_eyebrow'] }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Section Heading</label>
                        <input type="text" name="about_story_title" class="form-control" value="{{ $settings['about_story_title'] }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Story Description</label>
                        <textarea name="about_story_description" rows="4" class="form-control">{{ $settings['about_story_description'] }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Story Image</label>
                        <input type="file" name="about_story_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['about_story_image']))
                            <img src="{{ asset($settings['about_story_image']) }}" class="mt-2 rounded" style="height:56px;width:96px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Button Text</label>
                        <input type="text" name="about_story_button_text" class="form-control" value="{{ $settings['about_story_button_text'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Button URL</label>
                        <input type="text" name="about_story_button_url" class="form-control" value="{{ $settings['about_story_button_url'] }}">
                    </div>
                </div>

                <h6 class="fw-bold mb-3"><i class="fa-solid fa-bullseye text-warning me-2"></i>Mission, Vision &amp; Values</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Mission Title</label>
                        <input type="text" name="about_mission_title" class="form-control mb-2" value="{{ $settings['about_mission_title'] }}">
                        <textarea name="about_mission_text" rows="3" class="form-control">{{ $settings['about_mission_text'] }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Vision Title</label>
                        <input type="text" name="about_vision_title" class="form-control mb-2" value="{{ $settings['about_vision_title'] }}">
                        <textarea name="about_vision_text" rows="3" class="form-control">{{ $settings['about_vision_text'] }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Values Title</label>
                        <input type="text" name="about_values_title" class="form-control mb-2" value="{{ $settings['about_values_title'] }}">
                        <textarea name="about_values_text" rows="3" class="form-control">{{ $settings['about_values_text'] }}</textarea>
                    </div>
                </div>

                <h6 class="fw-bold mb-3"><i class="fa-solid fa-magnifying-glass text-warning me-2"></i>About Page SEO</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SEO Title</label>
                        <input type="text" name="about_meta_title" class="form-control" value="{{ $settings['about_meta_title'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SEO Meta Description</label>
                        <input type="text" name="about_meta_description" class="form-control" value="{{ $settings['about_meta_description'] }}">
                    </div>
                </div>
            @elseif($tab === 'contact')
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-image text-warning me-2"></i>Contact Hero &amp; Showroom</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Eyebrow</label>
                        <input type="text" name="contact_hero_eyebrow" class="form-control" value="{{ $settings['contact_hero_eyebrow'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Title</label>
                        <input type="text" name="contact_hero_title" class="form-control" value="{{ $settings['contact_hero_title'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Subtitle</label>
                        <input type="text" name="contact_hero_subtitle" class="form-control" value="{{ $settings['contact_hero_subtitle'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hero Background Image</label>
                        <input type="file" name="contact_hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['contact_hero_image']))
                            <img src="{{ asset($settings['contact_hero_image']) }}" class="mt-2 rounded" style="height:56px;width:110px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Right Showroom Photo</label>
                        <input type="file" name="contact_showroom_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['contact_showroom_image']))
                            <img src="{{ asset($settings['contact_showroom_image']) }}" class="mt-2 rounded" style="height:56px;width:96px;object-fit:cover;">
                        @endif
                    </div>
                </div>

                <h6 class="fw-bold mb-3"><i class="fa-solid fa-address-card text-warning me-2"></i>Contact Details &amp; Form Labels</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Phone</label>
                        <input type="text" name="contact_phone" class="form-control" value="{{ $settings['contact_phone'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone Link (`tel:`)</label>
                        <input type="text" name="contact_phone_href" class="form-control" value="{{ $settings['contact_phone_href'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">WhatsApp Number (digits with country code)</label>
                        <input type="text" name="whatsapp_number" class="form-control" value="{{ $settings['whatsapp_number'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Working Hours</label>
                        <input type="text" name="business_hours" class="form-control" value="{{ $settings['business_hours'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Google Maps URL</label>
                        <input type="text" name="map_url" class="form-control" value="{{ $settings['map_url'] }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Full Address</label>
                        <textarea name="contact_address" rows="3" class="form-control">{{ $settings['contact_address'] }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Form Heading</label>
                        <input type="text" name="contact_form_heading" class="form-control" value="{{ $settings['contact_form_heading'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Form Subtitle</label>
                        <input type="text" name="contact_form_subtitle" class="form-control" value="{{ $settings['contact_form_subtitle'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Submit Button Text</label>
                        <input type="text" name="contact_form_button" class="form-control" value="{{ $settings['contact_form_button'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SEO Title</label>
                        <input type="text" name="contact_meta_title" class="form-control" value="{{ $settings['contact_meta_title'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SEO Meta Description</label>
                        <input type="text" name="contact_meta_description" class="form-control" value="{{ $settings['contact_meta_description'] }}">
                    </div>
                </div>
            @elseif($tab === 'products')
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-couch text-warning me-2"></i>Products Series Page</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Eyebrow</label>
                        <input type="text" name="products_hero_eyebrow" class="form-control" value="{{ $settings['products_hero_eyebrow'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Title</label>
                        <textarea name="products_hero_title" rows="2" class="form-control">{{ $settings['products_hero_title'] }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Subtitle</label>
                        <input type="text" name="products_hero_subtitle" class="form-control" value="{{ $settings['products_hero_subtitle'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sidebar Heading</label>
                        <input type="text" name="products_sidebar_heading" class="form-control" value="{{ $settings['products_sidebar_heading'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Grid Heading</label>
                        <input type="text" name="products_section_heading" class="form-control" value="{{ $settings['products_section_heading'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Signature Series Heading</label>
                        <input type="text" name="products_signature_heading" class="form-control" value="{{ $settings['products_signature_heading'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Products Hero Image</label>
                        <input type="file" name="products_hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['products_hero_image']))
                            <img src="{{ asset($settings['products_hero_image']) }}" class="mt-2 rounded" style="height:50px;width:96px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">SEO Title</label>
                        <input type="text" name="products_meta_title" class="form-control" value="{{ $settings['products_meta_title'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">SEO Meta Description</label>
                        <input type="text" name="products_meta_description" class="form-control" value="{{ $settings['products_meta_description'] }}">
                    </div>
                </div>

                <h6 class="fw-bold mb-3"><i class="fa-solid fa-layer-group text-warning me-2"></i>Category &amp; Product Detail Pages</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Category Hero Eyebrow</label>
                        <input type="text" name="category_hero_eyebrow" class="form-control" value="{{ $settings['category_hero_eyebrow'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Default Category Hero Image</label>
                        <input type="file" name="category_hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['category_hero_image']))
                            <img src="{{ asset($settings['category_hero_image']) }}" class="mt-2 rounded" style="height:50px;width:96px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Product Detail Hero Image</label>
                        <input type="file" name="product_detail_hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['product_detail_hero_image']))
                            <img src="{{ asset($settings['product_detail_hero_image']) }}" class="mt-2 rounded" style="height:50px;width:96px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Enquiry Button Text</label>
                        <input type="text" name="product_enquiry_btn_text" class="form-control" value="{{ $settings['product_enquiry_btn_text'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">WhatsApp Contact Button Text</label>
                        <input type="text" name="product_contact_btn_text" class="form-control" value="{{ $settings['product_contact_btn_text'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Related Products Heading</label>
                        <input type="text" name="product_related_heading" class="form-control" value="{{ $settings['product_related_heading'] }}">
                    </div>
                </div>

                <div class="border rounded-3 p-3 bg-white mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Product Quality Badges Strip</h6>
                        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addQualityBadge()">+ Add Badge</button>
                    </div>
                    <div id="qualityBadgesWrap">
                        @foreach($settings['product_quality_badges'] ?? [] as $badge)
                            <div class="row g-2 mb-2 align-items-center repeat-row">
                                <div class="col-md-3">
                                    <select name="badge_icon[]" class="form-select form-select-sm">
                                        @foreach(['shield' => 'Shield', 'layers' => 'Layers', 'droplet' => 'Water Drop', 'gem' => 'Diamond / Gem'] as $ik => $il)
                                            <option value="{{ $ik }}" {{ ($badge['icon'] ?? 'shield') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-7">
                                    <input type="text" name="badge_title[]" class="form-control form-control-sm" value="{{ str_replace("\n", ' ', $badge['title'] ?? '') }}" required>
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <input type="hidden" name="badge_active[]" value="{{ ($badge['is_active'] ?? true) ? '1' : '0' }}">
                                        <input type="checkbox" class="form-check-input" {{ ($badge['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif($tab === 'dealer')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Title</label>
                        <input type="text" name="dealer_hero_title" class="form-control" value="{{ $settings['dealer_hero_title'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Directory Heading</label>
                        <input type="text" name="dealer_section_heading" class="form-control" value="{{ $settings['dealer_section_heading'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">City Filter Label</label>
                        <input type="text" name="dealer_city_label" class="form-control" value="{{ $settings['dealer_city_label'] }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Directory Subtitle</label>
                        <input type="text" name="dealer_section_subtitle" class="form-control" value="{{ $settings['dealer_section_subtitle'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Load More Button Text</label>
                        <input type="text" name="dealer_load_more_text" class="form-control" value="{{ $settings['dealer_load_more_text'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Background Image</label>
                        <input type="file" name="dealer_hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['dealer_hero_image']))
                            <img src="{{ asset($settings['dealer_hero_image']) }}" class="mt-2 rounded" style="height:56px;width:110px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">SEO Title</label>
                        <input type="text" name="dealer_meta_title" class="form-control" value="{{ $settings['dealer_meta_title'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">SEO Meta Description</label>
                        <input type="text" name="dealer_meta_description" class="form-control" value="{{ $settings['dealer_meta_description'] }}">
                    </div>
                </div>
            @elseif($tab === 'catalogue')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Title</label>
                        <input type="text" name="catalogue_hero_title" class="form-control" value="{{ $settings['catalogue_hero_title'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Card Download Button Label</label>
                        <input type="text" name="catalogue_download_btn_text" class="form-control" value="{{ $settings['catalogue_download_btn_text'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Modal Submit Button Label</label>
                        <input type="text" name="catalogue_modal_submit_text" class="form-control" value="{{ $settings['catalogue_modal_submit_text'] }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Download Modal Subtitle</label>
                        <input type="text" name="catalogue_modal_subtitle" class="form-control" value="{{ $settings['catalogue_modal_subtitle'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Background Image</label>
                        <input type="file" name="catalogue_hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['catalogue_hero_image']))
                            <img src="{{ asset($settings['catalogue_hero_image']) }}" class="mt-2 rounded" style="height:56px;width:110px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">SEO Title</label>
                        <input type="text" name="catalogue_meta_title" class="form-control" value="{{ $settings['catalogue_meta_title'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">SEO Meta Description</label>
                        <input type="text" name="catalogue_meta_description" class="form-control" value="{{ $settings['catalogue_meta_description'] }}">
                    </div>
                </div>
            @elseif($tab === 'enquiry')
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hero Title</label>
                        <input type="text" name="enquiry_hero_title" class="form-control" value="{{ $settings['enquiry_hero_title'] }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Hero Subtitle</label>
                        <input type="text" name="enquiry_hero_subtitle" class="form-control" value="{{ $settings['enquiry_hero_subtitle'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hero Background Image</label>
                        <input type="file" name="enquiry_hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['enquiry_hero_image']))
                            <img src="{{ asset($settings['enquiry_hero_image']) }}" class="mt-2 rounded" style="height:56px;width:110px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Bottom Decorative Photo</label>
                        <input type="file" name="enquiry_bottom_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if(!empty($settings['enquiry_bottom_image']))
                            <img src="{{ asset($settings['enquiry_bottom_image']) }}" class="mt-2 rounded" style="height:56px;width:96px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Form Heading</label>
                        <input type="text" name="enquiry_form_heading" class="form-control" value="{{ $settings['enquiry_form_heading'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Submit Button Text</label>
                        <input type="text" name="enquiry_submit_text" class="form-control" value="{{ $settings['enquiry_submit_text'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SEO Title</label>
                        <input type="text" name="enquiry_meta_title" class="form-control" value="{{ $settings['enquiry_meta_title'] }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SEO Meta Description</label>
                        <input type="text" name="enquiry_meta_description" class="form-control" value="{{ $settings['enquiry_meta_description'] }}">
                    </div>
                </div>

                <div class="border rounded-3 p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Enquiry Page Benefits List</h6>
                        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addEnquiryBenefit()">+ Add Benefit</button>
                    </div>
                    <div id="enquiryBenefitsWrap">
                        @foreach($settings['enquiry_benefits'] ?? [] as $ben)
                            <div class="row g-2 mb-2 align-items-center repeat-row">
                                <div class="col-md-2">
                                    <select name="benefit_icon[]" class="form-select form-select-sm">
                                        @foreach(['headset' => 'Headset', 'shield' => 'Shield Check', 'sliders' => 'Sliders'] as $ik => $il)
                                            <option value="{{ $ik }}" {{ ($ben['icon'] ?? 'headset') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="benefit_title[]" class="form-control form-control-sm" value="{{ $ben['title'] ?? '' }}" required>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="benefit_desc[]" class="form-control form-control-sm" value="{{ $ben['description'] ?? '' }}">
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <input type="hidden" name="benefit_active[]" value="{{ ($ben['is_active'] ?? true) ? '1' : '0' }}">
                                        <input type="checkbox" class="form-check-input" {{ ($ben['is_active'] ?? true) ? 'checked' : '' }} onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-4">
                <button type="submit" class="btn btn-jisa px-4">Save Page Content</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function addQualityBadge() {
    const wrap = document.getElementById('qualityBadgesWrap');
    if (!wrap) return;
    wrap.insertAdjacentHTML('beforeend', `
        <div class="row g-2 mb-2 align-items-center repeat-row">
            <div class="col-md-3">
                <select name="badge_icon[]" class="form-select form-select-sm">
                    <option value="shield">Shield</option>
                    <option value="layers">Layers</option>
                    <option value="droplet">Water Drop</option>
                    <option value="gem">Diamond / Gem</option>
                </select>
            </div>
            <div class="col-md-7"><input type="text" name="badge_title[]" class="form-control form-control-sm" placeholder="Badge label" required></div>
            <div class="col-md-2 text-end">
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <input type="hidden" name="badge_active[]" value="1">
                    <input type="checkbox" class="form-check-input" checked onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        </div>
    `);
}

function addEnquiryBenefit() {
    const wrap = document.getElementById('enquiryBenefitsWrap');
    if (!wrap) return;
    wrap.insertAdjacentHTML('beforeend', `
        <div class="row g-2 mb-2 align-items-center repeat-row">
            <div class="col-md-2">
                <select name="benefit_icon[]" class="form-select form-select-sm">
                    <option value="headset">Headset</option>
                    <option value="shield">Shield Check</option>
                    <option value="sliders">Sliders</option>
                </select>
            </div>
            <div class="col-md-3"><input type="text" name="benefit_title[]" class="form-control form-control-sm" placeholder="Title" required></div>
            <div class="col-md-5"><input type="text" name="benefit_desc[]" class="form-control form-control-sm" placeholder="Description"></div>
            <div class="col-md-2 text-end">
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <input type="hidden" name="benefit_active[]" value="1">
                    <input type="checkbox" class="form-check-input" checked onchange="this.previousElementSibling.value = this.checked ? '1' : '0'">
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="this.closest('.repeat-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        </div>
    `);
}
</script>
@endpush
