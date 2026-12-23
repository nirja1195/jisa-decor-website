@extends('layouts.app')

@php
    $aboutPage = ($cmsPages ?? collect())->get('about') ?? \App\Services\CmsService::page('about');
    $aboutOrdered = \App\Services\CmsService::activePageSections('about');
@endphp

@section('title', ($aboutPage?->meta_title ?: null) ?? ($cms['about_meta_title'] ?? 'About Us – Jisa Decor'))
@section('meta_description', ($aboutPage?->meta_description ?: null) ?? ($cms['about_meta_description'] ?? ''))
@if(!empty($aboutPage?->meta_keywords))
    @section('meta_keywords', $aboutPage->meta_keywords)
@endif

@section('content')
<section class="about_page_clone">
    <div class="container">
        @foreach($aboutOrdered as $section)
            @switch($section->section_key)
                @case('about_hero')
                    {{-- SECTION 2: ABOUT HERO BANNER --}}
                    <div class="about_clone_hero">
                        <div class="about_clone_hero_media" aria-hidden="true">
                            @if(!empty($section->mobile_image_path) && file_exists(public_path($section->mobile_image_path)))
                                <picture>
                                    <source media="(max-width: 767.98px)" srcset="{{ \App\Services\CmsService::assetUrl($section->mobile_image_path) }}">
                                    <img src="{{ \App\Services\CmsService::assetUrl($section->image_path ?? ($cms['about_hero_image'] ?? ''), 'assets/images/banners/hero-living-room.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? ($section->title ?: 'About Jisa Decor') }}">
                                </picture>
                            @else
                                <img src="{{ \App\Services\CmsService::assetUrl($section->image_path ?? ($cms['about_hero_image'] ?? ''), 'assets/images/banners/hero-living-room.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? ($section->title ?: 'About Jisa Decor') }}">
                            @endif
                        </div>
                        <div class="about_clone_hero_content">
                            <p class="about_clone_hero_eyebrow">
                                <span aria-hidden="true">&rsaquo;</span> {{ $section->eyebrow ?: ($cms['about_hero_eyebrow'] ?? 'ABOUT US') }}
                            </p>
                            <h1 class="about_clone_hero_title">{{ $section->title ?: ($cms['about_hero_title'] ?? 'About Jisa Decor') }}</h1>
                            @php $heroSub = $section->subtitle ?: ($cms['about_hero_subtitle'] ?? ''); @endphp
                            @if(!empty($heroSub))
                                <p class="about_clone_hero_subtitle">{{ $heroSub }}</p>
                            @endif
                            <span class="about_clone_hero_line" aria-hidden="true"></span>
                        </div>
                    </div>
                    @break

                @case('about_who_we_are')
                    {{-- SECTION 3: WHO WE ARE --}}
                    <div class="about_clone_who">
                        <div class="row g-4 g-lg-5 align-items-center">
                            <div class="col-lg-6 col-12">
                                <div class="about_clone_who_media">
                                    <img src="{{ \App\Services\CmsService::assetUrl($section->image_path ?? ($cms['about_story_image'] ?? ''), 'assets/images/categories/explore-bedroom.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? ($section->title ?: 'Jisa Decor Premium Bedroom Furniture') }}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="about_clone_who_text">
                                    <p class="about_clone_who_eyebrow">
                                        <span class="about_clone_who_dash" aria-hidden="true"></span>{{ $section->eyebrow ?: ($cms['about_story_eyebrow'] ?? 'WHO WE ARE') }}
                                    </p>
                                    <h2 class="about_clone_who_title">{{ $section->title ?: ($cms['about_story_title'] ?? 'A Passion for Better Living') }}</h2>
                                    <p class="about_clone_who_desc">{!! nl2br(e($section->description ?: ($cms['about_story_description'] ?? ''))) !!}</p>
                                    @php $storyBtn = $section->button_text ?: ($cms['about_story_button_text'] ?? ''); @endphp
                                    @if(!empty($storyBtn))
                                        <a href="{{ url($section->button_url ?: ($cms['about_story_button_url'] ?? '/products')) }}" class="about_clone_collection_btn">
                                            <span>{{ $storyBtn }}</span>
                                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @break

                @case('about_mvv')
                    {{-- SECTION 4: MISSION, VISION AND VALUES --}}
                    @php
                        $mvvCards = collect($section->items ?? [])->filter(fn ($m) => ($m['is_active'] ?? true) && !empty($m['title']))->values();
                        if ($mvvCards->isEmpty()) {
                            $mvvCards = collect([
                                ['icon' => 'mission', 'title' => $cms['about_mission_title'] ?? 'Our Mission', 'description' => $cms['about_mission_text'] ?? ''],
                                ['icon' => 'vision', 'title' => $cms['about_vision_title'] ?? 'Our Vision', 'description' => $cms['about_vision_text'] ?? ''],
                                ['icon' => 'values', 'title' => $cms['about_values_title'] ?? 'Our Values', 'description' => $cms['about_values_text'] ?? ''],
                            ]);
                        }
                    @endphp
                    <div class="about_clone_mvv">
                        <div class="row g-4">
                            @foreach($mvvCards as $card)
                                <div class="col-lg-4 col-md-12 d-flex">
                                    <div class="about_clone_mvv_card w-100">
                                        <div class="about_clone_mvv_icon" aria-hidden="true">
                                            @switch($card['icon'] ?? 'mission')
                                                @case('vision')
                                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M3 16C5.8 10.5 10.5 7.5 16 7.5C21.5 7.5 26.2 10.5 29 16C26.2 21.5 21.5 24.5 16 24.5C10.5 24.5 5.8 21.5 3 16Z" stroke="#E56812" stroke-width="2" stroke-linejoin="round"/>
                                                        <circle cx="16" cy="16" r="4.2" stroke="#E56812" stroke-width="2"/>
                                                        <circle cx="16" cy="16" r="1.5" fill="#E56812"/>
                                                    </svg>
                                                    @break
                                                @case('values')
                                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M9 6H23L28 12.5L16 26.5L4 12.5L9 6Z" stroke="#E56812" stroke-width="2" stroke-linejoin="round"/>
                                                        <path d="M4 12.5H28" stroke="#E56812" stroke-width="2"/>
                                                        <path d="M12.5 6L10.5 12.5L16 26.5L21.5 12.5L19.5 6" stroke="#E56812" stroke-width="1.8" stroke-linejoin="round"/>
                                                    </svg>
                                                    @break
                                                @default
                                                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="15" cy="17" r="10.5" stroke="#E56812" stroke-width="2"/>
                                                        <circle cx="15" cy="17" r="6" stroke="#E56812" stroke-width="2"/>
                                                        <circle cx="15" cy="17" r="2" fill="#E56812"/>
                                                        <path d="M15 17L26.5 5.5M26.5 5.5H21.5M26.5 5.5V10.5" stroke="#E56812" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                            @endswitch
                                        </div>
                                        <div class="about_clone_mvv_body">
                                            <h3>{{ $card['title'] }}</h3>
                                            <p>{{ $card['description'] ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @break
            @endswitch
        @endforeach
    </div>
</section>
@endsection
