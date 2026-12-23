@props(['section' => null])

@php
    $sec = $section ?? \App\Services\CmsService::section('signature_collection');
@endphp

@if($sec && ($sec->is_active ?? true))
<div class="signature_collection_section">
    <div class="container">
        <div class="signature_header">
            @if($sec->eyebrow)
                <p class="signature_eyebrow">{{ $sec->eyebrow }}</p>
            @endif
            @if($sec->title)
                <h2 class="signature_title">{{ $sec->title }}</h2>
            @endif
        </div>

        <div class="signature_banner_wrap">
            <img src="{{ \App\Services\CmsService::assetUrl($sec->image_path ?? '', 'assets/images/banners/signature-collection.jpg') }}" alt="{{ ($sec->image_alt ?: null) ?? ($sec->title ?: 'Jisa Decor Signature Collection') }}">
        </div>

        @if($sec->description)
            <p class="signature_desc">{{ $sec->description }}</p>
        @endif

        @if($sec->button_text)
            <a href="{{ url($sec->button_url ?: '/products?series=signature') }}" class="signature_cta_link">
                <span class="signature_cta_text">{{ $sec->button_text }}</span>
                <span class="discover_arrow_badge" aria-hidden="true">
                    <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </a>
        @endif
    </div>
</div>
@endif
