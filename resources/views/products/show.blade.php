@extends('layouts.app')

@php
    $prdDetailPage = ($cmsPages ?? collect())->get('product_detail') ?? \App\Services\CmsService::page('product_detail');
    $prdDetailOrdered = \App\Services\CmsService::activePageSections('product_detail');
    $prdHeroSec = $prdDetailOrdered->firstWhere('section_key', 'product_hero');
    $prdMainSec = $prdDetailOrdered->firstWhere('section_key', 'product_main');
    $prdRelSec = $prdDetailOrdered->firstWhere('section_key', 'product_related');
    $prdModalSec = $prdDetailOrdered->firstWhere('section_key', 'product_enquiry_modal');
    $prdHeroSet = $prdHeroSec?->settings ?? [];
    $prdMainSet = $prdMainSec?->settings ?? [];
    $titleName = $product->name;
    $titlePrefix = '';
    $titleHighlight = $titleName;
    if (preg_match('/^(.+?[\x{2013}\x{2014}\-])\s*(.+)$/u', $titleName, $m)) {
        $titlePrefix = trim($m[1]) . ' ';
        $titleHighlight = trim($m[2]);
    } elseif (str_contains($titleName, ' ')) {
        $lastSpace = strrpos($titleName, ' ');
        $titlePrefix = substr($titleName, 0, $lastSpace + 1);
        $titleHighlight = substr($titleName, $lastSpace + 1);
    }

    $whatsappText = urlencode('Hello Jisa Decor, I would like to enquire about ' . $product->name . ' (' . $categoryDisplayName . ').');
@endphp

@section('title', $product->meta_title ?: ($product->name . ' – ' . $categoryDisplayName . ' | Jisa Decor'))
@section('meta_description', $product->meta_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 160) ?: (($prdDetailPage?->meta_description ?: null) ?? ($cms['seo_default_description'] ?? '')))

@section('content')

