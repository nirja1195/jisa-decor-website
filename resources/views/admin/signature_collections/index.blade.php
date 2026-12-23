@extends('admin.layouts.app')

@section('title', 'Signature Collection')
@section('page_title', 'Signature Collection Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted small mb-0">Manage the Signature Collection section(s) displayed on the public JISA DECOR homepage.</p>
    <a href="{{ route('admin.signature-collections.create') }}" class="btn btn-sm btn-jisa">
        <i class="fa-solid fa-plus me-1"></i> Add Signature Collection
    </a>
</div>

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#FCEAD6;">
                <tr>
                    <th style="width:76px;">Order</th>
                    <th style="width:155px;">Featured Image</th>
                    <th>Section Details</th>
                    <th>Button CTA</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($collections as $item)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border fw-semibold">{{ $item->sort_order }}</span>
                        </td>
                        <td>
                            <img
                                src="{{ \App\Services\CmsService::assetUrl($item->image_path ?? '', 'assets/images/banners/signature-collection.jpg') }}"
                                alt="{{ $item->image_alt ?: $item->title }}"
                                style="width:136px;height:46px;object-fit:cover;border-radius:8px;border:1px solid #EBDCCB;"
                            >
                        </td>
                        <td>
                            @if($item->eyebrow)
                                <div class="small fw-bold text-uppercase" style="color:#F07800;letter-spacing:.04em;">{{ $item->eyebrow }}</div>
                            @endif
                            <div class="fw-bold text-dark">{{ $item->title ?: '—' }}</div>
                            @if($item->description)
                                <div class="small text-muted">{{ Str::limit($item->description, 90) }}</div>
                            @endif
                        </td>
                        <td>
                            @if($item->button_text)
                                <span class="badge bg-white text-dark border">{{ $item->button_text }}</span>
                                <div class="small text-muted mt-1"><code>{{ $item->button_url ?: '/products?series=signature' }}</code></div>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.signature-collections.toggle', $item) }}" method="post" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="badge border-0 {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}"
                                    style="cursor:pointer;"
                                    title="Click to toggle Active/Inactive"
                                >
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.signature-collections.edit', $item) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.signature-collections.destroy', $item) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this Signature Collection section permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            No Signature Collection sections found. Click <strong>Add Signature Collection</strong> to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
