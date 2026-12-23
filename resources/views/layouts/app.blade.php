<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $globalPage = ($cmsPages ?? collect())->get('global');
        $globalHeaderSec = ($cmsGlobal ?? collect())->get('global_header');
        $defaultTitle = ($globalPage?->meta_title ?: null) ?? ($cms['seo_default_title'] ?? 'Jisa Decor – Premium Furniture Manufacturer | Sainath Wood Furniture');
        $defaultDesc = ($globalPage?->meta_description ?: null) ?? ($cms['seo_default_description'] ?? 'Jisa Decor: Transforming Spaces with Timeless Elegance! Premium sofas, office tables, bed sets, dressing tables, center tables, and mandirs.');
        $defaultKeywords = ($globalPage?->meta_keywords ?: null) ?? ($cms['seo_default_keywords'] ?? '');
        $faviconPath = ($globalHeaderSec?->secondary_image_path ?: null) ?? ($cms['favicon_path'] ?? '');
    @endphp
    <title>@yield('title', $defaultTitle)</title>
    <meta name="description" content="@yield('meta_description', $defaultDesc)">
    @if(!empty($defaultKeywords) || View::hasSection('meta_keywords'))
        <meta name="keywords" content="@yield('meta_keywords', $defaultKeywords)">
    @endif
    <link rel="icon" href="{{ \App\Services\CmsService::assetUrl($faviconPath, 'assets/images/logo/favicon-32x32.png') }}" sizes="32x32">
    <link rel="icon" href="{{ \App\Services\CmsService::assetUrl($cms['favicon_large_path'] ?? $faviconPath, 'assets/images/logo/favicon-192x192.png') }}" sizes="192x192">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/choices.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/christmas.css') }}?v={{ filemtime(public_path('assets/css/christmas.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/festivals.css') }}?v={{ filemtime(public_path('assets/css/festivals.css')) }}">
    @stack('styles')
</head>
<body>
    <x-festival-effects />
    @include('layouts.header')

    @yield('content')

    @include('layouts.footer')

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
    <script>
        window.__JISA_FESTIVAL_CONFIG__ = @json($activeFestival ?? ['enabled' => false, 'preset_key' => 'none', 'config_version' => 1]);
        window.__JISA_FESTIVAL_API__ = "{{ route('api.festival.active') }}";
    </script>
    <script src="{{ asset('assets/js/festivals.js') }}?v={{ filemtime(public_path('assets/js/festivals.js')) }}"></script>
    @stack('scripts')
</body>
</html>
