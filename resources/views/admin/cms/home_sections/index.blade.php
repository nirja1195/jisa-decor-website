@extends('admin.layouts.app')

@section('title', 'Home Sections CMS')
@section('page_title', 'Home Page Sections')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted small mb-0">
        Manage headings, images, counters, repeatable items, visibility, and display order for every Home page section.
    </p>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-outline-dark">
            <i class="fa-solid fa-images me-1"></i> Hero Slides &amp; Videos
        </a>
        <a href="{{ route('admin.cms.testimonials.index') }}" class="btn btn-sm btn-jisa">
            <i class="fa-solid fa-comments me-1"></i> Manage Testimonials
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#FCEAD6;">
                <tr>
                    <th style="width:90px;">Order</th>
                    <th>Section Name</th>
                    <th>Key</th>
                    <th>Heading / Title</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sections as $idx => $sec)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-light text-dark border">{{ $sec->sort_order }}</span>
                                <form action="{{ route('admin.cms.home-sections.reorder') }}" method="post" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="section_id" value="{{ $sec->id }}">
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" {{ $idx === 0 ? 'disabled' : '' }} title="Move Up">
                                        <i class="fa-solid fa-arrow-up small"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.cms.home-sections.reorder') }}" method="post" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="section_id" value="{{ $sec->id }}">
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" {{ $idx === $sections->count() - 1 ? 'disabled' : '' }} title="Move Down">
                                        <i class="fa-solid fa-arrow-down small"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="fw-bold">{{ $sec->name }}</td>
                        <td><code>{{ $sec->section_key }}</code></td>
                        <td>{{ Str::limit($sec->title ?: ($sec->eyebrow ?: '—'), 55) }}</td>
                        <td>
                            <form action="{{ route('admin.cms.home-sections.toggle', $sec) }}" method="post">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $sec->is_active ? 'btn-success' : 'btn-outline-secondary' }} py-0 px-2">
                                    {{ $sec->is_active ? 'Enabled' : 'Disabled' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.cms.home-sections.edit', $sec) }}" class="btn btn-sm btn-jisa">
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
