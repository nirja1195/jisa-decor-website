@extends('admin.layouts.app')

@section('title', 'Manage Page: ' . $page->name)
@section('page_title', 'Page Content: ' . $page->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.cms.pages.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> All Pages
        </a>
        <code class="px-2 py-1 rounded bg-white border">{{ $page->public_url }}</code>
    </div>
    <div class="d-flex gap-2">
        @if($page->slug === 'home')
            <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-outline-dark">Home Banners &amp; Videos</a>
            <a href="{{ route('admin.cms.testimonials.index') }}" class="btn btn-sm btn-outline-dark">Testimonials</a>
        @elseif(in_array($page->slug, ['products', 'category', 'product_detail'], true))
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-dark">Manage Products</a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-dark">Manage Categories</a>
        @elseif($page->slug === 'dealer')
            <a href="{{ route('admin.dealers.index') }}" class="btn btn-sm btn-outline-dark">Manage Dealers</a>
        @elseif($page->slug === 'catalogue')
            <a href="{{ route('admin.catalogues.index') }}" class="btn btn-sm btn-outline-dark">Manage Catalogues</a>
        @endif
        @if($page->public_url)
            <a href="{{ url($page->public_url) }}" target="_blank" class="btn btn-sm btn-jisa">
                <i class="fa-solid fa-eye me-1"></i> View Live Page
            </a>
        @endif
    </div>
</div>

<!-- Page SEO Card -->
<div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="fa-solid fa-magnifying-glass text-warning me-2"></i>Page SEO Settings</h6>
        <form action="{{ route('admin.cms.pages.update', $page) }}" method="post">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control form-control-sm" value="{{ old('meta_title', $page->meta_title) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Meta Description</label>
                    <input type="text" name="meta_description" class="form-control form-control-sm" value="{{ old('meta_description', $page->meta_description) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Meta Keywords</label>
                    <input type="text" name="meta_keywords" class="form-control form-control-sm" value="{{ old('meta_keywords', $page->meta_keywords) }}">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-dark w-100">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Sections List -->
<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;overflow:hidden;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="fa-solid fa-layer-group text-warning me-2"></i>Sections in {{ $page->name }}</h6>
        <span class="small text-muted">Edit any section independently, reorder, preview, or toggle visibility</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#FCEAD6;">
                <tr>
                    <th style="width:110px;">Order</th>
                    <th>Section Name</th>
                    <th>Preview</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($page->sections as $idx => $section)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-light text-dark border">{{ $section->sort_order }}</span>
                                <form action="{{ route('admin.cms.pages.sections.reorder', $page) }}" method="post" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="section_id" value="{{ $section->id }}">
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" {{ $idx === 0 ? 'disabled' : '' }} title="Move Up">
                                        <i class="fa-solid fa-arrow-up small"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.cms.pages.sections.reorder', $page) }}" method="post" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="section_id" value="{{ $section->id }}">
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" {{ $idx === $page->sections->count() - 1 ? 'disabled' : '' }} title="Move Down">
                                        <i class="fa-solid fa-arrow-down small"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $section->name }}</div>
                            <code class="small">{{ $section->section_key }}</code>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($section->image_path)
                                    <img src="{{ asset($section->image_path) }}" alt="" style="height:38px;width:62px;object-fit:cover;border-radius:6px;border:1px solid #EBDCCB;">
                                @endif
                                <div class="small text-muted">
                                    {{ Str::limit($section->title ?: ($section->eyebrow ?: ($section->subtitle ?: 'Configured section')), 60) }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <form action="{{ route('admin.cms.pages.sections.toggle', [$page, $section]) }}" method="post">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $section->is_active ? 'btn-success' : 'btn-outline-secondary' }} py-0 px-2">
                                    {{ $section->is_active ? 'Enabled' : 'Disabled' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.cms.pages.sections.edit', [$page, $section]) }}" class="btn btn-sm btn-jisa">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Section
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
