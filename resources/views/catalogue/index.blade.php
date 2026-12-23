@extends('layouts.app')

@php
    $cataloguePage = ($cmsPages ?? collect())->get('catalogue') ?? \App\Services\CmsService::page('catalogue');
    $catlgOrdered = \App\Services\CmsService::activePageSections('catalogue');
    $catlgGridSec = $catlgOrdered->firstWhere('section_key', 'catalogue_grid');
@endphp

@section('title', ($cataloguePage?->meta_title ?: null) ?? ($cms['catalogue_meta_title'] ?? 'Catalogue – Jisa Decor'))
@section('meta_description', ($cataloguePage?->meta_description ?: null) ?? ($cms['catalogue_meta_description'] ?? ''))
@if(!empty($cataloguePage?->meta_keywords))
    @section('meta_keywords', $cataloguePage->meta_keywords)
@endif

@section('content')
<section class="catlg_page_clone">
    @foreach($catlgOrdered as $section)
        @if($section->section_key === 'catalogue_hero')
            @php
                $chSet = $section->settings ?? [];
                $chTitle = $section->title ?: ($cms['catalogue_hero_title'] ?? 'Catalogue');
            @endphp
            {{-- SECTION 2: HERO BANNER --}}
            <div class="catlg_hero_section">
                <div class="catlg_hero_bg" aria-hidden="true">
                    @if(!empty($section->mobile_image_path) && file_exists(public_path($section->mobile_image_path)))
                        <picture>
                            <source media="(max-width: 767.98px)" srcset="{{ \App\Services\CmsService::assetUrl($section->mobile_image_path) }}">
                            <img src="{{ \App\Services\CmsService::assetUrl($section->image_path ?? ($cms['catalogue_hero_image'] ?? ''), 'assets/images/banners/dealer-hero-sofa.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? 'Jisa Decor Living Room Furniture' }}">
                        </picture>
                    @else
                        <img src="{{ \App\Services\CmsService::assetUrl($section->image_path ?? ($cms['catalogue_hero_image'] ?? ''), 'assets/images/banners/dealer-hero-sofa.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? 'Jisa Decor Living Room Furniture' }}">
                    @endif
                </div>
                <div class="catlg_hero_overlay" aria-hidden="true"></div>

                <div class="container catlg_hero_inner">
                    <h1 class="catlg_hero_title">{{ $chTitle }}</h1>
                    <nav class="catlg_hero_breadcrumbs" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">{{ $chSet['breadcrumb_home'] ?? 'Home' }}</a>
                        <span>/</span>
                        <span>{{ $chTitle }}</span>
                    </nav>
                </div>

                <svg class="catlg_hero_waves" viewBox="0 0 1440 120" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M0 10C90 22 140 86 270 120H0V10Z" fill="#E76A00"/>
                    <path d="M1440 8C1350 22 1300 86 1170 120H1440V8Z" fill="#E76A00"/>
                    <path d="M0 44C95 58 155 110 315 110H1125C1285 110 1345 58 1440 44V120H0V44Z" fill="#FFFAF5"/>
                </svg>
            </div>
        @elseif($section->section_key === 'catalogue_grid')
            {{-- SECTION 3–6: 12 CATALOGUE CARDS (3 COLUMNS x 4 ROWS) --}}
            <div class="catlg_main_wrap">
        <div class="container catlg_grid_container">
            @if(session('error'))
                <div class="alert alert-danger mb-4 text-center">{{ session('error') }}</div>
            @endif

            <div class="catlg_cards_row">
                @foreach($catalogues as $catalogue)
                    <article class="catlg_card">
                        <div class="catlg_card_head">
                            <div class="catlg_card_icon" aria-hidden="true">
                                @switch($catalogue->icon_key ?? 'layers')
                                    @case('layers')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 5L23.5 10L14 15L4.5 10L14 5Z" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M4.5 14.5L14 19.5L23.5 14.5" stroke="#E76A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M4.5 19L14 24L23.5 19" stroke="#E76A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        @break
                                    @case('sparkles')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.5 5L14.4 10.1L19.5 12L14.4 13.9L12.5 19L10.6 13.9L5.5 12L10.6 10.1L12.5 5Z" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M20.5 17L21.5 19.5L24 20.5L21.5 21.5L20.5 24L19.5 21.5L17 20.5L19.5 19.5L20.5 17Z" stroke="#E76A00" stroke-width="1.8" stroke-linejoin="round"/>
                                        </svg>
                                        @break
                                    @case('box')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 4.5L22.5 9.2V18.8L14 23.5L5.5 18.8V9.2L14 4.5Z" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M5.5 9.2L14 14L22.5 9.2M14 14V23.5" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                        </svg>
                                        @break
                                    @case('crown')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5 19.5L6.5 9.5L11.5 14L14 7.5L16.5 14L21.5 9.5L23 19.5H5Z" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M6 22H22" stroke="#E76A00" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                    @case('award')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="14" cy="11.5" r="5.5" stroke="#E76A00" stroke-width="2"/>
                                            <circle cx="14" cy="11.5" r="2.2" stroke="#E76A00" stroke-width="1.8"/>
                                            <path d="M10.8 16.5L9.2 23.5L14 21L18.8 23.5L17.2 16.5" stroke="#E76A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        @break
                                    @case('mirror')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.5 16.5V10.5C9.5 7.5 11.5 5.5 14 5.5C16.5 5.5 18.5 7.5 18.5 10.5V16.5" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                            <rect x="6" y="16.5" width="16" height="5" rx="1" stroke="#E76A00" stroke-width="2"/>
                                            <path d="M8 21.5V23.5M20 21.5V23.5M14 16.5V21.5" stroke="#E76A00" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                    @case('table')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="4.5" y="10" width="19" height="3.5" rx="1" stroke="#E76A00" stroke-width="2"/>
                                            <path d="M7.5 13.5V22M20.5 13.5V22M7.5 18H20.5" stroke="#E76A00" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                    @case('bed')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M4.5 19.5V13.5C4.5 12.4 5.4 11.5 6.5 11.5H21.5C22.6 11.5 23.5 12.4 23.5 13.5V19.5" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M4.5 16.5H23.5M7 11.5V8.5C7 7.7 7.7 7 8.5 7H19.5C20.3 7 21 7.7 21 8.5V11.5M6 19.5V21.5M22 19.5V21.5" stroke="#E76A00" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                    @case('office')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="8.5" y="5.5" width="11" height="8" rx="2" stroke="#E76A00" stroke-width="2"/>
                                            <path d="M6.5 16.5H21.5M14 13.5V22M10 22H18" stroke="#E76A00" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                    @case('temple')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 4.5L21 10.5H7L14 4.5Z" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M8.5 10.5V21.5M19.5 10.5V21.5M6 21.5H22M12 21.5V15.5C12 14.4 12.9 13.5 14 13.5C15.1 13.5 16 14.4 16 15.5V21.5" stroke="#E76A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        @break
                                    @default
                                        {{-- Sofa Icon --}}
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.5 13V9.5C6.5 8.1 7.6 7 9 7H19C20.4 7 21.5 8.1 21.5 9.5V13" stroke="#E76A00" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M4.5 14.5C4.5 13.4 5.4 12.5 6.5 12.5C7.6 12.5 8.5 13.4 8.5 14.5V16H19.5V14.5C19.5 13.4 20.4 12.5 21.5 12.5C22.6 12.5 23.5 13.4 23.5 14.5V19H4.5V14.5Z" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M6.5 19V21.5M21.5 19V21.5" stroke="#E76A00" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                @endswitch
                            </div>

                            <span class="catlg_card_vdiv" aria-hidden="true"></span>

                            <h2 class="catlg_card_title">{{ $catalogue->display_title }}</h2>
                        </div>

                        <div class="catlg_card_media">
                            <img src="{{ asset($catalogue->cover_image_path) }}" alt="{{ $catalogue->display_title }}">
                        </div>

                        <div class="catlg_card_cta">
                            @php
                                $titleWithoutSuffix = trim((string) preg_replace('/\s+Catalogue$/i', '', $catalogue->display_title));
                            @endphp
                            <button
                                type="button"
                                class="catlg_download_btn js-open-catlg-popup"
                                data-catalogue-id="{{ $catalogue->id }}"
                                data-title-prefix="{{ $titleWithoutSuffix }}"
                                data-full-title="{{ $catalogue->display_title }}"
                                data-post-url="{{ route('catalogue.download', $catalogue) }}"
                            >
                                <span class="catlg_btn_dl_badge" aria-hidden="true">
                                    <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="10" cy="10" r="8.5" stroke="#FFFFFF" stroke-width="1.5"/>
                                        <path d="M10 6.2V12.5M10 12.5L7.4 10M10 12.5L12.6 10" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span>{{ $section->button_text ?: ($cms['catalogue_download_btn_text'] ?? 'DOWNLOAD NOW') }}</span>
                                <span class="catlg_btn_arrow" aria-hidden="true">&rarr;</span>
                            </button>
                        </div>

                        {{-- Decorative Card Bottom Wave --}}
                        <svg class="catlg_card_waves" viewBox="0 0 410 120" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M0 38C125 22 230 68 320 56C365 50 390 36 410 22V120H0V38Z" fill="#FCE8D5" fill-opacity="0.72"/>
                            <path d="M0 78C145 96 260 105 410 74V120H0V78Z" fill="#FAD7B8" fill-opacity="0.68"/>
                        </svg>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Subtle Page Bottom Wave Decoration --}}
        <svg class="catlg_page_bottom_wave" viewBox="0 0 1440 90" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M0 24C210 72 470 76 720 42C975 8 1220 22 1440 60V90H0V24Z" fill="#FCE8D5" fill-opacity="0.72"/>
            <path d="M0 54C280 20 560 88 920 64C1160 48 1315 24 1440 16V90H0V54Z" fill="#F8D2B0" fill-opacity="0.5"/>
        </svg>
    </div>
        @endif
    @endforeach
