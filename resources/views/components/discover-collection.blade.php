@props(['section' => null])

@php
    $sec = $section ?? \App\Services\CmsService::section('discover_collection');
    $collectionSlides = collect($sec->items ?? [])
        ->filter(fn ($s) => ($s['is_active'] ?? true) && !empty($s['image']))
        ->values();
    if ($collectionSlides->isEmpty()) {
        $collectionSlides = collect([
            ['image' => 'assets/images/banners/hero-living-room.jpg', 'alt' => 'Jisa Decor Luxury Living Room Sofa & Wooden Center Table', 'position' => 'center 82%'],
            ['image' => 'assets/images/banners/banner-big-img2.jpg', 'alt' => 'Jisa Decor Premium Sofa Collection', 'position' => 'center center'],
            ['image' => 'assets/images/banners/banner-big-img1.jpg', 'alt' => 'Jisa Decor Crafted Bedroom Collection', 'position' => 'center center'],
            ['image' => 'assets/images/banners/banner-big-img4.jpg', 'alt' => 'Jisa Decor Center Table Collection', 'position' => 'center center'],
        ]);
    }
    $totalSlides = $collectionSlides->count();
@endphp

<div class="discover_collection_section">
    <div class="container">
        <div class="discover_collection_card" id="discoverCollectionSlider" data-total="{{ $totalSlides }}">
            <div class="discover_progress_bar" id="discoverProgressBar" style="width: 33%;"></div>

            <div class="discover_card_header">
                <a href="{{ url($sec->button_url ?: '/products') }}" class="discover_heading_link">
                    <span class="discover_heading_text">{{ $sec->title ?: 'DISCOVER OUR COLLECTION' }}</span>
                    <span class="discover_arrow_badge" aria-hidden="true">
                        <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </a>

                <div class="discover_counter" aria-live="polite">
                    <span id="discoverCurrentNum">01</span> / {{ str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT) }}
                </div>
            </div>

            <div class="discover_image_frame" title="Click to view next collection">
                <div class="discover_slides_track">
                    @foreach($collectionSlides as $idx => $slide)
                        <div class="discover_slide {{ $idx === 0 ? 'is-active' : '' }}">
                            <img
                                src="{{ \App\Services\CmsService::assetUrl($slide['image'] ?? '', 'assets/images/banners/hero-living-room.jpg') }}"
                                alt="{{ $slide['alt'] ?? 'Jisa Decor Collection' }}"
                                style="object-position: {{ $slide['position'] ?? 'center center' }};"
                            >
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
