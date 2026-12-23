@php
    $dreamSec = ($cmsGlobal ?? collect())->get('dream_space_banner')
        ?? \App\Services\CmsService::pageSection('global', 'dream_space_banner')
        ?? \App\Services\CmsService::section('dream_space_banner');
@endphp

@if($dreamSec && $dreamSec->is_active)
<div class="dream_space_section">
    <div class="container">
        <div class="dream_space_banner">
            <svg class="dream_space_curves" viewBox="0 0 1200 240" preserveAspectRatio="none" aria-hidden="true">
                <path d="M 695 240 C 905 230, 1068 145, 1138 0 L 1200 0 L 1200 240 Z" fill="rgba(255, 255, 255, 0.11)" />
                <path d="M 922 240 C 1018 164, 1085 88, 1152 0 L 1200 0 L 1200 240 Z" fill="rgba(255, 255, 255, 0.09)" />
            </svg>

            <div class="dream_space_content">
                <h2 class="dream_space_heading">{{ $dreamSec->title ?: 'Your dream space starts here.' }}</h2>
                @if($dreamSec->subtitle)
                    <p class="dream_space_subtitle">{{ $dreamSec->subtitle }}</p>
                @endif
                @if($dreamSec->button_text)
                    <a href="{{ url($dreamSec->button_url ?: '/products') }}" class="dream_space_btn">
                        <span>{{ $dreamSec->button_text }}</span>
                        <svg class="dream_space_btn_arrow" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M3.75 9H14.25M14.25 9L9.75 4.5M14.25 9L9.75 13.5" stroke="#26221F" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
