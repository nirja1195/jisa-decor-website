@php
    $globalHeader = ($cmsGlobal ?? collect())->get('global_header');
    $headerSettings = $globalHeader?->settings ?? [];
    $headerLogoPath = ($globalHeader?->image_path ?: null) ?? ($cms['header_logo_path'] ?? '');
    $headerLogoText = ($globalHeader?->title ?: null) ?? ($cms['header_logo_text'] ?? 'JISA DECOR.');
    $headerLogoAlt = ($globalHeader?->image_alt ?: null) ?? ($cms['site_name'] ?? 'Jisa Decor');
    $headerProductLabel = $headerSettings['product_label'] ?? ($cms['header_product_label'] ?? 'Product');
    $headerAllLabel = $headerSettings['all_products_label'] ?? ($cms['header_all_products_label'] ?? 'All Products');
    $headerEnquiryText = ($globalHeader?->button_text ?: null) ?? ($cms['header_enquiry_text'] ?? 'Enquiry');
    $headerEnquiryUrl = ($globalHeader?->button_url ?: null) ?? ($cms['header_enquiry_url'] ?? '/enquiry');
    $rawMenu = !empty($globalHeader?->items) ? $globalHeader->items : ($cms['header_menu_items'] ?? []);
@endphp
@if(!$globalHeader || $globalHeader->is_active)
<header class="jisa-header">
    <div id="jisaFestNavLights" aria-hidden="true"></div>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <div class="jisa-header-inner">
                <a class="navbar-brand jisa-text-logo" href="{{ route('home') }}">
                    <span class="xmas-brand-wrap">
                        <span id="jisaFestBrandAccent" aria-hidden="true"></span>
                        @if(!empty($headerLogoPath) && file_exists(public_path($headerLogoPath)))
                            <img src="{{ asset($headerLogoPath) }}" alt="{{ $headerLogoAlt }}" style="max-height:42px;width:auto;">
                        @else
                            {{ $headerLogoText }}
                        @endif
                        <span id="jisaFestBrandHat" aria-hidden="true"></span>
                    </span>
                </a>

                <div class="d-flex align-items-center gap-3 d-lg-none">
                    <button type="button" class="nav-search-btn" aria-controls="jisaSearchOverlay" aria-expanded="false" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    @php
                        $headerMenuItems = collect($rawMenu)
                            ->filter(fn ($m) => ($m['is_active'] ?? true) && !empty($m['label']) && !empty($m['url']))
                            ->values();
                        $firstHomeItem = $headerMenuItems->first(fn ($m) => trim((string) ($m['url'] ?? '')) === '/');
                        $otherMenuItems = $headerMenuItems->reject(fn ($m) => trim((string) ($m['url'] ?? '')) === '/')->values();
                        $isHomeActive = request()->routeIs('home') || request()->is('/');
                        $isProductActive = request()->routeIs('products.*', 'categories.*');
                    @endphp
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        @if($firstHomeItem)
                            <li class="nav-item">
                                <a class="nav-link {{ $isHomeActive ? 'active nav-link-pill-active' : '' }}" @if($isHomeActive) aria-current="page" @endif href="{{ url($firstHomeItem['url']) }}">{{ $firstHomeItem['label'] }}</a>
                            </li>
                        @endif
                        <li class="nav-item jisa_prd_nav_item" id="jisaPrdNavItem">
                            <button
                                type="button"
                                id="jisaPrdTrigger"
                                class="nav-link jisa_prd_trigger {{ $isProductActive ? 'active nav-link-pill-active' : '' }}"
                                aria-expanded="false"
                                aria-haspopup="true"
                                aria-controls="jisaPrdPanel"
                            >
                                <span>{{ $headerProductLabel }}</span>
                                <i class="fa-solid fa-chevron-down jisa_prd_chev" aria-hidden="true"></i>
                            </button>

                            <div class="jisa_prd_dropdown_panel" id="jisaPrdPanel" role="menu" aria-labelledby="jisaPrdTrigger">
                                <span class="jisa_prd_notch" aria-hidden="true"></span>
                                <div class="jisa_prd_panel_inner">
                                    <a href="{{ route('products.index') }}" class="jisa_prd_all_item" role="menuitem">
                                        <span class="jisa_prd_all_icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="4" y="4" width="6.5" height="6.5" rx="1.5" stroke="#E9680A" stroke-width="1.9"/>
                                                <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5" stroke="#E9680A" stroke-width="1.9"/>
                                                <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5" stroke="#E9680A" stroke-width="1.9"/>
                                                <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5" stroke="#E9680A" stroke-width="1.9"/>
                                            </svg>
                                        </span>
                                        <span class="jisa_prd_all_text">{{ $headerAllLabel }}</span>
                                        <i class="fa-solid fa-chevron-right jisa_prd_all_arrow" aria-hidden="true"></i>
                                    </a>

                                    <ul class="jisa_prd_cat_list">
                                        @foreach($navCategories as $cat)
                                            @php
                                                $catLabel = $cat->slug === 'isi-full-leminate' ? 'ISI Full Laminate' : $cat->name;
                                            @endphp
                                            <li>
                                                <a href="{{ route('categories.show', $cat->slug) }}" class="jisa_prd_cat_item" role="menuitem">
                                                    <span class="jisa_prd_icon_box" aria-hidden="true">
                                                        @switch($cat->slug)
                                                            @case('isi-full-leminate')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M12 4L20 8.5L12 13L4 8.5L12 4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M4 12.5L12 17L20 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M4 16.5L12 21L20 16.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                                @break
                                                            @case('isi-dico-palish')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M10.5 4L12.1 8.4L16.5 10L12.1 11.6L10.5 16L8.9 11.6L4.5 10L8.9 8.4L10.5 4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M17.5 14.5L18.4 16.6L20.5 17.5L18.4 18.4L17.5 20.5L16.6 18.4L14.5 17.5L16.6 16.6L17.5 14.5Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
                                                                </svg>
                                                                @break
                                                            @case('mdf-dico-palish')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M4 9.5L11 5.5L20 10L13 14L4 9.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M4 13L13 17.5L20 13.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M4 16.5L13 21L20 17" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                                @break
                                                            @case('crown')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M4 17.5L3.2 8L8 11.5L12 5.5L16 11.5L20.8 8L20 17.5H4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M5 20H19" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                                                                </svg>
                                                                @break
                                                            @case('prestige')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <circle cx="12" cy="9.5" r="5.5" stroke="currentColor" stroke-width="1.75"/>
                                                                    <path d="M12 6.8L12.8 8.6L14.7 8.8L13.2 10L13.6 11.9L12 10.9L10.4 11.9L10.8 10L9.3 8.8L11.2 8.6L12 6.8Z" stroke="currentColor" stroke-width="1.35" stroke-linejoin="round"/>
                                                                    <path d="M9 14.3L7.8 20.5L12 18.4L16.2 20.5L15 14.3" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                </svg>
                                                                @break
                                                            @case('classic')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M6.5 11.5V8C6.5 6.9 7.4 6 8.5 6H15.5C16.6 6 17.5 6.9 17.5 8V11.5" stroke="currentColor" stroke-width="1.75"/>
                                                                    <path d="M4.5 11.5C3.7 11.5 3 12.2 3 13V16.5C3 17.3 3.7 18 4.5 18H19.5C20.3 18 21 17.3 21 16.5V13C21 12.2 20.3 11.5 19.5 11.5C18.7 11.5 18 12.2 18 13V14.5H6V13C6 12.2 5.3 11.5 4.5 11.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M6 18V20M18 18V20" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                                                                </svg>
                                                                @break
                                                            @case('dressing-table')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <circle cx="12" cy="8.5" r="4.5" stroke="currentColor" stroke-width="1.75"/>
                                                                    <path d="M4.5 14.5H19.5V18H4.5V14.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M6 18V20.5M18 18V20.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                                                                </svg>
                                                                @break
                                                            @case('center-table')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect x="3.5" y="8" width="17" height="3" rx="1" stroke="currentColor" stroke-width="1.75"/>
                                                                    <path d="M6.5 11L5.5 18.5M17.5 11L18.5 18.5M6.2 14.5H17.8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                                                                </svg>
                                                                @break
                                                            @case('single-bed-2-door-side-table')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M4 13.5V9C4 8.2 4.7 7.5 5.5 7.5H18.5C19.3 7.5 20 8.2 20 9V13.5" stroke="currentColor" stroke-width="1.75"/>
                                                                    <path d="M3.5 13.5H20.5V17.5H3.5V13.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M7.5 10.5H11V13.5H7.5V10.5ZM13 10.5H16.5V13.5H13V10.5Z" stroke="currentColor" stroke-width="1.4"/>
                                                                    <path d="M5 17.5V19.5M19 17.5V19.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                                                                </svg>
                                                                @break
                                                            @case('office-table')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect x="8.5" y="4.5" width="7" height="5" rx="0.8" stroke="currentColor" stroke-width="1.6"/>
                                                                    <path d="M12 9.5V11.5M3.5 11.5H20.5V14H3.5V11.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M5.5 14V19.5M18.5 14V19.5M14 14V19.5H18.5" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                                @break
                                                            @case('temple')
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M12 3.5L15 6.5H9L12 3.5Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
                                                                    <path d="M7.5 6.5L12 4.2L16.5 6.5V10.5H7.5V6.5Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
                                                                    <path d="M5.5 10.5H18.5V19.5H5.5V10.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M10 19.5V14.5C10 13.4 10.9 12.5 12 12.5C13.1 12.5 14 13.4 14 14.5V19.5" stroke="currentColor" stroke-width="1.6"/>
                                                                </svg>
                                                                @break
                                                            @default
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M5.5 12V8.5C5.5 7.4 6.4 6.5 7.5 6.5H16.5C17.6 6.5 18.5 7.4 18.5 8.5V12" stroke="currentColor" stroke-width="1.75"/>
                                                                    <path d="M4 12C3.2 12 2.5 12.7 2.5 13.5V17H21.5V13.5C21.5 12.7 20.8 12 20 12C19.2 12 18.5 12.7 18.5 13.5V14.5H5.5V13.5C5.5 12.7 4.8 12 4 12Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                                    <path d="M5 17V19.5M19 17V19.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                                                                </svg>
                                                        @endswitch
                                                    </span>
                                                    <span class="jisa_prd_cat_label">{{ $catLabel }}</span>
                                                    <i class="fa-solid fa-chevron-right jisa_prd_cat_arrow" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                {{-- Decorative Bottom Peach & Orange Waves --}}
                                <svg class="jisa_prd_drop_waves" viewBox="0 0 490 68" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M0 44C120 56 215 18 335 34C415 44 455 24 490 12V68H0V44Z" fill="#FADEC2" fill-opacity="0.72"/>
                                    <path d="M185 68C285 44 385 18 490 6V68H185Z" fill="#F07B22" fill-opacity="0.9"/>
                                </svg>
                            </div>
                        </li>
                        @foreach($otherMenuItems as $menuItem)
                            @php
                                $itemPath = trim((string) parse_url($menuItem['url'], PHP_URL_PATH), '/');
                                $isCurrent = false;
                                if ($itemPath !== '') {
                                    $isCurrent = request()->is($itemPath, $itemPath . '/*');
                                    if (!$isCurrent && ($itemPath === 'dealer' || $itemPath === 'dealers')) {
                                        $isCurrent = request()->routeIs('dealers.*');
                                    } elseif (!$isCurrent && ($itemPath === 'about-us' || $itemPath === 'about')) {
                                        $isCurrent = request()->routeIs('about');
                                    } elseif (!$isCurrent && ($itemPath === 'contact-us' || $itemPath === 'contact')) {
                                        $isCurrent = request()->routeIs('contact.*');
                                    } elseif (!$isCurrent && $itemPath === 'catalogue') {
                                        $isCurrent = request()->routeIs('catalogue.*');
                                    }
                                }
                            @endphp
                            <li class="nav-item">
                                <a class="nav-link {{ $isCurrent ? 'active nav-link-pill-active' : '' }}" @if($isCurrent) aria-current="page" @endif href="{{ url($menuItem['url']) }}">{{ $menuItem['label'] }}</a>
                            </li>
                        @endforeach
                        <li class="nav-item d-none d-lg-flex align-items-center">
                            <button type="button" class="nav-search-btn" aria-controls="jisaSearchOverlay" aria-expanded="false" aria-label="Search">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </li>
                        <li class="nav-item">
                            <a class="nav-enquiry-btn" href="{{ url($headerEnquiryUrl) }}">{{ $headerEnquiryText }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>
@endif
