@php
    $popularCats = $navCategories->take(8);
    $globalSearchSec = ($cmsGlobal ?? collect())->get('global_search_popup');
    $searchSet = $globalSearchSec?->settings ?? [];
    $searchModalTitle = ($globalSearchSec?->title ?: null) ?? ($cms['search_modal_title'] ?? 'Search Jisa Decor Products');
    $searchModalSubtitle = ($globalSearchSec?->subtitle ?: null) ?? ($cms['search_modal_subtitle'] ?? 'Find your favorite furniture from our premium collections.');
    $searchPlaceholder = $searchSet['search_placeholder'] ?? ($cms['search_input_placeholder'] ?? 'Search sofas, beds, temples, office tables...');
    $searchPopularHeading = $searchSet['popular_heading'] ?? ($cms['search_popular_heading'] ?? 'Popular Categories');
    $quoteModalTitle = $searchSet['quote_title'] ?? ($cms['quote_modal_title'] ?? 'Get a Personalized Quote');
    $quoteModalBtn = ($globalSearchSec?->button_text ?: null) ?? ($cms['quote_modal_button'] ?? 'Submit');

    $globalFooterSec = ($cmsGlobal ?? collect())->get('global_footer');
    $footerSet = $globalFooterSec?->settings ?? [];
    $footerItems = $globalFooterSec?->items ?? [];
    $footerLogoPath = ($globalFooterSec?->image_path ?: null) ?? ($cms['footer_logo_path'] ?? 'assets/images/logo/logo.png');
    $footerCompanyName = ($globalFooterSec?->title ?: null) ?? ($cms['footer_company_name'] ?? 'JISA DECOR – SAINATH WOOD FURNITURE');
    $footerLogoAlt = ($globalFooterSec?->image_alt ?: null) ?? $footerCompanyName;
    $footerAddress = ($globalFooterSec?->description ?: null) ?? ($cms['footer_address'] ?? "Navi Pipar Road, Lalpur, Gujarat,\nIndia - 361170");
    $footerCopyright = ($globalFooterSec?->subtitle ?: null) ?? ($cms['copyright_text'] ?? 'Copyright © 2026 Jisa Decor. All Rights Reserved.');
    $footerUsefulLinks = !empty($footerItems['useful_links']) ? $footerItems['useful_links'] : ($cms['footer_useful_links'] ?? []);
    $footerCategoryLinks = !empty($footerItems['category_links']) ? $footerItems['category_links'] : ($cms['footer_category_links'] ?? []);
    $footerSocialLinks = !empty($footerItems['social_links']) ? $footerItems['social_links'] : ($cms['footer_social_links'] ?? []);
@endphp

@if(!$globalSearchSec || $globalSearchSec->is_active)
<div class="jisa_search_overlay" id="jisaSearchOverlay" role="dialog" aria-modal="true" aria-labelledby="jisaSearchModalTitle" aria-hidden="true">
    <div class="jisa_search_backdrop" id="jisaSearchBackdrop"></div>
    <div class="jisa_search_box" id="jisaSearchBox">
        <button type="button" class="jisa_search_close" id="jisaSearchCloseBtn" aria-label="Close search popup">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>

        <div class="jisa_search_inner">
            {{-- SECTION 3: POPUP HEADER --}}
            <div class="jisa_search_head">
                <div class="jisa_search_badge_icon" aria-hidden="true">
                    <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12.5" cy="12.5" r="7.5" stroke="#E76A00" stroke-width="2.4"/>
                        <path d="M18 18L24 24" stroke="#E76A00" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="jisa_search_head_text">
                    @php
                        $searchTitleHtml = str_contains($searchModalTitle, 'Jisa Decor')
                            ? str_replace('Jisa Decor', '<span>Jisa Decor</span>', e($searchModalTitle))
                            : e($searchModalTitle);
                    @endphp
                    <h2 id="jisaSearchModalTitle">{!! $searchTitleHtml !!}</h2>
                    <p>{{ $searchModalSubtitle }}</p>
                </div>
            </div>

            {{-- SECTION 4: LARGE SEARCH INPUT BAR --}}
            <form class="jisa_search_bar" id="jisaSearchForm" onsubmit="return false;">
                <span class="jisa_search_in_icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="11" cy="11" r="6.8" stroke="#E76A00" stroke-width="2.1"/>
                        <path d="M16.2 16.2L20.5 20.5" stroke="#E76A00" stroke-width="2.1" stroke-linecap="round"/>
                    </svg>
                </span>
                <input
                    type="text"
                    id="jisaSearchInput"
                    class="jisa_search_input"
                    placeholder="{{ $searchPlaceholder }}"
                    data-search-url="{{ route('products.search') }}"
                    autocomplete="off"
                >
                <button type="button" class="jisa_search_clear d-none" id="jisaSearchClear" aria-label="Clear search query">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
                <button type="submit" class="jisa_search_submit" id="jisaSearchSubmit" aria-label="Submit search">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.5" stroke="#FFFFFF" stroke-width="2.2"/>
                        <path d="M16 16L20.2 20.2" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </button>
            </form>

            {{-- SECTION 5 & 6: POPULAR CATEGORIES / DYNAMIC SEARCH RESULTS --}}
            <div class="jisa_search_body" id="jisaSearchResults">
                <div class="jisa_pop_head">
                    <span class="jisa_pop_line" aria-hidden="true"></span>
                    <h3>{{ $searchPopularHeading }}</h3>
                </div>

                <div class="jisa_search_chips">
                    @foreach($popularCats as $cat)
                        @php
                            $chipLabel = $cat->slug === 'isi-full-leminate' ? 'ISI Full Laminate' : $cat->name;
                        @endphp
                        <a href="{{ route('categories.show', $cat->slug) }}" class="jisa_search_chip">
                            <span class="jisa_chip_icon" aria-hidden="true">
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
                                    @default
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="3.5" y="8" width="17" height="3" rx="1" stroke="currentColor" stroke-width="1.75"/>
                                            <path d="M6.5 11L5.5 18.5M17.5 11L18.5 18.5M6.2 14.5H17.8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                                        </svg>
                                @endswitch
                            </span>
                            <span>{{ $chipLabel }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- SECTION 8: BOTTOM DECORATIVE WAVES --}}
        <svg class="jisa_search_waves" viewBox="0 0 1200 105" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M0 44C140 58 235 88 380 86C580 82 785 48 970 28C1075 16 1145 14 1200 22V105H0V44Z" fill="#FCE7D3" fill-opacity="0.72"/>
            <path d="M0 78C260 94 495 82 740 62C930 46 1065 20 1200 6V105H0V78Z" fill="#F8C79B" fill-opacity="0.62"/>
            <path d="M840 105C965 76 1085 46 1200 12V105H840Z" fill="#F4A25D" fill-opacity="0.52"/>
        </svg>
    </div>
