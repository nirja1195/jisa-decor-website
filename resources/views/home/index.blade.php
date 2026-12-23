@extends('layouts.app')

@php
    $homePage = ($cmsPages ?? collect())->get('home') ?? \App\Services\CmsService::page('home');
@endphp

@section('title', ($homePage?->meta_title ?: null) ?? ($cms['seo_default_title'] ?? 'Jisa Decor – Premium Furniture Manufacturer | Sainath Wood Furniture'))
@section('meta_description', ($homePage?->meta_description ?: null) ?? ($cms['seo_default_description'] ?? ''))
@section('meta_keywords', ($homePage?->meta_keywords ?: null) ?? ($cms['seo_default_keywords'] ?? ''))

@section('content')
<section>
    @php
        $orderedSections = ($homeSections ?? \App\Services\CmsService::homeSections())
            ->filter(fn ($sec) => $sec->is_active && $sec->section_key !== 'dream_space_banner')
            ->sortBy('sort_order');
    @endphp

    @foreach($orderedSections as $section)
        @switch($section->section_key)
            @case('hero_banner')
                {{-- 1. Hero Section (1:1 Reference Clone + Dynamic Festival Overlay Slots) --}}
                <div class="hero_clone_section">
                    <div class="xmas-hero-sparkles" id="jisaFestHeroSparkles" aria-hidden="true"></div>

                    <div class="container">
                        <div class="hero_clone_text">
                            <div id="jisaFestHeroBadge" aria-hidden="true"></div>
                            @if($section->eyebrow)
                                <p class="hero_clone_eyebrow">{{ $section->eyebrow }}</p>
                            @endif
                            @if($section->title)
                                <h1 class="hero_clone_title">{{ $section->title }}</h1>
                            @endif
                            @if($section->subtitle)
                                <p class="hero_clone_subtitle">{{ $section->subtitle }}</p>
                            @endif
                        </div>

                        @php
                            $heroSlides = $banners->take(12)->values();
                            if (!empty($section->video_path) || !empty($section->image_path)) {
                                $cmsLeadSlide = (object) [
                                    'image_path' => $section->image_path,
                                    'mobile_image_path' => $section->mobile_image_path ?? null,
                                    'video_path' => $section->video_path ?? null,
                                    'title' => ($section->image_alt ?: null) ?? $section->title ?? 'Jisa Decor Hero',
                                ];
                                if ($heroSlides->isEmpty()) {
                                    $heroSlides = collect([$cmsLeadSlide]);
                                } elseif (!empty($section->video_path) || (!empty($section->image_path) && $section->image_path !== 'assets/images/banners/hero-living-room.jpg')) {
                                    $heroSlides = collect([$cmsLeadSlide])->merge($heroSlides)->take(6);
                                }
                            }
                            if ($heroSlides->isEmpty()) {
                                $heroSlides = collect([
                                    (object) ['image_path' => 'assets/images/banners/hero-living-room.jpg', 'mobile_image_path' => null, 'video_path' => null, 'title' => 'Luxury Living Room Sofa'],
                                    (object) ['image_path' => 'assets/images/banners/banner-big-img2.jpg', 'mobile_image_path' => null, 'video_path' => null, 'title' => 'Premium Sofa Collections'],
                                    (object) ['image_path' => 'assets/images/banners/banner-big-img1.jpg', 'mobile_image_path' => null, 'video_path' => null, 'title' => 'Crafted Bedroom Collections'],
                                ]);
                            }
                        @endphp

                        <div class="hero_clone_slider_wrap" id="heroCloneSlider">
                            <div class="hero_clone_track">
                                @foreach($heroSlides as $idx => $slide)
                                    <div class="hero_clone_slide {{ $idx === 0 ? 'is-active' : '' }}">
                                        @if(!empty($slide->video_path) && file_exists(public_path($slide->video_path)))
                                            <video autoplay muted loop playsinline style="width:100%;height:100%;object-fit:cover;">
                                                <source src="{{ asset($slide->video_path) }}">
                                            </video>
                                        @elseif(!empty($slide->mobile_image_path) && file_exists(public_path($slide->mobile_image_path)))
                                            <picture>
                                                <source media="(max-width: 767.98px)" srcset="{{ \App\Services\CmsService::assetUrl($slide->mobile_image_path) }}">
                                                <img src="{{ \App\Services\CmsService::assetUrl($slide->image_path ?? '', 'assets/images/banners/hero-living-room.jpg') }}" alt="{{ $slide->title }}">
                                            </picture>
                                        @else
                                            <img src="{{ \App\Services\CmsService::assetUrl($slide->image_path ?? '', 'assets/images/banners/hero-living-room.jpg') }}" alt="{{ $slide->title }}">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div class="hero_clone_dots" role="tablist" aria-label="Hero slider navigation">
                                @foreach($heroSlides as $idx => $slide)
                                    <button
                                        type="button"
                                        class="hero_clone_dot {{ $idx === 0 ? 'is-active' : '' }}"
                                        data-slide="{{ $idx }}"
                                        aria-label="Go to slide {{ $idx + 1 }}"
                                        aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                    ></button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div id="jisaFestHeroCornerLeft" class="fest-corner-deco fest-corner-deco--hero-left" aria-hidden="true"></div>
                    <div id="jisaFestHeroCornerRight" class="fest-corner-deco fest-corner-deco--hero-right" aria-hidden="true"></div>
                </div>
                @break

            @case('discover_collection')
                <x-discover-collection :section="$section" />
                @break

            @case('explore_categories')
                <x-explore-categories :section="$section" />
                @break

            @case('signature_collection')
                <div id="jisaFestDividerLights" aria-hidden="true"></div>
                <x-signature-collection :section="$section" />
                @break

            @case('about_jisa')
                <x-about-detail :section="$section" />
                @break

            @case('why_choose_us')
                <x-why-choose-us :section="$section" />
                @break

            @case('download_catalogue')
                <x-catalogue-showcase :section="$section" />
                @break

            @case('testimonials')
                <x-testimonials :section="$section" :items="$testimonials ?? null" />
                @break

            @default
                @if(\Illuminate\Support\Str::startsWith($section->section_key, 'signature_collection_'))
                    <x-signature-collection :section="$section" />
                @endif
                @break
        @endswitch
    @endforeach
</section>
@endsection
