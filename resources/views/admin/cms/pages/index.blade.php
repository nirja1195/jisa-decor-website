@extends('admin.layouts.app')

@section('title', 'Pages & Content Management')
@section('page_title', 'Pages & Content Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted small mb-0">
        Select any website page below to manage its sections, images, text, links, SEO metadata, section order, and visibility.
    </p>
    <a href="{{ route('admin.cms.media.index') }}" class="btn btn-sm btn-outline-dark">
        <i class="fa-solid fa-photo-film me-1"></i> Open Media Library
    </a>
</div>

<div class="row g-3">
    @foreach($pages as $page)
        <div class="col-xl-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $page->name }}</h5>
                            <code class="small">{{ $page->public_url }}</code>
                        </div>
                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle">
                            {{ $page->active_sections_count }}/{{ $page->sections_count }} Active
                        </span>
                    </div>

                    @if($page->meta_title)
                        <p class="small text-muted mb-3">
                            <strong>SEO Title:</strong> {{ Str::limit($page->meta_title, 70) }}
                        </p>
                    @endif

                    <div class="mt-auto d-flex gap-2 pt-2">
                        <a href="{{ route('admin.cms.pages.show', $page) }}" class="btn btn-sm btn-jisa flex-grow-1">
                            <i class="fa-solid fa-layer-group me-1"></i> Manage Sections
                        </a>
                        @if($page->public_url)
                            <a href="{{ url($page->public_url) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Live Page">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
