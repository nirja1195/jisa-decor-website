@extends('admin.layouts.app')

@section('title', 'Media Library')
@section('page_title', 'Media Library')

@section('content')
<div class="card border-0 shadow-sm mb-4" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-cloud-arrow-up text-warning me-2"></i>Upload New Images or Videos</h6>
            <form action="{{ route('admin.cms.media.sync') }}" method="post">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-dark">
                    <i class="fa-solid fa-rotate me-1"></i> Sync Existing Site Assets
                </button>
            </form>
        </div>

        <form action="{{ route('admin.cms.media.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Select Multiple Files (JPG, PNG, WEBP, SVG, MP4, WEBM)</label>
                    <input type="file" name="files[]" id="mediaLibUploadInput" class="form-control" multiple accept=".jpg,.jpeg,.png,.webp,.svg,.ico,.mp4,.webm,.ogg" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Folder</label>
                    <input type="text" name="folder" class="form-control" value="library" placeholder="library">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Default Alt Text (optional)</label>
                    <input type="text" name="alt_text" class="form-control" placeholder="Descriptive alt text">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-jisa w-100">
                        <i class="fa-solid fa-upload me-1"></i> Upload
                    </button>
                </div>
            </div>
            <div id="mediaBeforeSavePreview" class="d-flex flex-wrap gap-2 mt-3"></div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:14px;">
    <div class="card-body py-2 px-3">
        <form method="get" class="row g-2 align-items-center">
            <div class="col-md-5 col-12">
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search by filename, title, or alt text...">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Media</option>
                    <option value="image" {{ request('type') === 'image' ? 'selected' : '' }}>Images</option>
                    <option value="video" {{ request('type') === 'video' ? 'selected' : '' }}>Videos</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="folder" class="form-select form-select-sm">
                    <option value="">All Folders</option>
                    @foreach($folders as $f)
                        <option value="{{ $f }}" {{ request('folder') === $f ? 'selected' : '' }}>{{ $f }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark flex-grow-1">Filter</button>
                @if(request()->hasAny(['search', 'type', 'folder']))
                    <a href="{{ route('admin.cms.media.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($assets as $asset)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:14px;overflow:hidden;">
                <div style="height:155px;background:#F7EFE7;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;">
                    @if($asset->media_type === 'video')
                        <video controls style="max-height:100%;max-width:100%;">
                            <source src="{{ asset($asset->path) }}">
                        </video>
                    @else
                        <img src="{{ asset($asset->path) }}" alt="{{ $asset->alt_text }}" style="width:100%;height:100%;object-fit:cover;">
                    @endif
                    <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-2">{{ strtoupper($asset->media_type) }}</span>
                </div>
                <div class="card-body p-3 d-flex flex-column">
                    <div class="fw-semibold small text-truncate" title="{{ $asset->filename }}">{{ $asset->filename }}</div>
                    <div class="text-muted mb-2" style="font-size:11.5px;">
                        {{ $asset->human_size }}
                        @if($asset->width && $asset->height)
                            &bull; {{ $asset->width }}&times;{{ $asset->height }}px
                        @endif
                        &bull; <code>{{ $asset->folder }}</code>
                    </div>

                    <form action="{{ route('admin.cms.media.update', $asset) }}" method="post" enctype="multipart/form-data" class="mt-auto">
                        @csrf @method('PATCH')
                        <input type="text" name="title" class="form-control form-control-sm mb-1" value="{{ $asset->title }}" placeholder="Title">
                        <input type="text" name="alt_text" class="form-control form-control-sm mb-2" value="{{ $asset->alt_text }}" placeholder="Alt text">
                        <input type="file" name="replacement_file" class="form-control form-control-sm mb-2" accept=".jpg,.jpeg,.png,.webp,.svg,.ico,.mp4,.webm,.ogg" title="Replace file">
                        <div class="d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-jisa flex-grow-1">Save</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard?.writeText('{{ $asset->path }}')" title="Copy Path">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="if(confirm('Delete this media asset?')) document.getElementById('del-media-{{ $asset->id }}').submit();" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </form>
                    <form id="del-media-{{ $asset->id }}" action="{{ route('admin.cms.media.destroy', $asset) }}" method="post" class="d-none">
                        @csrf @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center py-4">No media files found. Upload files above or click "Sync Existing Site Assets".</div>
        </div>
    @endforelse
</div>

@if($assets->hasPages())
    <div class="mt-3">{{ $assets->links('pagination::bootstrap-5') }}</div>
@endif
@endsection

@push('scripts')
<script>
document.getElementById('mediaLibUploadInput')?.addEventListener('change', function (e) {
    const wrap = document.getElementById('mediaBeforeSavePreview');
    if (!wrap) return;
    wrap.innerHTML = '';
    Array.from(e.target.files || []).forEach((file) => {
        const box = document.createElement('div');
        box.className = 'border rounded p-1 bg-white text-center';
        box.style.width = '100px';
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.style.cssText = 'width:100%;height:64px;object-fit:cover;border-radius:4px;';
            const reader = new FileReader();
            reader.onload = (ev) => { img.src = ev.target.result; };
            reader.readAsDataURL(file);
            box.appendChild(img);
        } else {
            box.innerHTML = '<div class="py-3 small text-muted"><i class="fa-solid fa-film"></i></div>';
        }
        const lbl = document.createElement('div');
        lbl.className = 'small text-truncate mt-1';
        lbl.style.fontSize = '11px';
        lbl.textContent = file.name;
        box.appendChild(lbl);
        wrap.appendChild(box);
    });
});
</script>
@endpush
