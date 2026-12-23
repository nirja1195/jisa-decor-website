@extends('admin.layouts.app')

@section('title', 'Manage Home Banners')
@section('page_title', 'Manage Home Page Banners')

@section('content')
@php
    $discoverSec = \App\Services\CmsService::pageSection('home', 'discover_collection');
@endphp
@if($discoverSec)
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2 border-0 shadow-sm mb-3" style="background:#FFF3E2;border:1px solid #F3DEC8 !important;">
        <div class="small">
            <i class="fa-solid fa-images text-warning me-2"></i>
            Looking to change the 4 <strong>"DISCOVER OUR COLLECTION"</strong> photos (01 / 04 – 04 / 04) on the Home Page?
        </div>
        <a href="{{ route('admin.cms.pages.sections.edit', ['cmsPage' => 'home', 'section' => $discoverSec]) }}" class="btn btn-sm btn-jisa px-3">
            <i class="fa-solid fa-pen-to-square me-1"></i> Edit 4 Discover Collection Photos
        </a>
    </div>
@endif

<div class="card mb-3">
    <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted fw-semibold">
            <i class="fa-solid fa-panorama text-warning me-2"></i>Hero Slider Banners shown at the top of the public Home Page
        </span>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-sm btn-jisa px-4 py-2">
            <i class="fa-solid fa-plus me-1"></i> Add Banner
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Subtitle</th>
                    <th>Title</th>
                    <th>Button CTA</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                    <tr>
                        <td>
                            <img src="{{ asset($banner->image_path) }}" alt="{{ $banner->title }}" style="width:96px;height:52px;object-fit:cover;border-radius:16px;border:1px solid #EBDCCB;">
                        </td>
                        <td class="small text-muted">{{ $banner->subtitle }}</td>
                        <td class="fw-semibold">{{ $banner->title }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $banner->button_text }}</span>
                            <code class="small ms-1">{{ $banner->button_url }}</code>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $banner->sort_order }}</span></td>
                        <td><span class="badge bg-{{ $banner->is_active ? 'success' : 'secondary' }}">{{ $banner->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-outline-primary px-3 me-1">
                                <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this banner?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger px-3" type="submit">
                                    <i class="fa-solid fa-trash me-1"></i>Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No home banners configured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