</section>

{{-- CUSTOM CATALOGUE DOWNLOAD DETAILS POPUP MODAL --}}
<div id="catlgDlOverlay" class="catlg_dl_overlay" role="dialog" aria-modal="true" aria-labelledby="catlgDlHeading" hidden>
    <div class="catlg_dl_dialog">
        <div class="catlg_dl_inner">
            <div class="catlg_dl_header">
                <div class="catlg_dl_title_group">
                    <div class="catlg_dl_icon_box" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 7.5C5 6.4 5.9 5.5 7 5.5H12.5C14.4 5.5 16 7.1 16 9V25.5C15.1 24.4 13.7 23.8 12.2 23.8H7C5.9 23.8 5 22.9 5 21.8V7.5Z" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M27 7.5C27 6.4 26.1 5.5 25 5.5H19.5C17.6 5.5 16 7.1 16 9V25.5C16.9 24.4 18.3 23.8 19.8 23.8H25C26.1 23.8 27 22.9 27 21.8V7.5Z" stroke="#E76A00" stroke-width="2" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <span class="catlg_dl_vdiv" aria-hidden="true"></span>
                    <h2 id="catlgDlHeading" class="catlg_dl_heading">
                        <span id="catlgDlTitlePrefix">ISI Full Laminate</span> <span class="catlg_dl_heading_accent">Catalogue</span>
                    </h2>
                </div>

                <button type="button" id="catlgDlCloseBtn" class="catlg_dl_close" aria-label="Close popup">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M6.5 6.5L17.5 17.5M17.5 6.5L6.5 17.5" stroke="#E76A00" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            <p class="catlg_dl_subtitle">{{ $catlgGridSec?->subtitle ?: ($cms['catalogue_modal_subtitle'] ?? 'Enter your details below to download the PDF catalogue.') }}</p>

            <div id="catlgDlAlert" class="catlg_dl_alert" role="status" hidden></div>

            <form id="catlgDlForm" class="catlg_dl_form" method="POST" action="" novalidate>
                @csrf
                <input type="hidden" name="catalogue_id" id="catlgDlCatalogueId" value="">

                <div class="catlg_dl_field">
                    <label for="catlgDlName" class="catlg_dl_label">Full Name <span class="catlg_dl_req">*</span></label>
                    <div class="catlg_dl_input_shell" data-field="name">
                        <span class="catlg_dl_input_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8.2" r="3.8" stroke="#E76A00" stroke-width="1.9"/>
                                <path d="M5 19.5C5.7 15.8 8.5 14 12 14C15.5 14 18.3 15.8 19 19.5" stroke="#E76A00" stroke-width="1.9" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="catlgDlName"
                            name="name"
                            class="catlg_dl_input"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            required
                        >
                    </div>
                    <p class="catlg_dl_error" data-error-for="name" hidden></p>
                </div>

                <div class="catlg_dl_field">
                    <label for="catlgDlPhone" class="catlg_dl_label">Phone Number <span class="catlg_dl_req">*</span></label>
                    <div class="catlg_dl_input_shell" data-field="phone">
                        <span class="catlg_dl_input_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.6 4.8H9.8L11.2 8.4L9.3 10.1C10.5 12.4 11.6 13.5 13.9 14.7L15.6 12.8L19.2 14.2V17.4C19.2 18.4 18.3 19.2 17.3 19.1C10.4 18.4 5.6 13.6 4.9 6.7C4.8 5.7 5.6 4.8 6.6 4.8Z" stroke="#E76A00" stroke-width="1.85" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <input
                            type="tel"
                            id="catlgDlPhone"
                            name="phone"
                            class="catlg_dl_input"
                            placeholder="Enter your phone number"
                            inputmode="tel"
                            autocomplete="tel"
                            maxlength="16"
                            required
                        >
                    </div>
                    <p class="catlg_dl_error" data-error-for="phone" hidden></p>
                </div>

                <div class="catlg_dl_field">
                    <label for="catlgDlCity" class="catlg_dl_label">City <span class="catlg_dl_req">*</span></label>
                    <div class="catlg_dl_input_shell" data-field="city">
                        <span class="catlg_dl_input_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 20.5C12 20.5 18 14.6 18 9.8C18 6.4 15.3 3.8 12 3.8C8.7 3.8 6 6.4 6 9.8C6 14.6 12 20.5 12 20.5Z" stroke="#E76A00" stroke-width="1.85" stroke-linejoin="round"/>
                                <circle cx="12" cy="9.8" r="2.2" stroke="#E76A00" stroke-width="1.85"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="catlgDlCity"
                            name="city"
                            class="catlg_dl_input"
                            placeholder="Enter your city"
                            autocomplete="address-level2"
                            required
                        >
                    </div>
                    <p class="catlg_dl_error" data-error-for="city" hidden></p>
                </div>

                <div class="catlg_dl_submit_wrap">
                    <button type="submit" id="catlgDlSubmitBtn" class="catlg_dl_submit_btn">
                        <svg class="catlg_dl_btn_dl_icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 4.5V15.5M12 15.5L7.8 11.3M12 15.5L16.2 11.3M5 17.5V19C5 19.6 5.4 20 6 20H18C18.6 20 19 19.6 19 19V17.5" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span id="catlgDlSubmitLabel">{{ $cms['catalogue_modal_submit_text'] ?? 'DOWNLOAD PDF' }}</span>
                        <span class="catlg_dl_btn_arrow" aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Decorative Bottom Waves Inside Modal --}}
        <svg class="catlg_dl_waves" viewBox="0 0 1110 210" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M0 135C220 92 435 165 650 154C825 145 965 72 1110 18V210H0V135Z" fill="#FCE5CF" fill-opacity="0.72"/>
            <path d="M295 210C485 168 680 185 885 130C975 106 1045 72 1110 42V210H295Z" fill="#FAD2AD" fill-opacity="0.68"/>
            <path d="M620 210C785 194 940 160 1110 78V210H620Z" fill="#F29434" fill-opacity="0.86"/>
        </svg>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const overlay = document.getElementById('catlgDlOverlay');
    const closeBtn = document.getElementById('catlgDlCloseBtn');
    const form = document.getElementById('catlgDlForm');
    const titlePrefixEl = document.getElementById('catlgDlTitlePrefix');
    const catalogueIdInput = document.getElementById('catlgDlCatalogueId');
    const nameInput = document.getElementById('catlgDlName');
    const phoneInput = document.getElementById('catlgDlPhone');
    const cityInput = document.getElementById('catlgDlCity');
    const alertBox = document.getElementById('catlgDlAlert');
    const submitBtn = document.getElementById('catlgDlSubmitBtn');
    const submitLabel = document.getElementById('catlgDlSubmitLabel');
    const triggers = document.querySelectorAll('.js-open-catlg-popup');

    if (!overlay || !form) return;

    let isSubmitting = false;

    function clearErrors() {
        form.querySelectorAll('.catlg_dl_error').forEach((el) => {
            el.textContent = '';
            el.hidden = true;
        });
        form.querySelectorAll('.catlg_dl_input_shell').forEach((shell) => {
            shell.classList.remove('is-invalid');
        });
        alertBox.textContent = '';
        alertBox.className = 'catlg_dl_alert';
        alertBox.hidden = true;
    }

    function setFieldError(field, message) {
        const shell = form.querySelector('.catlg_dl_input_shell[data-field="' + field + '"]');
        const err = form.querySelector('.catlg_dl_error[data-error-for="' + field + '"]');
        if (shell) shell.classList.add('is-invalid');
        if (err) {
            err.textContent = message;
            err.hidden = false;
        }
    }

    function showAlert(type, message) {
        alertBox.textContent = message;
        alertBox.className = 'catlg_dl_alert is-' + type;
        alertBox.hidden = false;
    }

    function openModal(btn) {
        form.reset();
        clearErrors();
        isSubmitting = false;
        submitBtn.disabled = false;
        submitLabel.textContent = 'DOWNLOAD PDF';

        const catId = btn.dataset.catalogueId || '';
        const prefix = btn.dataset.titlePrefix || 'ISI Full Laminate';
        const postUrl = btn.dataset.postUrl || '';

        catalogueIdInput.value = catId;
        titlePrefixEl.textContent = prefix;
        form.action = postUrl;

        overlay.hidden = false;
        document.body.classList.add('catlg-modal-open');
        setTimeout(() => nameInput.focus(), 40);
    }

    function closeModal() {
        if (isSubmitting) return;
        overlay.hidden = true;
        document.body.classList.remove('catlg-modal-open');
        clearErrors();
    }

    triggers.forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn));
    });

    closeBtn.addEventListener('click', closeModal);

    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !overlay.hidden) {
            closeModal();
        }
    });

    function validateClient() {
        clearErrors();
        let valid = true;

        const nameVal = nameInput.value.trim();
        const phoneRaw = phoneInput.value.trim();
        const cityVal = cityInput.value.trim();

        if (nameVal.length < 2) {
            setFieldError('name', 'Please enter your full name.');
            valid = false;
        }

        if (!phoneRaw) {
            setFieldError('phone', 'Please enter your mobile number.');
            valid = false;
        } else if (/[a-zA-Z]/.test(phoneRaw)) {
            setFieldError('phone', 'Phone number must not contain letters.');
            valid = false;
        } else {
            let digits = phoneRaw.replace(/[\s\-()]+/g, '');
            if (digits.startsWith('+91')) {
                digits = digits.slice(3);
            }
            if (!/^[6-9]\d{9}$/.test(digits)) {
                setFieldError('phone', 'Please enter a valid 10-digit Indian mobile number (with optional +91).');
                valid = false;
            }
        }

        if (cityVal.length < 2) {
            setFieldError('city', 'Please enter your city.');
            valid = false;
        }

        return valid;
    }

    function triggerDownload(url, filename) {
        const link = document.createElement('a');
        link.href = url;
        if (filename) link.download = filename;
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        link.remove();
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (isSubmitting) return;
        if (!validateClient()) return;

        isSubmitting = true;
        submitBtn.disabled = true;
        submitLabel.textContent = 'PREPARING PDF...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {
                if (data.errors) {
                    Object.entries(data.errors).forEach(([field, msgs]) => {
                        if (Array.isArray(msgs) && msgs.length) {
                            setFieldError(field, msgs[0]);
                        }
                    });
                }
                showAlert('error', data.message || 'Unable to process your request. Please check your details.');
                return;
            }

            showAlert('success', data.message || 'Thank you! Your catalogue PDF download has started.');
            if (data.download_url) {
                triggerDownload(data.download_url, data.filename || '');
            }
        } catch (err) {
            showAlert('error', 'Network error occurred while preparing your catalogue. Please try again.');
        } finally {
            isSubmitting = false;
            submitBtn.disabled = false;
            submitLabel.textContent = 'DOWNLOAD PDF';
        }
    });
})();
</script>
@endpush
