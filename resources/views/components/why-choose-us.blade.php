@props(['section' => null])

@php
    $sec = $section ?? \App\Services\CmsService::section('why_choose_us');
    $features = collect($sec->items ?? [])
        ->filter(fn ($f) => ($f['is_active'] ?? true) && !empty($f['title']))
        ->values();

    $headingText = $sec->title ?: 'What Makes Jisa Decor Different?';
    $headingHtml = str_contains($headingText, 'Jisa Decor')
        ? str_replace('Jisa Decor', '<span>Jisa Decor</span>', e($headingText))
        : e($headingText);
@endphp

<div class="why_clone_section">
    <div class="container">
        <div class="why_clone_header">
            <p class="why_clone_eyebrow">
                <span class="why_clone_eyebrow_line" aria-hidden="true"></span>{{ $sec->eyebrow ?: 'WHY CHOOSE US' }}
            </p>
            <h2 class="why_clone_title">{!! $headingHtml !!}</h2>
            @if($sec->subtitle)
                <p class="why_clone_subtitle">{{ $sec->subtitle }}</p>
            @endif
        </div>

        <div class="why_clone_grid">
            {{-- LEFT COLUMN: Bedroom Furniture Image + Orange Accent --}}
            <div class="why_clone_media_col">
                <div class="why_clone_orange_blob" aria-hidden="true"></div>
                <div class="why_clone_image_card">
                    <img src="{{ \App\Services\CmsService::assetUrl($sec->image_path ?? '', 'assets/images/categories/why-choose-jisa-wall.jpg') }}" alt="{{ ($sec->image_alt ?: null) ?? ($sec->title ?: 'Jisa Decor - Sainath Wood Furniture Brand Wall') }}">
                </div>
            </div>

            {{-- RIGHT COLUMN: Feature Cards --}}
            <div class="why_clone_cards_grid">
                @foreach($features as $feat)
                    <div class="why_clone_card">
                        <div class="why_clone_icon" aria-hidden="true">
                            @switch($feat['icon'] ?? 'award')
                                @case('design')
                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22.5 5.5L26.5 9.5L11.5 24.5L6.5 25.5L7.5 20.5L22.5 5.5Z" stroke="#E56812" stroke-width="1.9" stroke-linejoin="round"/>
                                        <path d="M19.5 8.5L23.5 12.5" stroke="#E56812" stroke-width="1.9" stroke-linecap="round"/>
                                        <path d="M12.5 11.5L8.5 7.5L5.5 10.5L9.5 14.5" stroke="#E56812" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M17.5 16.5L21.5 20.5L18.5 23.5L14.5 19.5" stroke="#E56812" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M21 20L24.5 23.5L21.5 26.5L18 23" stroke="#E56812" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    @break
                                @case('layers')
                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16 5.5L27 11L16 16.5L5 11L16 5.5Z" stroke="#E56812" stroke-width="1.9" stroke-linejoin="round"/>
                                        <path d="M5 16L16 21.5L27 16" stroke="#E56812" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 21L16 26.5L27 21" stroke="#E56812" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    @break
                                @case('badge')
                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16 4.5L18.9 6.2L22.2 5.9L23.5 9L26.5 10.6L25.9 13.9L27.5 16.9L25.3 19.4L25.6 22.7L22.5 24L20.9 26.9L17.6 26.3L14.6 27.9L12.1 25.7L8.8 26L7.5 22.9L4.6 21.3L5.2 18L3.6 15L5.8 12.5L5.5 9.2L8.6 7.9L10.2 5L13.5 5.6L16 4.5Z" stroke="#E56812" stroke-width="1.9" stroke-linejoin="round"/>
                                        <path d="M11.5 16.2L14.6 19.3L20.8 13.1" stroke="#E56812" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    @break
                                @case('handshake')
                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.5 12.5L9.5 8.5L15 11.5H19.5L23.5 8.5L27.5 13L23.5 17.5" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M4.5 12.5L8 17.5L12.5 22C13.3 22.8 14.5 22.8 15.2 22L21.5 16.5L17.5 13.5L14 15.5C13 16 11.8 15.5 11.5 14.5L13.5 11.5" stroke="#E56812" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.5 21L13.5 19M14.5 22.2L16.8 20M17.2 20.5L19.5 18.2" stroke="#E56812" stroke-width="1.7" stroke-linecap="round"/>
                                    </svg>
                                    @break
                                @case('headset')
                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.5 16V14.5C7.5 9.8 11.3 6 16 6C20.7 6 24.5 9.8 24.5 14.5V16" stroke="#E56812" stroke-width="2" stroke-linecap="round"/>
                                        <rect x="5" y="14.5" width="4" height="7" rx="2" stroke="#E56812" stroke-width="1.9"/>
                                        <rect x="23" y="14.5" width="4" height="7" rx="2" stroke="#E56812" stroke-width="1.9"/>
                                        <path d="M25 21.5V23C25 24.65 23.65 26 22 26H17.5" stroke="#E56812" stroke-width="1.9" stroke-linecap="round"/>
                                        <circle cx="16" cy="26" r="1.5" fill="#E56812"/>
                                    </svg>
                                    @break
                                @default
                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="16" cy="12" r="7.5" stroke="#E56812" stroke-width="2"/>
                                        <path d="M16 7.8L17.25 10.35L20.05 10.75L18.02 12.72L18.5 15.5L16 14.18L13.5 15.5L13.98 12.72L11.95 10.75L14.75 10.35L16 7.8Z" stroke="#E56812" stroke-width="1.6" stroke-linejoin="round"/>
                                        <path d="M11.5 18.2L10 27.5L16 24.5L22 27.5L20.5 18.2" stroke="#E56812" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                            @endswitch
                        </div>
                        <h3>{{ $feat['title'] }}</h3>
                        <p>{{ $feat['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
