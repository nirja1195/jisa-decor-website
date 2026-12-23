@extends('admin.layouts.app')

@section('title', $catalogue->exists ? 'Edit Catalogue' : 'Add Catalogue')
@section('page_title', $catalogue->exists ? 'Edit Catalogue' : 'Add Catalogue')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <form action="{{ $catalogue->exists ? route('admin.catalogues.update', $catalogue) : route('admin.catalogues.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @if($catalogue->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Catalogue Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $catalogue->title) }}" placeholder="e.g. Crown Series Catalogue" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Card Icon</label>
                    <select name="icon_key" class="form-select">
                        @foreach([
                            'layers' => 'Layers / Laminate',
                            'sparkles' => 'Sparkles / Gloss',
                            'box' => 'Box / MDF',
                            'crown' => 'Crown Series',
                            'award' => 'Award / Prestige',
                            'mirror' => 'Dressing Table',
                            'table' => 'Center Table',
                            'bed' => 'Bedset',
                            'office' => 'Office Table',
                            'temple' => 'Temple / Mandir',
                            'sofa' => 'Sofa Series',
                        ] as $ik => $il)
                            <option value="{{ $ik }}" {{ old('icon_key', $catalogue->icon_key ?: 'layers') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $catalogue->sort_order ?? 0) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cover Image {{ $catalogue->exists ? '' : '*' }}</label>
                    <input type="file" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" {{ $catalogue->exists ? '' : 'required' }} onchange="if(this.files[0]){const p=document.getElementById('catCoverPrev');p.src=URL.createObjectURL(this.files[0]);p.classList.remove('d-none');}">
                    <div class="form-text">Recommended: 480×620 px JPG/PNG/WEBP (max 5 MB).</div>
                    <div class="mt-2">
                        <img id="catCoverPrev" src="{{ $catalogue->exists && $catalogue->cover_image_path ? asset($catalogue->cover_image_path) : '' }}" alt="Cover preview" class="img-fluid rounded border {{ $catalogue->exists && $catalogue->cover_image_path ? '' : 'd-none' }}" style="max-height:110px;object-fit:cover;">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">PDF File {{ $catalogue->exists ? '' : '*' }}</label>
                    <input type="file" name="pdf_file" class="form-control" accept="application/pdf" {{ $catalogue->exists ? '' : 'required' }}>
                    <div class="form-text">Downloadable PDF document only.</div>
                    @if($catalogue->exists && $catalogue->pdf_path)
                        <div class="mt-2 small">
                            Current PDF: <a href="{{ asset($catalogue->pdf_path) }}" target="_blank" class="fw-semibold text-decoration-underline">{{ basename($catalogue->pdf_path) }}</a>
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $catalogue->exists ? $catalogue->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-jisa px-4" type="submit">Save Catalogue</button>
                    <a href="{{ route('admin.catalogues.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