</div>

<div class="modal fade" id="sendenquiry" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="sendEnquiryLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered sendenquiry_popup">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="sendEnquiryLabel">{{ $quoteModalTitle }}</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('enquiry.store') }}" method="post" class="js-ajax-form">
                    @csrf
                    <input type="hidden" name="source" value="popup">
                    <div class="mt-3">
                        <label>Full Name</label>
                        <input class="form-control" type="text" name="fullname" required>
                    </div>
                    <div class="mt-3">
                        <label>Firm Name</label>
                        <input class="form-control" type="text" name="firmname" required>
                    </div>
                    <div class="mt-3">
                        <label>Email Address</label>
                        <input class="form-control" type="email" name="emailadd" required>
                    </div>
                    <div class="mt-3">
                        <label>Phone Number</label>
                        <input class="form-control" type="tel" name="phonenumber" required>
                    </div>
                    <div class="mt-3">
                        <label>City</label>
                        <input class="form-control" type="text" name="city" required>
                    </div>
                    <div class="mt-3">
                        <label>Product Category</label>
                        <select class="form-select" name="product" required>
                            <option value="">Select a product...</option>
                            @foreach($navCategories as $cat)
                                <option value="{{ $cat->slug === 'isi-full-leminate' ? 'ISI Full Laminate' : $cat->name }}">{{ $cat->slug === 'isi-full-leminate' ? 'ISI Full Laminate' : $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-3">
                        <label>Your Requirements</label>
                        <textarea class="form-control" rows="3" name="requirement" required></textarea>
                    </div>
                    <button class="btn" type="submit">{{ $quoteModalBtn }}</button>
                    <div class="clearfix"></div>
                    <div class="jisa-alert"></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@if(!$globalFooterSec || $globalFooterSec->is_active)
<footer class="dream_space_footer">
    <x-dream-space-banner />

    <div class="footer_info_section">
        <div id="jisaFestFooterLights" aria-hidden="true"></div>
        <div id="jisaFestFooterCornerLeft" class="fest-corner-deco fest-corner-deco--footer-left" aria-hidden="true"></div>
        <div id="jisaFestFooterCornerRight" class="fest-corner-deco fest-corner-deco--footer-right" aria-hidden="true"></div>
        <div class="container">
            <div class="row g-4 g-lg-5 footer_columns_row">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="footer_themed_box">
                        <a href="{{ route('home') }}" class="footer_logo_link">
                            <img src="{{ \App\Services\CmsService::assetUrl($footerLogoPath, 'assets/images/logo/logo.png') }}" alt="{{ $footerLogoAlt }}" class="footer_brand_logo">
                        </a>
                        <p class="footer_company_name">{{ $footerCompanyName }}</p>

                        <h3 class="footer_col_heading footer_contact_heading">{{ $footerSet['contact_heading'] ?? ($cms['footer_contact_heading'] ?? 'Contact Info') }}</h3>
                        <a href="{{ $footerSet['map_url'] ?? ($cms['map_url'] ?: 'https://maps.app.goo.gl/yndTtF7Yms5EFKjm6?g_st=ic') }}" class="footer_address_link" target="_blank" rel="noopener">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <span>{!! nl2br(e($footerAddress)) !!}</span>
                        </a>
                        <div class="footer_social_links">
                            @foreach($footerSocialLinks as $soc)
                                @if($soc['is_active'] ?? true)
                                    @php
                                        $iconClass = match($soc['platform'] ?? 'globe') {
                                            'facebook' => 'fa-brands fa-facebook-f',
                                            'instagram' => 'fa-brands fa-instagram',
                                            'youtube' => 'fa-brands fa-youtube',
                                            'whatsapp' => 'fa-brands fa-whatsapp',
                                            'linkedin' => 'fa-brands fa-linkedin-in',
                                            'map' => 'fa-solid fa-location-dot',
                                            default => 'fa-solid fa-globe',
                                        };
                                    @endphp
                                    <a href="{{ $soc['url'] }}" target="_blank" rel="noopener" aria-label="{{ $soc['label'] ?? 'Social Link' }}">
                                        <i class="{{ $iconClass }}" aria-hidden="true"></i>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <div class="footer_themed_box">
                        <h3 class="footer_col_heading">{{ $footerSet['useful_heading'] ?? ($cms['footer_useful_heading'] ?? 'Useful links') }}</h3>
                        <ul class="footer_nav_list">
                            @foreach($footerUsefulLinks as $link)
                                @if($link['is_active'] ?? true)
                                    <li><a href="{{ url($link['url']) }}"><i class="fa-solid fa-angle-right" aria-hidden="true"></i>{{ $link['label'] }}</a></li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <div class="footer_themed_box">
                        <h3 class="footer_col_heading">{{ $footerSet['category_heading'] ?? ($cms['footer_category_heading'] ?? 'Category') }}</h3>
                        <ul class="footer_nav_list">
                            @foreach($footerCategoryLinks as $link)
                                @if($link['is_active'] ?? true)
                                    <li><a href="{{ url($link['url']) }}"><i class="fa-solid fa-angle-right" aria-hidden="true"></i>{{ $link['label'] }}</a></li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <div class="footer_themed_box">
                        <h3 class="footer_col_heading">{{ $footerSet['newsletter_heading'] ?? ($cms['footer_newsletter_heading'] ?? 'Lets Start!') }}</h3>
                        <p class="footer_newsletter_desc">{{ $footerSet['newsletter_subtitle'] ?? ($cms['footer_newsletter_subtitle'] ?? 'Subscribe to our newsletter') }}</p>
                        <div class="footer_themed_newsletter">
                            <form method="post" action="{{ route('newsletter.subscribe') }}" class="js-ajax-form">
                                @csrf
                                <input class="footer_newsletter_input" name="ne" id="tnp-1" value="" type="email" placeholder="{{ $footerSet['newsletter_placeholder'] ?? ($cms['footer_newsletter_placeholder'] ?? 'Enter your email') }}" required>
                                <button type="submit" class="btn footer_subscribe_btn" id="subscribe" name="subscribe">{{ $footerSet['newsletter_button'] ?? ($cms['footer_newsletter_button'] ?? 'SUBSCRIBE') }}</button>
                                <div class="jisa-alert"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="jisaFestFooterScene"></div>
    <template id="tplMakarSankrantiFooter"><x-makar-sankranti-footer /></template>
    <template id="tplVasantPanchamiFooter"><x-vasant-panchami-footer /></template>
    <template id="tplMahaShivratriFooter"><x-maha-shivratri-footer /></template>
    <template id="tplHoliFooter"><x-holi-footer /></template>
    <template id="tplRathYatraFooter"><x-rath-yatra-footer /></template>
    <template id="tplRakshaBandhanFooter"><x-raksha-bandhan-footer /></template>
    <template id="tplJanmashtamiFooter"><x-janmashtami-footer /></template>
    <template id="tplGaneshChaturthiFooter"><x-ganesh-chaturthi-footer /></template>
    <template id="tplNavratriFooter"><x-navratri-footer /></template>
    <template id="tplDussehraFooter"><x-dussehra-footer /></template>
    <template id="tplDiwaliFooter"><x-diwali-footer /></template>
    <template id="tplBhaiDoojFooter"><x-bhai-dooj-footer /></template>
    <template id="tplTulsiVivahFooter"><x-tulsi-vivah-footer /></template>
    <template id="tplRepublicDayFooter"><x-republic-day-footer /></template>
    <template id="tplIndependenceDayFooter"><x-independence-day-footer /></template>
    <template id="tplNewYearFooter"><x-new-year-footer /></template>
    <div id="jisaFestFooterGreeting"></div>

    <div class="footer_bottom_bar">
        <div class="container">
            {{ $footerCopyright }}
        </div>
    </div>
</footer>
@endif
