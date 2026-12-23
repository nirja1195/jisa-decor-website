@props(['title', 'breadcrumbs' => []])

<div class="inner_page_title_bg" style="background: url('{{ asset('assets/images/banners/about-page-banner-bg.jpg') }}') center center no-repeat;">
    <div class="container">
        <h1>{{ $title }}</h1>
        <div class="header_link">
            <a href="{{ route('home') }}">Home</a>
            @foreach($breadcrumbs as $crumb)
                <span>/</span>
                @if(!empty($crumb['url']))
                    <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                @else
                    {{ $crumb['label'] }}
                @endif
            @endforeach
        </div>
    </div>
</div>
