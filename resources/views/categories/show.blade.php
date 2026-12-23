@extends('layouts.app')

@php
    $catPage = ($cmsPages ?? collect())->get('category') ?? \App\Services\CmsService::page('category');
    $catOrdered = \App\Services\CmsService::activePageSections('category');
@endphp

@section('title', ($displayTitle ?? $category->name) . ' – Jisa Decor')
@section('meta_description', $category->description ?: (($catPage?->meta_description ?: null) ?? ($cms['seo_default_description'] ?? '')))

@section('content')
<section class="cat_page_clone">
    @foreach($catOrdered as $section)
        @switch($section->section_key)
            @case('category_hero')
                @php
                    $catSet = $section->settings ?? [];
                    $heroImg = $category->hero_image_path ?: ($section->image_path ?? ($cms['category_hero_image'] ?? ''));
                @endphp
                {{-- SECTION 2: COLLECTION HERO BANNER --}}
                <div class="cat_clone_hero">
                    <div class="cat_clone_hero_bg" aria-hidden="true">
                        @if(!empty($section->mobile_image_path) && file_exists(public_path($section->mobile_image_path)))
                            <picture>
                                <source media="(max-width: 767.98px)" srcset="{{ \App\Services\CmsService::assetUrl($section->mobile_image_path) }}">
                                <img src="{{ \App\Services\CmsService::assetUrl($heroImg, 'assets/images/banners/collection-sofa-hero.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? ($displayTitle ?? $category->name) }}">
                            </picture>
                        @else
                            <img src="{{ \App\Services\CmsService::assetUrl($heroImg, 'assets/images/banners/collection-sofa-hero.jpg') }}" alt="{{ ($section->image_alt ?: null) ?? ($displayTitle ?? $category->name) }}">
                        @endif
                    </div>
                    <div class="cat_clone_hero_overlay" aria-hidden="true"></div>

                    {{-- Left & Right Curved Orange Corner Waves matching reference banner edges --}}
                    <svg class="cat_hero_wave cat_hero_wave_left" viewBox="0 0 180 220" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <linearGradient id="catWaveLeftGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#D97228" stop-opacity="0.72"/>
                                <stop offset="55%" stop-color="#E56812" stop-opacity="0.92"/>
                                <stop offset="100%" stop-color="#F6A259" stop-opacity="0.78"/>
                            </linearGradient>
                        </defs>
                        <path d="M0 10C48 38 42 128 118 220H0V10Z" fill="url(#catWaveLeftGrad)"/>
                        <path d="M0 58C30 90 30 156 82 220H0V58Z" fill="#E56812" fill-opacity="0.88"/>
                    </svg>
                    <svg class="cat_hero_wave cat_hero_wave_right" viewBox="0 0 170 110" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <linearGradient id="catWaveRightGrad" x1="1" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#F29446" stop-opacity="0.76"/>
                                <stop offset="100%" stop-color="#E56812" stop-opacity="0.95"/>
                            </linearGradient>
                        </defs>
                        <path d="M170 28C128 36 86 68 38 110H170V28Z" fill="url(#catWaveRightGrad)"/>
                        <path d="M170 52C136 62 106 84 72 110H170V52Z" fill="#E56812" fill-opacity="0.92"/>
                    </svg>

                    <div class="container cat_clone_hero_inner">
                        <p class="cat_hero_eyebrow">
                            <span class="cat_hero_eyebrow_bar" aria-hidden="true"></span>
                            {{ $section->eyebrow ?: ($cms['category_hero_eyebrow'] ?? 'OUR COLLECTION') }}
                            <span class="cat_hero_eyebrow_bar" aria-hidden="true"></span>
                        </p>
                        <h1 class="cat_hero_title">{{ $displayTitle ?? $category->name }}</h1>
                        <nav class="cat_hero_breadcrumbs" aria-label="Breadcrumb">
                            <a href="{{ route('home') }}">{{ $catSet['breadcrumb_home'] ?? 'Home' }}</a>
                            <span>/</span>
                            <a href="{{ route('products.index') }}">{{ $catSet['breadcrumb_products'] ?? 'Products' }}</a>
                            <span>/</span>
                            <span>{{ $displayTitle ?? $category->name }}</span>
                        </nav>
                    </div>
                </div>
                @break

            @case('category_grid')
                {{-- SECTION 3 & 4: PRODUCT GRID (4 Columns x 3 Rows) --}}
                <div class="cat_clone_grid_wrap">
                    <svg class="cat_grid_bg_wave cat_grid_bg_wave_top" viewBox="0 0 600 420" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M0 0H260C180 95 220 205 110 295C52 342 18 382 0 420V0Z" fill="#FCECD9" fill-opacity="0.72"/>
                    </svg>
                    <svg class="cat_grid_bg_wave cat_grid_bg_wave_bottom" viewBox="0 0 560 280" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M560 40C450 110 385 155 240 190C145 212 75 245 30 280H560V40Z" fill="#FCECD9" fill-opacity="0.7"/>
                    </svg>
                    <div class="container cat_clone_grid_container">
                        @if($products->isEmpty())
                            <div class="text-center py-5">
                                <h3>No products found in this category.</h3>
                                <a href="{{ route('products.index') }}" class="btn mt-3">Back to Products</a>
                            </div>
                        @else
                            <div class="cat_clone_grid">
                                @foreach($products as $product)
                                    <a href="{{ route('products.show', [$category->slug, $product->slug]) }}" class="cat_product_card">
                                        <div class="cat_product_thumb">
                                            <img src="{{ asset($product->primary_image_path) }}" alt="{{ $product->name }}">
                                        </div>
                                        <div class="cat_product_footer">
                                            <div class="cat_product_meta">
                                                <h3>{{ $product->name }}</h3>
                                                <span>{{ $displayTitle ?? $category->name }}</span>
                                            </div>
                                            <span class="cat_product_arrow_circle" aria-hidden="true">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                @break
        @endswitch
    @endforeach
</section>
@endsection
