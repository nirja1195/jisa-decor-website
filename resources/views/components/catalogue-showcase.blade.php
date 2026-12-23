@props(['section' => null])

@php
    $sec = $section ?? \App\Services\CmsService::section('download_catalogue');
    $catFeatures = collect($sec->items ?? [])
        ->filter(fn ($f) => ($f['is_active'] ?? true) && !empty($f['title']))
        ->values();

    $rawHeading = trim((string) ($sec->title ?: "Explore Our\nFurniture Catalogue"));
    $headingLines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $rawHeading))));
    if (count($headingLines) === 1 && str_contains($rawHeading, 'Furniture Catalogue')) {
        $headingFirst = trim(str_replace('Furniture Catalogue', '', $rawHeading));
        $headingAccent = 'Furniture Catalogue';
    } else {
        $headingFirst = $headingLines[0] ?? 'Explore Our';
        $headingAccent = $headingLines[1] ?? 'Furniture Catalogue';
    }
@endphp

<div class="cat_showcase_section">
    <div class="container">
        <div class="cat_showcase_card">
            <div class="cat_showcase_grid">
                {{-- LEFT COLUMN: Overlapping Catalogue Mockup --}}
                <div class="cat_showcase_left">
                    <div class="cat_orange_blob" aria-hidden="true"></div>
                    <div class="cat_booklets_stage" aria-hidden="true">
                        {{-- Back Booklet --}}
                        <div class="cat_booklet cat_booklet_back">
                            <div class="cat_booklet_header">
                                <span class="cat_booklet_subtitle">Furniture Collection<br>Catalogue</span>
                            </div>
                            <div class="cat_booklet_cover_photo">
                                <img src="{{ \App\Services\CmsService::assetUrl($sec->secondary_image_path ?? '', 'assets/images/categories/explore-bedroom.jpg') }}" alt="">
                                <svg class="cat_booklet_curve" viewBox="0 0 240 40" preserveAspectRatio="none">
                                    <path d="M0,0 L240,0 C175,34 85,38 0,24 Z" fill="#FFFFFF"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Front Booklet --}}
                        <div class="cat_booklet cat_booklet_front">
                            <div class="cat_booklet_header">
                                <span class="cat_booklet_logo">{{ $sec->subtitle ?: 'JISA DECOR.' }}</span>
                                <span class="cat_booklet_subtitle">Furniture Collection<br><small>Catalogue</small></span>
                            </div>
                            <div class="cat_booklet_cover_photo">
                                <img src="{{ \App\Services\CmsService::assetUrl($sec->image_path ?? '', 'assets/images/banners/hero-living-room.jpg') }}" alt="{{ ($sec->image_alt ?: null) ?? 'Jisa Decor Furniture Collection Catalogue Cover' }}">
                                <svg class="cat_booklet_curve" viewBox="0 0 240 44" preserveAspectRatio="none">
                                    <path d="M0,0 L240,0 L240,4 C172,38 78,42 0,26 Z" fill="#FFFFFF"/>
                                </svg>
                                <span class="cat_booklet_corner_accent"></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CENTER COLUMN: Heading, Description & CTA --}}
                <div class="cat_showcase_center">
                    <p class="cat_showcase_eyebrow">
                        <span class="cat_showcase_eyebrow_line" aria-hidden="true"></span>{{ $sec->eyebrow ?: 'DOWNLOAD CATALOGUE' }}
                    </p>
                    <h2 class="cat_showcase_heading">
                        {{ $headingFirst }}@if($headingAccent)<br><span>{{ $headingAccent }}</span>@endif
                    </h2>
                    @if($sec->description)
                        <p class="cat_showcase_desc">{{ $sec->description }}</p>
                    @endif
                    @if($sec->button_text)
                        <a href="{{ url($sec->button_url ?: '/catalogue') }}" class="cat_showcase_btn">
                            <svg class="cat_btn_dl_icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M10 3.5V12.5M10 12.5L6.5 9M10 12.5L13.5 9" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.5 13.5V15.5C3.5 16.0523 3.94772 16.5 4.5 16.5H15.5C16.0523 16.5 16.5 16.0523 16.5 15.5V13.5" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>{{ $sec->button_text }}</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>

                {{-- RIGHT COLUMN: 3 Feature Rows --}}
                <div class="cat_showcase_right">
                    @foreach($catFeatures as $cf)
                        <div class="cat_feature_row">
                            <div class="cat_feature_icon" aria-hidden="true">
                                @switch($cf['icon'] ?? 'book')
                                    @case('grid')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="5" y="5" width="7.5" height="7.5" rx="2" stroke="#E56812" stroke-width="1.8"/>
                                            <rect x="15.5" y="5" width="7.5" height="7.5" rx="2" stroke="#E56812" stroke-width="1.8"/>
                                            <rect x="5" y="15.5" width="7.5" height="7.5" rx="2" stroke="#E56812" stroke-width="1.8"/>
                                            <rect x="15.5" y="15.5" width="7.5" height="7.5" rx="2" stroke="#E56812" stroke-width="1.8"/>
                                        </svg>
                                        @break
                                    @case('pdf')
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8 4.5H16.5L21 9V22.5C21 23.33 20.33 24 19.5 24H8.5C7.67 24 7 23.33 7 22.5V6C7 5.17 7.67 4.5 8.5 4.5H8Z" stroke="#E56812" stroke-width="1.8" stroke-linejoin="round"/>
                                            <path d="M16.5 4.5V9H21" stroke="#E56812" stroke-width="1.8" stroke-linejoin="round"/>
                                            <text x="14" y="18.2" text-anchor="middle" fill="#E56812" font-size="6.4" font-weight="700" font-family="sans-serif">PDF</text>
                                        </svg>
                                        @break
                                    @default
                                        <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 7.5C12.2 6.2 9.2 5.6 5.5 6.2C4.95 6.3 4.5 6.75 4.5 7.3V20.5C4.5 21.1 5.05 21.55 5.65 21.45C9.2 20.85 12.1 21.4 14 22.7C15.9 21.4 18.8 20.85 22.35 21.45C22.95 21.55 23.5 21.1 23.5 20.5V7.3C23.5 6.75 23.05 6.3 22.5 6.2C18.8 5.6 15.8 6.2 14 7.5Z" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M14 7.5V22.5" stroke="#E56812" stroke-width="1.8" stroke-linecap="round"/>
                                        </svg>
                                @endswitch
                            </div>
                            <div class="cat_feature_text">{!! nl2br(e($cf['title'])) !!}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
