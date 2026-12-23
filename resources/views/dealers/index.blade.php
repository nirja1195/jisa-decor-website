@extends('layouts.app')

@php
    $dealerPage = ($cmsPages ?? collect())->get('dealer') ?? \App\Services\CmsService::page('dealer');
    $dealerOrdered = \App\Services\CmsService::activePageSections('dealer');
@endphp

@section('title', ($dealerPage?->meta_title ?: null) ?? ($cms['dealer_meta_title'] ?? 'Dealer – Jisa Decor'))
@section('meta_description', ($dealerPage?->meta_description ?: null) ?? ($cms['dealer_meta_description'] ?? ''))
@if(!empty($dealerPage?->meta_keywords))
    @section('meta_keywords', $dealerPage->meta_keywords)
@endif

@section('content')
<section class="dlr_page_clone">
    @foreach($dealerOrdered as $section)
        @if($section->section_key === 'dealer_hero')
            @php
                $dhSet = $section->settings ?? [];
                $dhTitle = $section->title ?: ($cms['dealer_hero_title'] ?? 'Dealer');
            @endphp
            {{-- SECTION 2: HERO BANNER --}}
            <div class="dlr_hero_section">
                <div class="dlr_hero_bg" aria-hidden="true">
                    @if(!empty($section->mobile_image_path) && file_exists(public_path($section->mobile_image_path)))
                        <picture>
                            <source media="(max-width: 767.98px)" srcset="{{ \App\Services\CmsService::assetUrl($section->mobile_image_path) }}">
                            <img src="{{ \App\Services\CmsService::assetUrl($section->image_path ?? ($cms['dealer_hero_image'] ?? ''), 'assets/images/banners/dealer-hero-sofa.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? 'Jisa Decor Living Room' }}">
                        </picture>
                    @else
                        <img src="{{ \App\Services\CmsService::assetUrl($section->image_path ?? ($cms['dealer_hero_image'] ?? ''), 'assets/images/banners/dealer-hero-sofa.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? 'Jisa Decor Living Room' }}">
                    @endif
                </div>
                <div class="dlr_hero_overlay" aria-hidden="true"></div>

                <div class="container dlr_hero_inner">
                    <h1 class="dlr_hero_title">{{ $dhTitle }}</h1>
                    <nav class="dlr_hero_breadcrumbs" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">{{ $dhSet['breadcrumb_home'] ?? 'Home' }}</a>
                        <span>/</span>
                        <span>{{ $dhTitle }}</span>
                    </nav>
                </div>

                {{-- Smooth Left & Right Curved Orange + Cream Wave Transition --}}
                <svg class="dlr_hero_bottom_waves" viewBox="0 0 1440 120" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M0 10C75 18 110 88 210 120H0V10Z" fill="#F08B23"/>
                    <path d="M1440 8C1360 18 1310 86 1210 120H1440V8Z" fill="#F08B23"/>
                    <path d="M0 38C85 52 135 112 290 112H1150C1305 112 1355 52 1440 38V120H0V38Z" fill="#FDFBF7"/>
                </svg>
            </div>
        @elseif($section->section_key === 'dealer_directory')
            @php $ddSet = $section->settings ?? []; @endphp
            {{-- SECTION 3–10: FIND YOUR DEALER, FILTERS, TWO-SECTION CARDS & PAGINATION --}}
            <div class="dlr_directory_wrap">
                <svg class="dlr_bottom_peach_wave" viewBox="0 0 1440 140" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M0 140H1440V22C1270 98 1030 112 720 112C430 112 180 124 0 140Z" fill="#FCEAD7" fill-opacity="0.58"/>
                </svg>

                <div class="container dlr_directory_container">
                    {{-- SECTION 3: FIND YOUR DEALER HEADING --}}
                    <div class="dlr_section_head">
                        <div class="dlr_heading_row">
                            <span class="dlr_heading_line" aria-hidden="true"></span>
                            <h2 class="dlr_main_heading">{{ $section->title ?: ($cms['dealer_section_heading'] ?? 'Find Your Dealer') }}</h2>
                            <span class="dlr_heading_line" aria-hidden="true"></span>
                        </div>
                        <p class="dlr_main_desc">{{ $section->subtitle ?: ($cms['dealer_section_subtitle'] ?? 'Locate our authorized dealers across Madhya Pradesh, Maharashtra, Rajasthan and Gujarat.') }}</p>
                    </div>

                    {{-- SECTION 4: THREE CENTERED STATE FILTER BUTTONS --}}
                    <div class="dlr_state_pills_wrap" role="tablist" aria-label="Filter dealers by state">
                        @foreach($statesMeta as $st)
                            @php $isActive = ($st['key'] === $defaultStateKey); @endphp
                            <button
                                type="button"
                                class="dlr_state_btn {{ $isActive ? 'is-active' : '' }}"
                                data-state-key="{{ $st['key'] }}"
                                role="tab"
                                aria-selected="{{ $isActive ? 'true' : 'false' }}"
                            >
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                <span>{{ $st['label'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    {{-- SECTION 5: FULL-WIDTH CITY DROPDOWN CONTAINER --}}
                    <div class="dlr_city_bar">
                        <label for="dlrCitySelect" class="dlr_city_label">{{ $ddSet['city_label'] ?? ($cms['dealer_city_label'] ?? 'Select your city') }}</label>
                <div class="dlr_city_select_wrap">
                    <select id="dlrCitySelect" class="dlr_city_select" aria-label="Select your city">
                        <option value="">Select your city...</option>
                        <option value="">All Cities</option>
                        @foreach($initialCities as $c)
                            <option value="{{ $c['city_slug'] }}">{{ $c['city'] }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down dlr_select_arrow" aria-hidden="true"></i>
                </div>
            </div>

            {{-- SECTION 6 & 7: 4-COLUMN TWO-SECTION DEALER CARDS (16 INITIAL) --}}
            <div class="dlr_cards_grid" id="dlrCardsGrid">
                @foreach($initialDealers->take(16) as $dealer)
                    @php $telClean = preg_replace('/[^+\d]/', '', $dealer->phone); @endphp
                    <article class="dlr_card">
                        <div class="dlr_card_top">
                            <div class="dlr_card_icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 9.5L5.4 4.5H18.6L20 9.5" stroke="#E56812" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4 9.5C4 11.15 5.34 12.5 7 12.5C8.66 12.5 10 11.15 10 9.5C10 11.15 11.34 12.5 13 12.5C14.66 12.5 16 11.15 16 9.5C16 11.15 17.34 12.5 19 12.5C19.58 12.5 20 12.1 20 9.5" stroke="#E56812" stroke-width="1.75" stroke-linejoin="round"/>
                                    <path d="M5.5 12.3V19.5H18.5V12.3" stroke="#E56812" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.5 19.5V15.2H14.5V19.5" stroke="#E56812" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="dlr_card_top_info">
                                <h3 class="dlr_card_name">{{ $dealer->name }}</h3>
                                <p class="dlr_card_phone_row">
                                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                                    <a href="tel:{{ $telClean }}" class="dlr_card_phone_link">{{ $dealer->phone }}</a>
                                </p>
                            </div>
                        </div>
                        <div class="dlr_card_divider" aria-hidden="true"></div>
                        <div class="dlr_card_bottom">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <span>{{ $dealer->city }} <span class="dlr_card_state">({{ $dealer->state }})</span></span>
                        </div>
                        <span class="dlr_card_corner" aria-hidden="true"></span>
                    </article>
                @endforeach
            </div>

            {{-- Empty State --}}
            <div class="dlr_empty_state d-none" id="dlrEmptyState">
                <i class="fa-solid fa-store-slash" aria-hidden="true"></i>
                <p>{{ $ddSet['empty_text'] ?? 'No authorized dealers found for the selected city.' }}</p>
                <button type="button" class="dlr_reset_btn" id="dlrResetBtn">{{ $ddSet['reset_text'] ?? 'All Cities' }}</button>
            </div>

            {{-- SECTION 10: DEALER COUNT, PAGINATION & LOAD MORE --}}
            @php
                $totalInitial = $initialDealers->count();
                $shownInitial = min(16, $totalInitial);
            @endphp
            <div class="dlr_footer_bar" id="dlrFooterBar">
                <div class="dlr_count_text" id="dlrCountText">
                    Showing 1 – {{ $shownInitial }} of {{ $totalInitial }} Dealers
                </div>

                <div class="dlr_pagination" id="dlrPagination" aria-label="Dealer directory pagination"></div>

                <div class="dlr_load_more_wrap" id="dlrLoadMoreWrap">
                    <button type="button" class="dlr_load_more_btn" id="dlrLoadMoreBtn">
                        <span>{{ $section->button_text ?: ($cms['dealer_load_more_text'] ?? 'Load More') }}</span>
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
        @endif
    @endforeach
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ALL_DEALERS = @json($dealersPayload);
    const PER_PAGE = 16;

    const stateBtns = document.querySelectorAll('.dlr_state_btn');
    const citySelect = document.getElementById('dlrCitySelect');
    const grid = document.getElementById('dlrCardsGrid');
    const emptyState = document.getElementById('dlrEmptyState');
    const resetBtn = document.getElementById('dlrResetBtn');
    const footerBar = document.getElementById('dlrFooterBar');
    const countText = document.getElementById('dlrCountText');
    const paginationEl = document.getElementById('dlrPagination');
    const loadMoreWrap = document.getElementById('dlrLoadMoreWrap');
    const loadMoreBtn = document.getElementById('dlrLoadMoreBtn');

    const STORE_ICON_SVG = `<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 9.5L5.4 4.5H18.6L20 9.5" stroke="#E56812" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 9.5C4 11.15 5.34 12.5 7 12.5C8.66 12.5 10 11.15 10 9.5C10 11.15 11.34 12.5 13 12.5C14.66 12.5 16 11.15 16 9.5C16 11.15 17.34 12.5 19 12.5C19.58 12.5 20 12.1 20 9.5" stroke="#E56812" stroke-width="1.75" stroke-linejoin="round"/><path d="M5.5 12.3V19.5H18.5V12.3" stroke="#E56812" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 19.5V15.2H14.5V19.5" stroke="#E56812" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>`;

    let activeState = @json($defaultStateKey);
    let selectedCity = '';
    let currentPage = 1;
    let loadMoreMultiplier = 1;

    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function populateCities() {
        const stateDealers = ALL_DEALERS.filter((d) => d.state_tab === activeState);
        const cityMap = new Map();
        stateDealers.forEach((d) => {
            if (!cityMap.has(d.city_slug)) {
                cityMap.set(d.city_slug, d.city);
            }
        });
        const sorted = Array.from(cityMap.entries()).sort((a, b) => a[1].localeCompare(b[1]));
        citySelect.innerHTML = '<option value="">Select your city...</option><option value="">All Cities</option>' +
            sorted.map(([slug, name]) => `<option value="${esc(slug)}">${esc(name)}</option>`).join('');
        selectedCity = '';
    }

    function renderPagination(total, totalPages) {
        if (totalPages <= 1) {
            paginationEl.innerHTML = '';
            return;
        }

        let html = `<button type="button" class="dlr_page_nav" data-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Previous page"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>`;

        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, startPage + 4);
        if (endPage - startPage < 4) {
            startPage = Math.max(1, endPage - 4);
        }

        for (let p = startPage; p <= endPage; p++) {
            html += `<button type="button" class="dlr_page_num ${p === currentPage ? 'is-active' : ''}" data-page="${p}">${p}</button>`;
        }

        html += `<button type="button" class="dlr_page_nav" data-page="${currentPage + 1}" ${currentPage >= totalPages ? 'disabled' : ''} aria-label="Next page"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>`;
        paginationEl.innerHTML = html;
    }

    function render() {
        const filtered = ALL_DEALERS.filter((d) => {
            if (d.state_tab !== activeState) return false;
            if (selectedCity && d.city_slug !== selectedCity) return false;
            return true;
        });

        const total = filtered.length;
        if (total === 0) {
            grid.innerHTML = '';
            emptyState.classList.remove('d-none');
            footerBar.classList.add('d-none');
            return;
        }

        emptyState.classList.add('d-none');
        footerBar.classList.remove('d-none');

        const totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
        if (currentPage > totalPages) currentPage = totalPages;

        const startIdx = (currentPage - 1) * PER_PAGE;
        const endIdx = Math.min(total, startIdx + PER_PAGE * loadMoreMultiplier);
        const visible = filtered.slice(startIdx, endIdx);

        grid.innerHTML = visible.map((d) => {
            const telClean = String(d.phone || '').replace(/[^+\d]/g, '');
            return `
                <article class="dlr_card">
                    <div class="dlr_card_top">
                        <div class="dlr_card_icon" aria-hidden="true">${STORE_ICON_SVG}</div>
                        <div class="dlr_card_top_info">
                            <h3 class="dlr_card_name">${esc(d.name)}</h3>
                            <p class="dlr_card_phone_row">
                                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                                <a href="tel:${esc(telClean)}" class="dlr_card_phone_link">${esc(d.phone)}</a>
                            </p>
                        </div>
                    </div>
                    <div class="dlr_card_divider" aria-hidden="true"></div>
                    <div class="dlr_card_bottom">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <span>${esc(d.city)} <span class="dlr_card_state">(${esc(d.state)})</span></span>
                    </div>
                    <span class="dlr_card_corner" aria-hidden="true"></span>
                </article>
            `;
        }).join('');

        countText.textContent = `Showing ${startIdx + 1} – ${endIdx} of ${total} Dealers`;
        renderPagination(total, totalPages);

        if (total <= PER_PAGE) {
            loadMoreWrap.classList.add('d-none');
        } else {
            loadMoreWrap.classList.remove('d-none');
            if (endIdx >= total) {
                loadMoreBtn.disabled = true;
                loadMoreBtn.classList.add('is-exhausted');
            } else {
                loadMoreBtn.disabled = false;
                loadMoreBtn.classList.remove('is-exhausted');
            }
        }
    }

    stateBtns.forEach((btn) => {
        btn.addEventListener('click', function () {
            stateBtns.forEach((b) => {
                b.classList.remove('is-active');
                b.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('is-active');
            btn.setAttribute('aria-selected', 'true');
            activeState = btn.getAttribute('data-state-key');
            currentPage = 1;
            loadMoreMultiplier = 1;
            populateCities();
            render();
        });
    });

    citySelect.addEventListener('change', function () {
        selectedCity = this.value;
        currentPage = 1;
        loadMoreMultiplier = 1;
        render();
    });

    paginationEl.addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-page]');
        if (!btn || btn.disabled) return;
        currentPage = Number(btn.getAttribute('data-page'));
        loadMoreMultiplier = 1;
        render();
        grid.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

    loadMoreBtn.addEventListener('click', function () {
        loadMoreMultiplier += 1;
        render();
    });

    resetBtn.addEventListener('click', function () {
        citySelect.selectedIndex = 0;
        selectedCity = '';
        currentPage = 1;
        loadMoreMultiplier = 1;
        render();
    });

    render();
});
</script>
@endpush
