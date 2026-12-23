@extends('admin.layouts.app')

@section('title', $collection->exists ? 'Edit Signature Collection' : 'Add Signature Collection')
@section('page_title', $collection->exists ? 'Edit Signature Collection' : 'Add Signature Collection')

@section('content')
@php
    $previewSrc = \App\Services\CmsService::assetUrl(
        $collection->image_path ?? '',
        'assets/images/banners/signature-collection.jpg'
    );
@endphp

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <form
            action="{{ $collection->exists ? route('admin.signature-collections.update', $collection) : route('admin.signature-collections.store') }}"
            method="post"
            enctype="multipart/form-data"
        >
            @csrf
            @if($collection->exists)
                @method('PUT')
            @endif

            <div class="row g-3 mb-4">
                {{-- 1. Section Number / Eyebrow Text --}}
                <div class="col-md-5">
                    <label for="sc_eyebrow" class="form-label fw-semibold">Section Number / Eyebrow Text</label>
                    <input
                        type="text"
                        id="sc_eyebrow"
                        name="eyebrow"
                        class="form-control @error('eyebrow') is-invalid @enderror"
                        value="{{ old('eyebrow', $collection->eyebrow) }}"
                        placeholder="e.g. 02 — SIGNATURE COLLECTION"
                    >
                    @error('eyebrow')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 2. Main Heading --}}
                <div class="col-md-5">
                    <label for="sc_title" class="form-label fw-semibold">Main Heading <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="sc_title"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $collection->title) }}"
                        placeholder="e.g. Furniture with personality."
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 8. Display Order --}}
                <div class="col-md-2">
                    <label for="sc_sort_order" class="form-label fw-semibold">Display Order</label>
                    <input
                        type="number"
                        id="sc_sort_order"
                        name="sort_order"
                        min="0"
                        class="form-control @error('sort_order') is-invalid @enderror"
                        value="{{ old('sort_order', $collection->sort_order ?? 4) }}"
                    >
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 5. Description --}}
                <div class="col-12">
                    <label for="sc_description" class="form-label fw-semibold">Description</label>
                    <textarea
                        id="sc_description"
                        name="description"
                        rows="3"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="e.g. Explore Prestige, Crown, Classic and ISI Full Laminate collections."
                    >{{ old('description', $collection->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 6. Button Text --}}
                <div class="col-md-4">
                    <label for="sc_button_text" class="form-label fw-semibold">Button Text</label>
                    <input
                        type="text"
                        id="sc_button_text"
                        name="button_text"
                        class="form-control @error('button_text') is-invalid @enderror"
                        value="{{ old('button_text', $collection->button_text) }}"
                        placeholder="e.g. EXPLORE SERIES"
                    >
                    @error('button_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 7. Button Redirect URL --}}
                <div class="col-md-5">
                    <label for="sc_button_url" class="form-label fw-semibold">Button Redirect URL</label>
                    <input
                        type="text"
                        id="sc_button_url"
                        name="button_url"
                        class="form-control @error('button_url') is-invalid @enderror"
                        value="{{ old('button_url', $collection->button_url) }}"
                        placeholder="e.g. /products?series=signature"
                    >
                    @error('button_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 9. Active / Inactive Status --}}
                <div class="col-md-3 d-flex align-items-end pb-2">
                    <div class="form-check form-switch">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            name="is_active"
                            id="sc_is_active"
                            value="1"
                            {{ old('is_active', $collection->is_active ?? true) ? 'checked' : '' }}
                        >
                        <label class="form-check-label fw-semibold" for="sc_is_active">Active / Visible on Website</label>
                    </div>
                </div>
            </div>

            {{-- 3. Featured Image Upload + Preview & 4. Image Alt Text --}}
            <div class="border rounded-3 p-3 bg-white mb-4" style="border-color:#EBDCCB !important;">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-image me-2" style="color:#F07800;"></i>Featured Image &amp; SEO</h6>
                <div class="row g-3 align-items-start">
                    <div class="col-md-6">
                        <label for="sc_image_input" class="form-label fw-semibold">Featured Image Upload</label>
                        <input
                            type="file"
                            id="sc_image_input"
                            name="image"
                            class="form-control @error('image') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <div class="form-text">Recommended wide 16:5 landscape showroom banner (JPG, PNG, WEBP, max 10MB).</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <label for="sc_image_alt" class="form-label fw-semibold mt-3">Image Alt Text</label>
                        <input
                            type="text"
                            id="sc_image_alt"
                            name="image_alt"
                            class="form-control @error('image_alt') is-invalid @enderror"
                            value="{{ old('image_alt', $collection->image_alt) }}"
                            placeholder="e.g. Jisa Decor Signature Bedroom Furniture Collection"
                        >
                        @error('image_alt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($collection->exists && $collection->image_path)
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="remove_image" id="sc_remove_image" value="1">
                                <label class="form-check-label small text-danger" for="sc_remove_image">Remove current uploaded image (revert to default)</label>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold d-block">Live Image Preview</label>
                        <div style="border-radius:16px;overflow:hidden;border:1px solid #EBDCCB;background:#FAF7F2;aspect-ratio:16/5;">
                            <img
                                id="sc_image_preview"
                                src="{{ $previewSrc }}"
                                alt="{{ $collection->image_alt ?: 'Preview' }}"
                                style="width:100%;height:100%;object-fit:cover;object-position:center center;display:block;"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-jisa">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
                </button>
                <a href="{{ route('admin.signature-collections.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('sc_image_input');
    const previewImg = document.getElementById('sc_image_preview');
    if (fileInput && previewImg) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const objectUrl = URL.createObjectURL(file);
            previewImg.src = objectUrl;
            previewImg.onload = function () {
                URL.revokeObjectURL(objectUrl);
            };
        });
    }
});
</script>
@endpush
