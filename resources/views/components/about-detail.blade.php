@props(['section' => null])

@php
    $sec = $section ?? \App\Services\CmsService::section('about_jisa');
    $aboutItems = $sec->items ?? [];

    $rawTitle = trim((string) ($sec->title ?: 'About Detail'));
    $titleParts = preg_split('/\s+/', $rawTitle);
    $lastWord = count($titleParts) > 1 ? array_pop($titleParts) : '';
    $firstWords = implode(' ', $titleParts);

    $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) ($sec->description ?? '')))));
    $leadPara = $paragraphs[0] ?? 'Jisa Decor: Transforming Spaces with Timeless Elegance!';
    $bodyParas = array_slice($paragraphs, 1);

    $stripItems = collect($aboutItems['strip'] ?? [])
        ->filter(fn ($st) => ($st['is_active'] ?? true) && !empty($st['title']))
        ->values();
@endphp

<section class="about_clone_section" id="about-detail">
    {{-- Bottom Decorative Pale-Peach / Soft Orange Corner Waves --}}
    <svg class="about_clone_wave about_clone_wave_bl" viewBox="0 0 260 220" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M0 24C75 68 128 136 245 220H0V24Z" fill="#FADEC4" fill-opacity="0.65"/>
        <path d="M0 95C54 128 96 172 152 220H0V95Z" fill="#F6C89E" fill-opacity="0.45"/>
    </svg>
    <svg class="about_clone_wave about_clone_wave_br" viewBox="0 0 260 220" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M260 18C182 72 130 142 18 220H260V18Z" fill="#FADEC4" fill-opacity="0.65"/>
        <path d="M260 92C202 128 164 172 108 220H260V92Z" fill="#F6C89E" fill-opacity="0.45"/>
    </svg>

    <div class="container about_clone_container">
        <div class="about_clone_main_grid">
            {{-- LEFT COLUMN: ABOUT CONTENT --}}
            <div class="about_clone_content">
                <p class="about_clone_eyebrow">
                    <span class="about_clone_eyebrow_line" aria-hidden="true"></span>
                    <span>{{ $sec->eyebrow ?: 'About Us' }}</span>
                </p>

                <h2 class="about_clone_heading">
                    {{ $firstWords }}@if($lastWord !== '') <span>{{ $lastWord }}</span>@endif
                </h2>
                @if($sec->subtitle)
                    <h3 class="about_clone_subtitle">{{ $sec->subtitle }}</h3>
                @endif

                <p class="about_clone_lead">{{ $leadPara }}</p>
                @foreach($bodyParas as $para)
                    <p class="about_clone_para">{{ $para }}</p>
                @endforeach

                @if($sec->button_text)
                    <a href="{{ url($sec->button_url ?: '/about-us') }}" class="about_clone_btn">
                        <span>{{ $sec->button_text }}</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                @endif
            </div>

            {{-- RIGHT COLUMN: ASYMMETRIC 2x2 IMAGE & STATISTICS GRID --}}
            <div class="about_clone_media_grid">
                {{-- Top-Left: Factory Aerial Photo --}}
                <div class="about_grid_cell about_cell_factory">
                    <img src="{{ \App\Services\CmsService::assetUrl($sec->image_path ?? '', 'assets/images/home/about-img1.jpg') }}" alt="{{ ($sec->image_alt ?: null) ?? 'Jisa Decor Furniture Manufacturing Factory' }}">
                </div>

                {{-- Top-Right: Orange Staff Members Card --}}
                <div class="about_grid_cell about_cell_staff">
                    <div class="about_staff_icon" aria-hidden="true">
                        <svg viewBox="0 0 48 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="24" cy="10.5" r="5" stroke="#FFFFFF" stroke-width="2.2"/>
                            <path d="M14.5 29C14.5 23.2 18.8 19.5 24 19.5C29.2 19.5 33.5 23.2 33.5 29" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="11.5" cy="13" r="3.8" stroke="#FFFFFF" stroke-width="2"/>
                            <path d="M4.5 28C4.5 23.8 7.5 20.8 11.5 20.8C13.2 20.8 14.8 21.3 16 22.3" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="36.5" cy="13" r="3.8" stroke="#FFFFFF" stroke-width="2"/>
                            <path d="M43.5 28C43.5 23.8 40.5 20.8 36.5 20.8C34.8 20.8 33.2 21.3 32 22.3" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="about_stat_number">{{ $aboutItems['staff_count'] ?? '150+' }}</div>
                    <div class="about_stat_label">{{ $aboutItems['staff_label'] ?? 'Staff Members' }}</div>
                    <span class="about_stat_line_white" aria-hidden="true"></span>
                </div>

                {{-- Bottom-Left: Dark Chocolate Years Experience Card --}}
                <div class="about_grid_cell about_cell_experience">
                    <div class="about_wreath_stage">
                        <svg class="about_wreath_svg" viewBox="0 0 210 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M98 30L94 42L101 38.5L105 42L109 38.5L116 42L112 30" fill="#F4B323"/>
                            <circle cx="105" cy="18" r="11" fill="#452B1D" stroke="#F4B323" stroke-width="2.4"/>
                            <circle cx="105" cy="18" r="7.5" fill="#F4B323"/>
                            <path d="M105 13L106.4 16L109.7 16.4L107.2 18.6L107.9 21.8L105 20.1L102.1 21.8L102.8 18.6L100.3 16.4L103.6 16L105 13Z" fill="#452B1D"/>
                            <path d="M62 96C42 82 36 56 48 34" stroke="#F4B323" stroke-width="2" stroke-linecap="round"/>
                            <ellipse cx="44" cy="44" rx="4.5" ry="7.5" transform="rotate(-32 44 44)" fill="#F4B323"/>
                            <ellipse cx="38" cy="56" rx="4.5" ry="7.5" transform="rotate(-18 38 56)" fill="#F4B323"/>
                            <ellipse cx="39" cy="69" rx="4.5" ry="7.5" transform="rotate(6 39 69)" fill="#F4B323"/>
                            <ellipse cx="44" cy="81" rx="4.5" ry="7.5" transform="rotate(28 44 81)" fill="#F4B323"/>
                            <ellipse cx="53" cy="91" rx="4.5" ry="7" transform="rotate(48 53 91)" fill="#F4B323"/>
                            <ellipse cx="52" cy="40" rx="3.8" ry="6.2" transform="rotate(14 52 40)" fill="#F4B323"/>
                            <ellipse cx="47" cy="53" rx="3.8" ry="6.2" transform="rotate(24 47 53)" fill="#F4B323"/>
                            <ellipse cx="47" cy="66" rx="3.8" ry="6.2" transform="rotate(40 47 66)" fill="#F4B323"/>
                            <path d="M148 96C168 82 174 56 162 34" stroke="#F4B323" stroke-width="2" stroke-linecap="round"/>
                            <ellipse cx="166" cy="44" rx="4.5" ry="7.5" transform="rotate(32 166 44)" fill="#F4B323"/>
                            <ellipse cx="172" cy="56" rx="4.5" ry="7.5" transform="rotate(18 172 56)" fill="#F4B323"/>
                            <ellipse cx="171" cy="69" rx="4.5" ry="7.5" transform="rotate(-6 171 69)" fill="#F4B323"/>
                            <ellipse cx="166" cy="81" rx="4.5" ry="7.5" transform="rotate(-28 166 81)" fill="#F4B323"/>
                            <ellipse cx="157" cy="91" rx="4.5" ry="7" transform="rotate(-48 157 91)" fill="#F4B323"/>
                            <ellipse cx="158" cy="40" rx="3.8" ry="6.2" transform="rotate(-14 158 40)" fill="#F4B323"/>
                            <ellipse cx="163" cy="53" rx="3.8" ry="6.2" transform="rotate(-24 163 53)" fill="#F4B323"/>
                            <ellipse cx="163" cy="66" rx="3.8" ry="6.2" transform="rotate(-40 163 66)" fill="#F4B323"/>
                        </svg>
                        <div class="about_exp_number">{{ $aboutItems['experience_count'] ?? '21+' }}</div>
                    </div>
                    <div class="about_stat_label">{{ $aboutItems['experience_label'] ?? 'Years Experience' }}</div>
                    <span class="about_stat_line_gold" aria-hidden="true"></span>
                </div>

                {{-- Bottom-Right: Luxury Bedroom Interior Photo --}}
                <div class="about_grid_cell about_cell_bedroom">
                    <img src="{{ \App\Services\CmsService::assetUrl($sec->secondary_image_path ?? '', 'assets/images/home/about-img2.jpg') }}" alt="Jisa Decor Luxury Bedroom Furniture">
                </div>
            </div>
        </div>

        {{-- BOTTOM STATISTICS STRIP --}}
        @if($stripItems->isNotEmpty())
            <div class="about_bottom_strip">
                @foreach($stripItems as $idx => $st)
                    @if($idx > 0)
                        <div class="about_strip_sep" aria-hidden="true"></div>
                    @endif
                    <div class="about_strip_item">
                        <div class="about_strip_icon" aria-hidden="true">
                            @switch($st['icon'] ?? 'factory')
                                @case('users')
                                    <svg viewBox="0 0 48 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="24" cy="10.5" r="4.8" stroke="#E9680A" stroke-width="2"/>
                                        <path d="M14.5 29C14.5 23.2 18.8 19.5 24 19.5C29.2 19.5 33.5 23.2 33.5 29" stroke="#E9680A" stroke-width="2" stroke-linecap="round"/>
                                        <circle cx="11.5" cy="13" r="3.6" stroke="#E9680A" stroke-width="1.9"/>
                                        <path d="M4.5 28C4.5 23.8 7.5 20.8 11.5 20.8C13.2 20.8 14.8 21.3 16 22.3" stroke="#E9680A" stroke-width="1.9" stroke-linecap="round"/>
                                        <circle cx="36.5" cy="13" r="3.6" stroke="#E9680A" stroke-width="1.9"/>
                                        <path d="M43.5 28C43.5 23.8 40.5 20.8 36.5 20.8C34.8 20.8 33.2 21.3 32 22.3" stroke="#E9680A" stroke-width="1.9" stroke-linecap="round"/>
                                    </svg>
                                    @break
                                @case('layers')
                                    <svg viewBox="0 0 42 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21 6L36 13.5L21 21L6 13.5L21 6Z" stroke="#E9680A" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M6 20L21 27.5L36 20" stroke="#E9680A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M6 26.5L21 34L36 26.5" stroke="#E9680A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    @break
                                @case('handshake')
                                    <svg viewBox="0 0 46 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16 14L20.5 10.5C22.2 9.2 24.5 9.2 26.2 10.5L33 15.5L37 13L41 21L36.5 23.5L29 29.5C27.5 30.7 25.4 30.7 23.9 29.5L22.5 28.4M16 14L9 13L5 21L9.5 23.5L13 26.5M16 14L23.5 19.5C24.8 20.5 25 22.3 23.8 23.5L20 27.3M13 26.5L16.5 29.5C17.6 30.4 19.2 30.3 20.1 29.2L22.5 26.5" stroke="#E9680A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    @break
                                @default
                                    <svg viewBox="0 0 44 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 35V19L15 24V19L25 24V15H39V35H5Z" stroke="#E9680A" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M29 15V7H35V15" stroke="#E9680A" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M30 4C30.8 2.5 33 2.5 34 4" stroke="#E9680A" stroke-width="1.8" stroke-linecap="round"/>
                                        <rect x="10" y="27" width="4" height="4" stroke="#E9680A" stroke-width="1.6"/>
                                        <rect x="18" y="27" width="4" height="4" stroke="#E9680A" stroke-width="1.6"/>
                                        <rect x="29" y="23" width="5" height="12" stroke="#E9680A" stroke-width="1.6"/>
                                    </svg>
                            @endswitch
                        </div>
                        <div class="about_strip_text">
                            @if(!empty($st['num']))
                                <span class="about_strip_num">{{ $st['num'] }}</span>
                            @endif
                            <span class="about_strip_title">{!! nl2br(e($st['title'])) !!}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
