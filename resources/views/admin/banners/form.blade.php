@extends('admin.layouts.app')

@section('title', $banner->exists ? 'Edit Banner' : 'Add Banner')
@section('page_title', $banner->exists ? 'Edit Banner' : 'Add Home Banner')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <form action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @if($banner->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $banner->subtitle) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Main Heading *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Button Text *</label>
                    <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $banner->button_text ?: 'Explore Now') }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Button URL *</label>
                    <input type="text" name="button_url" class="form-control" value="{{ old('button_url', $banner->button_url ?: '/products') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-semibold mb-0">Banner Image {{ $banner->exists ? '' : '*' }}</label>
                        <button type="button" class="btn btn-xs btn-outline-warning text-dark" onclick="JisaMediaPicker.open({ inputId:'banner_image_path', previewId:'prev_banner_image', type:'image' })">
                            <i class="fa-solid fa-photo-film me-1"></i> Media Library
                        </button>
                    </div>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control mb-2" onchange="previewBannerImg(this, 'prev_banner_image')">
                    <input type="text" id="banner_image_path" name="image_path" class="form-control form-control-sm" value="{{ old('image_path', $banner->image_path) }}" placeholder="Or pick from Media Library / paste path">
                    <div class="mt-2">
                        <img id="prev_banner_image" src="{{ $banner->image_path ? asset($banner->image_path) : '' }}" alt="Banner preview" class="img-fluid rounded border {{ $banner->image_path ? '' : 'd-none' }}" style="max-height:110px;object-fit:cover;">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Thumbnail Image (optional)</label>
                    <input type="file" name="thumb" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control mb-2" onchange="previewBannerImg(this, 'prev_thumb_image')">
                    <div class="mt-2">
                        <img id="prev_thumb_image" src="{{ $banner->thumb_path ? asset($banner->thumb_path) : '' }}" alt="Thumbnail preview" class="img-fluid rounded border {{ $banner->thumb_path ? '' : 'd-none' }}" style="max-height:110px;object-fit:cover;">
                    </div>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Slide Video (optional MP4 / WEBM, overrides image in hero slider)</label>
                    <input type="file" name="video" class="form-control" accept="video/mp4,video/webm,video/ogg">
                    @if($banner->exists && $banner->video_path)
                        <div class="mt-2 d-flex align-items-center gap-3">
                            <span class="small text-muted">Current video: <code>{{ $banner->video_path }}</code></span>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_video" id="remove_video" value="1">
                                <label class="form-check-label small text-danger" for="remove_video">Remove video</label>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $banner->exists ? $banner->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-jisa px-4" type="submit">Save Banner</button>
                    <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

@include('admin.cms.partials.media_picker_modal')

@push('scripts')
<script>
function previewBannerImg(input, imgId) {
    const img = document.getElementById(imgId);
    if (!img || !input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        img.src = e.target.result;
        img.classList.remove('d-none');
    };
    reader.readAsDataURL(input.files[0]);
}
</script>
@endpush
@endsection