<section class="prd_page_clone">
    @if($prdHeroSec)
        {{-- SECTION 3: PRODUCT HERO BANNER --}}
        <div class="prd_hero_section">
            <div class="prd_hero_bg" aria-hidden="true">
                @if(!empty($prdHeroSec->mobile_image_path) && file_exists(public_path($prdHeroSec->mobile_image_path)))
                    <picture>
                        <source media="(max-width: 767.98px)" srcset="{{ \App\Services\CmsService::assetUrl($prdHeroSec->mobile_image_path) }}">
                        <img src="{{ \App\Services\CmsService::assetUrl($prdHeroSec->image_path ?? ($cms['product_detail_hero_image'] ?? ''), 'assets/images/banners/enquiry-hero-bedroom.jpg') }}" alt="{{ ($prdHeroSec->image_alt ?: null) ?? $product->name }}">
                    </picture>
                @else
                    <img src="{{ \App\Services\CmsService::assetUrl($prdHeroSec->image_path ?? ($cms['product_detail_hero_image'] ?? ''), 'assets/images/banners/enquiry-hero-bedroom.jpg') }}" alt="{{ ($prdHeroSec->image_alt ?: null) ?? $product->name }}">
                @endif
            </div>
            <div class="prd_hero_overlay" aria-hidden="true"></div>

            <div class="container prd_hero_inner">
                <h1 class="prd_hero_title">{{ $product->name }}</h1>
                <nav class="prd_hero_breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">{{ $prdHeroSet['breadcrumb_home'] ?? 'Home' }}</a>
                    <span>/</span>
                    <a href="{{ route('products.index') }}">{{ $prdHeroSet['breadcrumb_products'] ?? 'Products' }}</a>
                    <span>/</span>
                    <a href="{{ route('categories.show', $category->slug) }}">{{ $categoryDisplayName }}</a>
                    <span>/</span>
                    <span>{{ $product->name }}</span>
                </nav>
            </div>

            <svg class="prd_hero_waves" viewBox="0 0 1440 110" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M0 10C90 22 140 82 260 110H0V10Z" fill="#F28C18"/>
                <path d="M1440 8C1350 22 1300 82 1180 110H1440V8Z" fill="#F28C18"/>
                <path d="M0 38C95 54 155 102 315 102H1125C1285 102 1345 54 1440 38V110H0V38Z" fill="#FFF8F1"/>
            </svg>
        </div>
    @endif

    {{-- SECTION 4–7: TWO-COLUMN MAIN PRODUCT DETAIL --}}
    <div class="prd_main_wrap">
        <div class="container">
            <div class="prd_detail_grid">
                {{-- LEFT COLUMN: IMAGE GALLERY + QUALITY FEATURES STRIP --}}
                <div class="prd_left_col">
                    <div class="prd_main_stage">
                        <img
                            id="prdMainImg"
                            src="{{ $galleryImages[0]['url'] ?? asset($product->primary_image_path) }}"
                            alt="{{ $galleryImages[0]['alt'] ?? $product->name }}"
                        >
                        <button type="button" class="prd_expand_btn" id="prdExpandBtn" aria-label="View full screen image">
                            <i class="fa-solid fa-up-right-and-down-left-from-center" aria-hidden="true"></i>
                        </button>
                    </div>

                    @if($galleryImages->count() > 1)
                        <div class="prd_thumb_bar">
                            <button type="button" class="prd_thumb_nav" id="prdThumbPrev" aria-label="Previous product photo">
                                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                            </button>

                            <div class="prd_thumb_list" id="prdThumbList">
                                @foreach($galleryImages as $idx => $gImg)
                                    <button
                                        type="button"
                                        class="prd_thumb_btn {{ $idx === 0 ? 'is-active' : '' }}"
                                        data-idx="{{ $idx }}"
                                        data-url="{{ $gImg['url'] }}"
                                        data-alt="{{ $gImg['alt'] }}"
                                        aria-label="View image {{ $idx + 1 }}: {{ $gImg['alt'] }}"
                                    >
                                        <img src="{{ $gImg['url'] }}" alt="{{ $gImg['alt'] }}">
                                    </button>
                                @endforeach
                            </div>

                            <button type="button" class="prd_thumb_nav" id="prdThumbNext" aria-label="Next product photo">
                                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endif

                    {{-- QUALITY FEATURES STRIP (Below Thumbnails on Left Column) --}}
                    @php
                        $rawBadges = !empty($prdMainSec?->items) ? $prdMainSec->items : ($cms['product_quality_badges'] ?? []);
                        $qualityBadges = collect($rawBadges)
                            ->filter(fn ($b) => ($b['is_active'] ?? true) && !empty($b['title']))
                            ->values();
                    @endphp
                    @if($qualityBadges->isNotEmpty())
                        <div class="prd_quality_strip">
                            @foreach($qualityBadges as $bIdx => $badge)
                                @if($bIdx > 0)
                                    <div class="prd_quality_div" aria-hidden="true"></div>
                                @endif
                                <div class="prd_quality_item">
                                    <div class="prd_quality_icon" aria-hidden="true">
                                        @switch($badge['icon'] ?? 'shield')
                                            @case('layers')
                                                <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M14 4L25 9.5L14 15L3 9.5L14 4Z" stroke="#E9680A" stroke-width="2" stroke-linejoin="round"/>
                                                    <path d="M3 14L14 19.5L25 14" stroke="#E9680A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M3 18.5L14 24L25 18.5" stroke="#E9680A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                @break
                                            @case('droplet')
                                                <svg viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M14 3.2C14 3.2 22.2 12.6 22.2 18.2C22.2 22.8 18.5 26.5 14 26.5C9.5 26.5 5.8 22.8 5.8 18.2C5.8 12.6 14 3.2 14 3.2Z" stroke="#E9680A" stroke-width="2" stroke-linejoin="round"/>
                                                    <path d="M10.2 18.8C10.5 21 12.1 22.5 14.3 22.8" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round"/>
                                                </svg>
                                                @break
                                            @case('gem')
                                                <svg viewBox="0 0 30 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.5 4.5H22.5L27 11L15 24.5L3 11L7.5 4.5Z" stroke="#E9680A" stroke-width="2" stroke-linejoin="round"/>
                                                    <path d="M3 11H27" stroke="#E9680A" stroke-width="1.8"/>
                                                    <path d="M11 4.5L9.5 11L15 24.5L20.5 11L19 4.5" stroke="#E9680A" stroke-width="1.8" stroke-linejoin="round"/>
                                                </svg>
                                                @break
                                            @default
                                                <svg viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M14 2.5L24 6.5V14C24 20.5 19.6 25.5 14 27.5C8.4 25.5 4 20.5 4 14V6.5L14 2.5Z" stroke="#E9680A" stroke-width="2" stroke-linejoin="round"/>
                                                    <path d="M9.8 14.8L12.7 17.7L18.4 11.8" stroke="#E9680A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                        @endswitch
                                    </div>
                                    <span>{!! nl2br(e($badge['title'])) !!}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- RIGHT COLUMN: TITLE, DESCRIPTION, SPECIFICATIONS, ACTION BUTTONS --}}
                <div class="prd_right_col">
                    <h2 class="prd_info_title">{{ $titlePrefix }}<span>{{ $titleHighlight }}</span></h2>
                    <span class="prd_title_underline" aria-hidden="true"></span>

                    @if($product->description)
                        <p class="prd_info_desc">{{ $product->description }}</p>
                    @endif

                    @if(!empty($product->specifications))
                        <h3 class="prd_specs_heading">Product Specifications</h3>

                        <div class="prd_specs_stack">
                            @foreach($product->specifications as $spec)
                                @php
                                    $label = trim((string) ($spec['label'] ?? 'Specification'));
                                    $rawJoined = implode("\n", $spec['values'] ?? []);
                                    $tokens = array_values(array_filter(array_map(
                                        fn ($item) => trim(strip_tags($item)),
                                        preg_split('/<br\s*\/?>|\r?\n/i', $rawJoined)
                                    )));
                                    $lowerLabel = strtolower($label);
                                    $isTwoColumn = count($tokens) >= 6 || str_contains($lowerLabel, 'wardrobe');
                                    $splitAt = (int) floor(count($tokens) / 2);
                                @endphp

                                <div class="prd_spec_card">
                                    <div class="prd_spec_icon" aria-hidden="true">
                                        @if(str_contains($lowerLabel, 'wardrobe'))
                                            <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="4.5" y="3.5" width="19" height="21" rx="2" stroke="#E9680A" stroke-width="1.8"/>
                                                <path d="M14 3.5V24.5" stroke="#E9680A" stroke-width="1.8"/>
                                                <path d="M11.5 12V15M16.5 12V15" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round"/>
                                                <path d="M4.5 19.5H14" stroke="#E9680A" stroke-width="1.6"/>
                                            </svg>
                                        @elseif(str_contains($lowerLabel, 'headbox') || str_contains($lowerLabel, 'headboard'))
                                            <svg viewBox="0 0 30 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5 13V7.5C5 6.4 5.9 5.5 7 5.5H23C24.1 5.5 25 6.4 25 7.5V13" stroke="#E9680A" stroke-width="1.8"/>
                                                <rect x="3.5" y="13" width="23" height="7" rx="1.6" stroke="#E9680A" stroke-width="1.8"/>
                                                <path d="M8.5 9.5H13.5V13H8.5V9.5ZM16.5 9.5H21.5V13H16.5V9.5Z" stroke="#E9680A" stroke-width="1.5"/>
                                                <path d="M5.5 20V23M24.5 20V23" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round"/>
                                            </svg>
                                        @elseif(str_contains($lowerLabel, 'material') || str_contains($lowerLabel, 'finish'))
                                            <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M14 4L25 9.5L14 15L3 9.5L14 4Z" stroke="#E9680A" stroke-width="1.8" stroke-linejoin="round"/>
                                                <path d="M3 14.5L14 20L25 14.5" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M3 19.5L14 25L25 19.5" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        @else
                                            <svg viewBox="0 0 30 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5 13V8.5C5 7.4 5.9 6.5 7 6.5H23C24.1 6.5 25 7.4 25 8.5V13" stroke="#E9680A" stroke-width="1.8"/>
                                                <rect x="3.5" y="13" width="23" height="7" rx="1.6" stroke="#E9680A" stroke-width="1.8"/>
                                                <path d="M5.5 20V23M24.5 20V23" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="prd_spec_body">
                                        <h4 class="prd_spec_title">{{ $label }}</h4>

                                        @if($isTwoColumn)
                                            <div class="prd_spec_cols">
                                                <ul class="prd_spec_list">
                                                    @foreach(array_slice($tokens, 0, $splitAt) as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                                <div class="prd_spec_vdiv" aria-hidden="true"></div>
                                                <ul class="prd_spec_list">
                                                    @foreach(array_slice($tokens, $splitAt) as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @else
                                            <div class="prd_spec_inline">
                                                @foreach($tokens as $tIdx => $token)
                                                    @if($tIdx > 0)<span class="prd_spec_pipe" aria-hidden="true">|</span>@endif
                                                    <span>{{ $token }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- SECTION 7: ACTION BUTTONS --}}
                    <div class="prd_action_row">
                        <a
                            href="javascript:void(0)"
                            class="prd_btn_enquiry"
                            data-bs-toggle="modal"
                            data-bs-target="#productenquiry"
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                            data-product-category="{{ $categoryDisplayName }}"
                        >
                            <span>{{ $prdMainSec?->button_text ?: ($cms['product_enquiry_btn_text'] ?? 'ENQUIRY NOW') }}</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        @php $waNum = preg_replace('/[^0-9]/', '', (string) ($prdMainSet['whatsapp_number'] ?? ($cms['whatsapp_number'] ?? '916356612046'))) ?: '916356612046'; @endphp
                        <a href="https://wa.me/{{ $waNum }}?text={{ $whatsappText }}" target="_blank" rel="noopener" class="prd_btn_contact">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            <span>{{ $prdMainSec?->secondary_button_text ?: ($cms['product_contact_btn_text'] ?? 'CONTACT US') }}</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- SECTION 8: RELATED PRODUCTS --}}
            @if($prdRelSec && $relatedProducts->isNotEmpty())
                <div class="prd_related_section">
                    <div class="prd_related_head">
                        <span class="prd_related_line" aria-hidden="true"></span>
                        <h2 class="prd_related_heading">{{ $prdRelSec->title ?: ($cms['product_related_heading'] ?? 'Related Products') }}</h2>
                        <span class="prd_related_line" aria-hidden="true"></span>
                    </div>

                    <div class="prd_related_grid">
                        @foreach($relatedProducts as $rel)
                            <a href="{{ route('products.show', [$category->slug, $rel->slug]) }}" class="prd_related_card">
                                <div class="prd_related_thumb">
                                    <img src="{{ asset($rel->primary_image_path) }}" alt="{{ $rel->name }}">
                                </div>
                                <div class="prd_related_meta">
                                    <h3>{{ $rel->name }}</h3>
                                    <span>{{ $categoryDisplayName }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- FULLSCREEN LIGHTBOX MODAL --}}
