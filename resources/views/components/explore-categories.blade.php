@props(['section' => null])

@php
    $sec = $section ?? \App\Services\CmsService::section('explore_categories');
    $exploreItems = collect($sec->items ?? [])
        ->filter(fn ($i) => ($i['is_active'] ?? true) && !empty($i['title']) && !empty($i['slug']))
        ->values();
@endphp

<div class="explore_category_section">
    <div class="container">
        <div class="explore_category_header">
            @if($sec->eyebrow)
                <p class="explore_category_eyebrow">{{ $sec->eyebrow }}</p>
            @endif
            @if($sec->title)
                <h2 class="explore_category_title">{{ $sec->title }}</h2>
            @endif
        </div>

        <div class="explore_category_grid">
            @foreach($exploreItems as $item)
                <a href="{{ route('categories.show', $item['slug']) }}" class="explore_category_card">
                    <div class="explore_category_thumb">
                        <img
                            src="{{ \App\Services\CmsService::assetUrl($item['image'] ?? '', 'assets/images/categories/explore-bedroom-showroom.jpg') }}"
                            alt="{{ $item['alt'] ?? $item['title'] }}"
                            @if(!empty($item['position'])) style="object-position: {{ $item['position'] }};" @endif
                        >
                    </div>
                    <h3 class="explore_category_name">{{ $item['title'] }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</div>
