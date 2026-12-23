@props(['section' => null, 'items' => null])

@php
    $sec = $section ?? \App\Services\CmsService::section('testimonials');
    $testimonials = $items ?? \App\Services\CmsService::testimonials();

    $headingText = $sec->title ?: 'What Our Customers Say';
    $headingHtml = str_contains($headingText, 'Customers')
        ? str_replace('Customers', '<span>Customers</span>', e($headingText))
        : e($headingText);
@endphp

@if($testimonials->isNotEmpty())
<div class="testi_clone_section" id="testimonialsSection">
    {{-- Ambient Interior Background Decorations --}}
    <div class="testi_bg_sunlight" aria-hidden="true"></div>
    <div class="testi_bg_slats" aria-hidden="true"></div>
    <div class="testi_bg_plant" aria-hidden="true">
        <svg viewBox="0 0 200 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 180C22 128 10 82 -6 46C30 62 56 108 58 180H18Z" fill="#6D7D43" opacity="0.55"/>
            <path d="M44 180C58 122 86 78 128 52C102 96 86 138 82 180H44Z" fill="#7D8E4F" opacity="0.65"/>
            <path d="M26 180C46 136 92 104 148 96C110 128 78 152 62 180H26Z" fill="#899C58" opacity="0.72"/>
            <path d="M5 180C18 142 54 118 98 118C68 140 48 160 38 180H5Z" fill="#5D6B36" opacity="0.5"/>
        </svg>
    </div>
    <div class="testi_bg_sofa" aria-hidden="true">
        <svg viewBox="0 0 260 150" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M48 82C48 68 58 58 72 58H260V150H36V96C36 88 41 82 48 82Z" fill="#F0DFCF"/>
            <rect x="26" y="96" width="54" height="54" rx="14" fill="#E6D2C0"/>
            <path d="M84 112C84 102 92 94 102 94H260V150H84V112Z" fill="#EBD8C6"/>
            <rect x="164" y="42" width="76" height="72" rx="16" transform="rotate(14 164 42)" fill="#EA6712"/>
            <rect x="168" y="46" width="68" height="64" rx="13" transform="rotate(14 168 46)" fill="#F17824"/>
        </svg>
    </div>

    <div class="container testi_container">
        <div class="testi_header">
            <p class="testi_eyebrow">
                <span class="testi_eyebrow_line" aria-hidden="true"></span>{{ $sec->eyebrow ?: 'OUR TESTIMONIALS' }}
            </p>
            <h2 class="testi_heading">{!! $headingHtml !!}</h2>
            @if($sec->subtitle)
                <p class="testi_subtitle">{{ $sec->subtitle }}</p>
            @endif
        </div>

        <div class="testi_stage" id="testiCarousel">
            <button type="button" class="testi_nav_btn testi_nav_prev" id="testiPrevBtn" aria-label="Previous testimonials">
                <i class="fa-solid fa-angle-left" aria-hidden="true"></i>
            </button>

            <div class="testi_viewport">
                <div class="testi_cards_row" id="testiCardsRow">
                    @foreach($testimonials as $idx => $item)
                        @php
                            $rating = max(1, min(5, (int) ($item->rating ?? 5)));
                            $customerName = trim((string) ($item->author_name ?? ''));
                            $customerLocation = trim((string) ($item->author_role ?? ''));
                            $productName = trim((string) ($item->product_name ?? ''));
                            $isFeaturedReview = (bool) ($item->is_featured ?? false);
                        @endphp
                        <article class="testi_card {{ $idx === 0 ? 'is-featured' : '' }} {{ $isFeaturedReview ? 'is-featured-review' : '' }}" data-index="{{ $idx }}">
                            <div class="testi_card_top">
                                <div class="testi_card_head_row">
                                    <div class="testi_quote_mark" aria-hidden="true">
                                        <svg viewBox="0 0 36 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14.5 2.5C8.5 5 4.2 10.2 3.8 16.5C5.2 15.8 6.8 15.4 8.5 15.4C12.2 15.4 15.2 18.4 15.2 22.1C15.2 25.8 12.2 28 8.4 28C3.5 28 0.5 24 0.5 18.2C0.5 9.8 5.6 3.8 13.4 0.5L14.5 2.5ZM34.5 2.5C28.5 5 24.2 10.2 23.8 16.5C25.2 15.8 26.8 15.4 28.5 15.4C32.2 15.4 35.2 18.4 35.2 22.1C35.2 25.8 32.2 28 28.4 28C23.5 28 20.5 24 20.5 18.2C20.5 9.8 25.6 3.8 33.4 0.5L34.5 2.5Z" fill="#E56812"/>
                                        </svg>
                                    </div>
                                    @if($isFeaturedReview)
                                        <span class="testi_featured_tag">
                                            <i class="fa-solid fa-star" aria-hidden="true"></i> Featured
                                        </span>
                                    @endif
                                </div>

                                <p class="testi_quote_text">{{ $item->quote }}</p>

                                @if($productName !== '')
                                    <div class="testi_product_tag">
                                        <i class="fa-solid fa-couch" aria-hidden="true"></i>
                                        <span>{{ $productName }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="testi_card_bottom">
                                @if($customerName !== '' || $customerLocation !== '')
                                    <div class="testi_author_row">
                                        <div class="testi_author_meta">
                                            @if($customerName !== '')
                                                <div class="testi_author_name">— {{ $customerName }}@if($customerLocation !== ''), <span class="testi_author_loc">{{ $customerLocation }}</span>@endif</div>
                                            @elseif($customerLocation !== '')
                                                <div class="testi_author_loc"><i class="fa-solid fa-location-dot me-1"></i>{{ $customerLocation }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <div class="testi_stars" aria-label="{{ $rating }} out of 5 stars">
                                    @for($s = 1; $s <= 5; $s++)
                                        <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M10 1.6L12.48 6.62L18.02 7.42L14.01 11.33L14.96 16.85L10 14.24L5.04 16.85L5.99 11.33L1.98 7.42L7.52 6.62L10 1.6Z" fill="{{ $s <= $rating ? '#E56812' : '#E7D6C3' }}"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="testi_divider_line" aria-hidden="true"></span>
                            </div>

                            <svg class="testi_card_corner" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M0 64C32 54 54 32 64 0V64H0Z" fill="#E56812"/>
                            </svg>
                        </article>
                    @endforeach
                </div>
            </div>

            <button type="button" class="testi_nav_btn testi_nav_next" id="testiNextBtn" aria-label="Next testimonials">
                <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
            </button>
        </div>

        <div class="testi_dots" id="testiDots" role="tablist" aria-label="Testimonial slides">
            @foreach($testimonials as $idx => $item)
                <button
                    type="button"
                    class="testi_dot {{ $idx === 0 ? 'is-active' : '' }}"
                    data-slide="{{ $idx }}"
                    role="tab"
                    aria-label="Slide {{ $idx + 1 }}"
                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                ></button>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const row = document.getElementById('testiCardsRow');
    const prevBtn = document.getElementById('testiPrevBtn');
    const nextBtn = document.getElementById('testiNextBtn');
    const dotsWrap = document.getElementById('testiDots');
    if (!row || !prevBtn || !nextBtn || !dotsWrap) return;

    const cards = Array.from(row.querySelectorAll('.testi_card'));
    const dots = Array.from(dotsWrap.querySelectorAll('.testi_dot'));
    const total = cards.length;
    if (total === 0) return;
    let activeIdx = 0;

    const renderState = () => {
        const isMobile = window.innerWidth <= 767;

        cards.forEach((card, i) => {
            card.classList.toggle('is-featured', i === activeIdx);
            if (isMobile) {
                card.style.order = '';
                card.style.display = i === activeIdx ? 'flex' : 'none';
            } else {
                card.style.display = 'flex';
                card.style.order = String((i - activeIdx + total) % total);
            }
        });

        dots.forEach((dot, i) => {
            const active = i === activeIdx;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', String(active));
        });
    };

    const goTo = (next) => {
        activeIdx = (next + total) % total;
        row.classList.remove('is-switching');
        void row.offsetWidth;
        row.classList.add('is-switching');
        renderState();
    };

    prevBtn.addEventListener('click', () => goTo(activeIdx - 1));
    nextBtn.addEventListener('click', () => goTo(activeIdx + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));
    window.addEventListener('resize', renderState);

    renderState();
});
</script>
@endpush
@endif
