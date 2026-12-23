@extends('admin.layouts.app')

@section('title', 'Manage Catalogues')
@section('page_title', 'Manage Catalogues & Downloads')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted fw-semibold">
            <i class="fa-solid fa-book-open text-warning me-2"></i>Manage downloadable PDF catalogues &amp; customer download leads
        </span>
        <a href="{{ route('admin.catalogues.create') }}" class="btn btn-sm btn-jisa px-4 py-2">
            <i class="fa-solid fa-plus me-1"></i> Add Catalogue
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span class="fw-bold"><i class="fa-solid fa-layer-group text-warning me-2"></i>Catalogues</span>
        <span class="badge bg-light text-dark border">{{ $catalogues->count() }} Catalogues</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Downloads</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($catalogues as $cat)
                    <tr>
                        <td>
                            <img src="{{ asset($cat->cover_image_path) }}" alt="{{ $cat->title }}" style="width:54px;height:62px;object-fit:contain;border-radius:12px;border:1px solid #EBDCCB;background:#FFF8F1;padding:3px;">
                        </td>
                        <td class="fw-semibold">{{ $cat->title }}</td>
                        <td><span class="badge" style="background:#FFF0DF;color:#C85A00;border:1px solid #F2D2B0;">{{ $cat->download_count }} Downloads</span></td>
                        <td><span class="badge bg-{{ $cat->is_active ? 'success' : 'secondary' }}">{{ $cat->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ asset($cat->pdf_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary px-3 me-1">
                                <i class="fa-solid fa-file-pdf me-1"></i>PDF
                            </a>
                            <a href="{{ route('admin.catalogues.edit', $cat) }}" class="btn btn-sm btn-outline-primary px-3 me-1">
                                <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                            </a>
                            <form action="{{ route('admin.catalogues.destroy', $cat) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this catalogue?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger px-3" type="submit">
                                    <i class="fa-solid fa-trash me-1"></i>Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">No catalogues found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-bold"><i class="fa-solid fa-download text-warning me-2"></i>Recent Catalogue Downloads</span>
        <form action="{{ route('admin.catalogues.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm" style="min-width: 280px;">
                <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control" placeholder="Search customer name or phone...">
                <button class="btn btn-dark px-3" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
            @if(!empty($search))
                <a href="{{ route('admin.catalogues.index') }}" class="btn btn-sm btn-outline-secondary px-3">Reset</a>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Catalogue</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>IP</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentDownloads as $dl)
                    <tr>
                        <td class="fw-semibold">{{ $dl->catalogue->title ?? 'Deleted' }}</td>
                        <td>{{ $dl->name ?: '—' }}</td>
                        <td>{{ $dl->phone ?: '—' }}</td>
                        <td>{{ $dl->city ?: '—' }}</td>
                        <td><code class="px-2 py-1 rounded-pill bg-light border">{{ $dl->ip_address }}</code></td>
                        <td class="small text-muted">{{ $dl->downloaded_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No downloads tracked yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