<div class="modal fade" id="prdLightboxModal" tabindex="-1" aria-label="Product Image Viewer" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content prd_lightbox_content">
            <button type="button" class="prd_lightbox_close" data-bs-dismiss="modal" aria-label="Close">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
            <div class="prd_lightbox_body">
                @if($galleryImages->count() > 1)
                    <button type="button" class="prd_lb_nav prd_lb_prev" id="prdLbPrev" aria-label="Previous image">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                @endif
                <img id="prdLbImg" src="{{ $galleryImages[0]['url'] ?? asset($product->primary_image_path) }}" alt="{{ $product->name }}">
                @if($galleryImages->count() > 1)
                    <button type="button" class="prd_lb_nav prd_lb_next" id="prdLbNext" aria-label="Next image">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                @endif
            </div>
            <div class="prd_lightbox_caption" id="prdLbCaption">{{ $galleryImages[0]['alt'] ?? $product->name }}</div>
        </div>
    </div>
</div>

{{-- PRODUCT ENQUIRY POPUP MODAL (1:1 UI CLONE) --}}
@if(!$prdModalSec || $prdModalSec->is_active)
<div class="modal fade prd_enquiry_modal" id="productenquiry" tabindex="-1" aria-labelledby="productEnquiryLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered prd_popup_dialog">
        <div class="modal-content prd_popup_content">
            <button type="button" class="prd_popup_close" data-bs-dismiss="modal" aria-label="Close">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>

            <div class="prd_popup_inner">
                <div class="prd_popup_header">
                    <div class="prd_popup_icon" aria-hidden="true">
                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="3.5" y="6" width="21" height="16" rx="2.5" stroke="#E9680A" stroke-width="1.9"/>
                            <path d="M4.8 7.5L14 15L23.2 7.5" stroke="#E9680A" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="prd_popup_head_text">
                        <h3 class="modal-title prd_popup_title" id="productEnquiryLabel">
                            {{ $prdModalSec?->title ?: 'Enquiry for' }} <span id="prdPopTitleName">{{ $product->name }}</span>
                        </h3>
                        <p class="prd_popup_subtitle">{{ $prdModalSec?->subtitle ?: 'Fill in your details and our team will get in touch with you soon.' }}</p>
                    </div>
                </div>

                <form action="{{ route('enquiry.store') }}" method="post" id="prdEnquiryForm" novalidate>
                    @csrf
                    <input type="hidden" name="source" value="product">
                    <input type="hidden" name="product_id" id="prdPopProductId" value="{{ $product->id }}">
                    <input type="hidden" name="product_name" id="prdPopProductName" value="{{ $product->name }}">
                    <input type="hidden" name="product" id="prdPopCategory" value="{{ $categoryDisplayName }}">

                    <div class="prd_popup_grid">
                        {{-- ROW 1 LEFT: Full Name * --}}
                        <div class="prd_pop_field">
                            <label for="prdPopFullname" class="prd_pop_label">Full Name <span class="prd_pop_req">*</span></label>
                            <div class="prd_pop_input">
                                <span class="prd_pop_in_icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="8" r="3.4" stroke="#E9680A" stroke-width="1.8"/>
                                        <path d="M5.5 19.5C5.5 16 8.4 14 12 14C15.6 14 18.5 16 18.5 19.5" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <input type="text" id="prdPopFullname" name="fullname" placeholder="Enter your full name" required>
                            </div>
                            <span class="prd_pop_err" data-err="fullname"></span>
                        </div>

                        {{-- ROW 1 RIGHT: Firm Name (Optional) --}}
                        <div class="prd_pop_field">
                            <label for="prdPopFirmname" class="prd_pop_label">Firm Name</label>
                            <div class="prd_pop_input">
                                <span class="prd_pop_in_icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="4" y="4" width="10" height="16" rx="1.2" stroke="#E9680A" stroke-width="1.8"/>
                                        <path d="M14 9H19.5V20H14" stroke="#E9680A" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="M7.5 8H10.5M7.5 11.5H10.5M7.5 15H10.5M16.5 12.5H17.5M16.5 15.5H17.5" stroke="#E9680A" stroke-width="1.6" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <input type="text" id="prdPopFirmname" name="firmname" placeholder="Enter your firm / company name">
                            </div>
                            <span class="prd_pop_err" data-err="firmname"></span>
                        </div>

                        {{-- ROW 2 LEFT: Email Address * --}}
                        <div class="prd_pop_field">
                            <label for="prdPopEmail" class="prd_pop_label">Email Address <span class="prd_pop_req">*</span></label>
                            <div class="prd_pop_input">
                                <span class="prd_pop_in_icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke="#E9680A" stroke-width="1.8"/>
                                        <path d="M4.5 6.8L12 12.8L19.5 6.8" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <input type="email" id="prdPopEmail" name="emailadd" placeholder="Enter your email address" required>
                            </div>
                            <span class="prd_pop_err" data-err="emailadd"></span>
                        </div>

                        {{-- ROW 2 RIGHT: Phone Number * --}}
                        <div class="prd_pop_field">
                            <label for="prdPopPhone" class="prd_pop_label">Phone Number <span class="prd_pop_req">*</span></label>
                            <div class="prd_pop_input">
                                <span class="prd_pop_in_icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.4 3.5H8.8C9.3 3.5 9.75 3.85 9.85 4.35L10.65 7.95C10.74 8.38 10.55 8.82 10.18 9.05L8.35 10.15C9.5 12.5 11.5 14.5 13.85 15.65L14.95 13.82C15.18 13.45 15.62 13.26 16.05 13.35L19.65 14.15C20.15 14.25 20.5 14.7 20.5 15.2V18.6C20.5 19.65 19.6 20.5 18.55 20.42C10.95 19.85 4.15 13.05 3.58 5.45C3.5 4.4 4.35 3.5 5.4 3.5Z" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <input type="tel" id="prdPopPhone" name="phonenumber" placeholder="Enter your phone number" required>
                            </div>
                            <span class="prd_pop_err" data-err="phonenumber"></span>
                        </div>

                        {{-- ROW 3 FULL WIDTH: City * --}}
                        <div class="prd_pop_field is-full">
                            <label for="prdPopCity" class="prd_pop_label">City <span class="prd_pop_req">*</span></label>
                            <div class="prd_pop_input">
                                <span class="prd_pop_in_icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 20.5C12 20.5 18 14.5 18 9.8C18 6.4 15.3 3.7 12 3.7C8.7 3.7 6 6.4 6 9.8C6 14.5 12 20.5 12 20.5Z" stroke="#E9680A" stroke-width="1.8" stroke-linejoin="round"/>
                                        <circle cx="12" cy="9.8" r="2.2" stroke="#E9680A" stroke-width="1.8"/>
                                    </svg>
                                </span>
                                <input type="text" id="prdPopCity" name="city" placeholder="Enter your city" required>
                            </div>
                            <span class="prd_pop_err" data-err="city"></span>
                        </div>

                        {{-- ROW 4 FULL WIDTH: Your Requirements * --}}
                        <div class="prd_pop_field is-full">
                            <label for="prdPopReq" class="prd_pop_label">Your Requirements <span class="prd_pop_req">*</span></label>
                            <div class="prd_pop_input prd_pop_textarea_wrap">
                                <textarea id="prdPopReq" name="requirement" rows="3" required>Interested in {{ $product->name }} ({{ $categoryDisplayName }})</textarea>
                            </div>
                            <span class="prd_pop_err" data-err="requirement"></span>
                        </div>
                    </div>

                    <div id="prdPopAlert" class="prd_pop_alert" role="status"></div>

                    <div class="prd_pop_submit_wrap">
                        <button type="submit" id="prdPopSubmitBtn" class="prd_pop_submit_btn">
                            <span>{{ $prdModalSec?->button_text ?: 'SUBMIT ENQUIRY' }}</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Decorative Bottom Peach & Cream Curves --}}
            <svg class="prd_popup_bottom_waves" viewBox="0 0 575 72" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M0 16C95 22 145 58 260 54C380 50 470 18 575 24V72H0V16Z" fill="#FADEC4" fill-opacity="0.72"/>
                <path d="M0 38C125 46 195 16 320 34C435 50 510 56 575 34V72H0V38Z" fill="#F5C69A" fill-opacity="0.58"/>
            </svg>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const galleryImages = @json($galleryImages->values());
    if (!galleryImages.length) return;

    let currentIdx = 0;
    const mainImg = document.getElementById('prdMainImg');
    const thumbBtns = document.querySelectorAll('#prdThumbList .prd_thumb_btn');
    const prevBtn = document.getElementById('prdThumbPrev');
    const nextBtn = document.getElementById('prdThumbNext');
    const expandBtn = document.getElementById('prdExpandBtn');

    const lbModalEl = document.getElementById('prdLightboxModal');
    const lbImg = document.getElementById('prdLbImg');
    const lbCaption = document.getElementById('prdLbCaption');
    const lbPrev = document.getElementById('prdLbPrev');
    const lbNext = document.getElementById('prdLbNext');

    function setActive(idx) {
        currentIdx = (idx + galleryImages.length) % galleryImages.length;
        const item = galleryImages[currentIdx];

        if (mainImg) {
            mainImg.style.opacity = '0.65';
            mainImg.src = item.url;
            mainImg.alt = item.alt;
            requestAnimationFrame(() => {
                mainImg.style.opacity = '1';
            });
        }

        thumbBtns.forEach((btn) => {
            const bIdx = Number(btn.getAttribute('data-idx'));
            btn.classList.toggle('is-active', bIdx === currentIdx);
        });

        if (lbImg) {
            lbImg.src = item.url;
            lbImg.alt = item.alt;
        }
        if (lbCaption) {
            lbCaption.textContent = item.alt;
        }
    }

    thumbBtns.forEach((btn) => {
        btn.addEventListener('click', function () {
            setActive(Number(btn.getAttribute('data-idx')));
        });
    });

    if (prevBtn) prevBtn.addEventListener('click', () => setActive(currentIdx - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => setActive(currentIdx + 1));

    if (expandBtn && lbModalEl) {
        expandBtn.addEventListener('click', function () {
            setActive(currentIdx);
            if (typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(lbModalEl).show();
            }
        });
    }

    if (lbPrev) lbPrev.addEventListener('click', () => setActive(currentIdx - 1));
    if (lbNext) lbNext.addEventListener('click', () => setActive(currentIdx + 1));

    // Product Enquiry Popup Modal logic
    const enqModal = document.getElementById('productenquiry');
    const enqForm = document.getElementById('prdEnquiryForm');
    if (enqModal && enqForm) {
        const titleNameEl = document.getElementById('prdPopTitleName');
        const prodIdInput = document.getElementById('prdPopProductId');
        const prodNameInput = document.getElementById('prdPopProductName');
        const catInput = document.getElementById('prdPopCategory');
        const reqTextarea = document.getElementById('prdPopReq');
        const alertBox = document.getElementById('prdPopAlert');
        const submitBtn = document.getElementById('prdPopSubmitBtn');

        function clearErrors() {
            enqForm.querySelectorAll('.prd_pop_err').forEach((el) => { el.textContent = ''; });
            enqForm.querySelectorAll('.prd_pop_input').forEach((box) => box.classList.remove('is-invalid'));
            if (alertBox) {
                alertBox.className = 'prd_pop_alert';
                alertBox.textContent = '';
            }
        }

        function setFieldError(fieldName, message) {
            const errEl = enqForm.querySelector(`.prd_pop_err[data-err="${fieldName}"]`);
            if (errEl) {
                errEl.textContent = message;
                const box = errEl.previousElementSibling;
                if (box && box.classList.contains('prd_pop_input')) {
                    box.classList.add('is-invalid');
                }
            }
        }

        enqModal.addEventListener('show.bs.modal', function (event) {
            document.body.classList.add('prd-modal-blurred');
            clearErrors();

            const trigger = event.relatedTarget;
            if (trigger) {
                const pId = trigger.getAttribute('data-product-id') || prodIdInput.value;
                const pName = trigger.getAttribute('data-product-name') || prodNameInput.value;
                const pCat = trigger.getAttribute('data-product-category') || catInput.value;

                if (titleNameEl) titleNameEl.textContent = pName;
                if (prodIdInput) prodIdInput.value = pId;
                if (prodNameInput) prodNameInput.value = pName;
                if (catInput) catInput.value = pCat;
                if (reqTextarea) reqTextarea.value = `Interested in ${pName} (${pCat})`;
            }
        });

        enqModal.addEventListener('hidden.bs.modal', function () {
            document.body.classList.remove('prd-modal-blurred');
        });

        let isSubmitting = false;
        enqForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (isSubmitting) return;
            clearErrors();

            const fullname = enqForm.querySelector('[name="fullname"]').value.trim();
            const emailadd = enqForm.querySelector('[name="emailadd"]').value.trim();
            const phonenumber = enqForm.querySelector('[name="phonenumber"]').value.trim();
            const city = enqForm.querySelector('[name="city"]').value.trim();
            const requirement = enqForm.querySelector('[name="requirement"]').value.trim();

            let hasError = false;
            if (!fullname) { setFieldError('fullname', 'Full Name is required.'); hasError = true; }
            if (!emailadd || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailadd)) { setFieldError('emailadd', 'Please enter a valid email address.'); hasError = true; }
            const phoneNorm = phonenumber.replace(/[\s\-()]/g, '');
            if (!/^(?:\+?91|0)?[6-9]\d{9}$/.test(phoneNorm)) { setFieldError('phonenumber', 'Please enter a valid 10-digit Indian mobile number.'); hasError = true; }
            if (!city) { setFieldError('city', 'City is required.'); hasError = true; }
            if (!requirement) { setFieldError('requirement', 'Your Requirements are required.'); hasError = true; }

            if (hasError) return;

            isSubmitting = true;
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('is-loading');
            }

            try {
                const res = await fetch(enqForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(enqForm),
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    const keepProdId = prodIdInput.value;
                    const keepProdName = prodNameInput.value;
                    const keepCat = catInput.value;
                    enqForm.reset();
                    prodIdInput.value = keepProdId;
                    prodNameInput.value = keepProdName;
                    catInput.value = keepCat;
                    reqTextarea.value = `Interested in ${keepProdName} (${keepCat})`;

                    alertBox.className = 'prd_pop_alert is-success';
                    alertBox.textContent = data.message || 'Thank you for your enquiry. We will get back to you soon.';
                } else {
                    if (data.errors) {
                        Object.entries(data.errors).forEach(([key, msgs]) => {
                            if (msgs && msgs.length) setFieldError(key, msgs[0]);
                        });
                    }
                    alertBox.className = 'prd_pop_alert is-error';
                    alertBox.textContent = data.message || 'Please check the highlighted fields.';
                }
            } catch (err) {
                alertBox.className = 'prd_pop_alert is-error';
                alertBox.textContent = 'Network error. Please try again.';
            } finally {
                isSubmitting = false;
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('is-loading');
                }
            }
        });
    }
});
</script>
@endpush
