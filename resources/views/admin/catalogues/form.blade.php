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
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $catalogue->title) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $catalogue->sort_order ?? 0) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cover Image {{ $catalogue->exists ? '' : '*' }}</label>
                    <input type="file" name="cover_image" class="form-control" {{ $catalogue->exists ? '' : 'required' }}>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">PDF File {{ $catalogue->exists ? '' : '*' }}</label>
                    <input type="file" name="pdf_file" class="form-control" accept="application/pdf" {{ $catalogue->exists ? '' : 'required' }}>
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
