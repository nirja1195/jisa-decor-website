@extends('admin.layouts.app')

@section('title', $category->exists ? 'Edit Category' : 'Add New Category')
@section('page_title', $category->exists ? 'Edit Category: ' . $category->name : 'Add New Category')

@section('content')
<style>
    .category-form-card {
        background: #FFFCF8;
        border: 1px solid #EBDCCB;
        border-radius: 16px;
        box-shadow: 0 8px 26px rgba(73, 36, 15, 0.05);
        padding: 26px 28px 28px;
        position: relative;
        z-index: 2;
    }

    .jisa-field-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #211A16;
        margin-bottom: 8px;
    }

    .jisa-label-icon {
        color: #F07800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .jisa-input,
    .jisa-select,
    .jisa-textarea {
        border: 1px solid #DFD3C7;
        border-radius: 9px;
        background: #FFFFFF;
        color: #211A16;
        font-size: 14px;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .jisa-input,
    .jisa-select {
        height: 42px;
        padding: 8px 14px;
    }

    .jisa-textarea {
        padding: 10px 14px;
    }

    .jisa-input::placeholder,
    .jisa-textarea::placeholder {
        color: #9A8B80;
    }

    .jisa-input:focus,
    .jisa-select:focus,
    .jisa-textarea:focus {
        border-color: #F07800;
        box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.14);
        outline: none;
    }

    .settings-check-strip-wrap {
        display: flex;
        align-items: flex-end;
        height: 100%;
    }

    .settings-check-strip {
        width: 100%;
        min-height: 42px;
        background: #FFF5EA;
        border: 1px solid #F3E2D0;
        border-radius: 10px;
        padding: 8px 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px 28px;
    }

    @media (min-width: 768px) {
        .settings-check-strip-wrap {
            border-left: 1px solid #EDE0D4;
            padding-left: 20px;
        }
    }

    .jisa-check-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        cursor: pointer;
        font-size: 13.5px;
        font-weight: 500;
        color: #211A16;
    }

    .jisa-check-input {
        width: 17px;
        height: 17px;
        margin: 0;
        border-radius: 5px;
        border: 1.5px solid #D3C3B5;
        background-color: #FFFFFF;
        cursor: pointer;
        flex-shrink: 0;
    }

    .jisa-check-input:checked {
        background-color: #F07800;
        border-color: #F07800;
    }

    .jisa-check-input:focus {
        border-color: #F07800;
        box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.16);
    }

    /* Drag & Drop Upload Box */
    .upload-dropzone {
        border: 1.5px dashed #EF9E52;
        border-radius: 12px;
        background: #FFFBF6;
        padding: 26px 18px;
        text-align: center;
        cursor: pointer;
        transition: background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .upload-dropzone:hover,
    .upload-dropzone.is-dragover {
        background: #FFF3E5;
        border-color: #F07800;
        box-shadow: 0 0 0 4px rgba(240, 120, 0, 0.08);
    }

    .upload-cloud-icon {
        color: #F07800;
        margin-bottom: 8px;
    }

    .choose-files-link {
        color: #F07800;
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .category-preview-box {
        margin-top: 14px;
        background: #FFFFFF;
        border: 1px solid #EBDCCB;
        border-radius: 12px;
        padding: 12px 14px;
        display: inline-flex;
        align-items: center;
        gap: 14px;
        max-width: 100%;
    }

    .category-preview-box img {
        width: 96px;
        height: 70px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #EFE0D0;
        flex-shrink: 0;
    }

    .btn-save-category {
        background: linear-gradient(90deg, #F07800 0%, #E87500 100%);
        color: #FFFFFF;
        border: none;
        border-radius: 9px;
        padding: 10px 22px;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 5px 14px rgba(240, 120, 0, 0.28);
        transition: filter 0.18s ease, transform 0.15s ease;
    }

    .btn-save-category:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
        color: #FFFFFF;
    }

    .btn-cancel-category {
        background: #FFFFFF;
        color: #211A16;
        border: 1px solid #CFC6BE;
        border-radius: 9px;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-cancel-category:hover {
        background: #F7F2EC;
        border-color: #B4A79C;
        color: #211A16;
    }

    @media (max-width: 767.98px) {
        .category-form-card {
            padding: 18px 16px 20px;
        }
        .settings-check-strip {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
        }
        .category-actions-row {
            flex-direction: column;
        }
        .btn-save-category,
        .btn-cancel-category {
            width: 100%;
        }
    }
</style>

<div class="category-form-card">
    <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @if($category->exists) @method('PUT') @endif

        <!-- First Row: Category Details -->
        <div class="row g-3 mb-3">
            <div class="col-lg-4 col-md-6">
                <label class="jisa-field-label" for="categoryNameInput">
                    <span class="jisa-label-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 3 2 8 12 13 22 8 12 3"/><polyline points="2 12.5 12 17.5 22 12.5"/><polyline points="2 17 12 22 22 17"/></svg>
                    </span>
                    <span>Category Name *</span>
                </label>
                <input
                    type="text"
                    name="name"
                    id="categoryNameInput"
                    class="form-control jisa-input"
                    placeholder="Enter category name"
                    value="{{ old('name', $category->name) }}"
                    required
                >
            </div>

            <div class="col-lg-4 col-md-6">
                <label class="jisa-field-label" for="categorySlugInput">
                    <span class="jisa-label-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                    </span>
                    <span>URL Slug (optional)</span>
                </label>
                <input
                    type="text"
                    name="slug"
                    id="categorySlugInput"
                    class="form-control jisa-input"
                    placeholder="Enter URL slug"
                    value="{{ old('slug', $category->slug) }}"
                >
            </div>

            <div class="col-lg-4 col-md-12">
                <label class="jisa-field-label" for="parentCategorySelect">
                    <span class="jisa-label-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><path d="M6.5 10v7.5H14"/></svg>
                    </span>
                    <span>Parent Category</span>
                </label>
                <select name="parent_id" id="parentCategorySelect" class="form-select jisa-select">
                    <option value="">Main Category</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ (string) old('parent_id', $category->parent_id) === (string) $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Second Row: Category Description -->
        <div class="mb-3">
            <label class="jisa-field-label" for="categoryDescription">
                <span class="jisa-label-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                </span>
                <span>Description</span>
            </label>
            <textarea
                name="description"
                id="categoryDescription"
                class="form-control jisa-textarea"
                rows="4"
                placeholder="Enter category description..."
            >{{ old('description', $category->description) }}</textarea>
        </div>

        <!-- Third Row: Upload Category Image -->
        <div class="mb-4">
            <label class="jisa-field-label" for="categoryImageInput">
                <span class="jisa-label-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 16l-5-5-4 4-2-2-7 7"/></svg>
                </span>
                <span>Upload Category Image</span>
            </label>

            <div class="upload-dropzone" id="categoryDropzone" role="button" tabindex="0" aria-label="Upload Category Image">
                <div class="upload-cloud-icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/><path d="M12 12v9"/><path d="m8 16 4-4 4 4"/></svg>
                </div>
                <div class="fs-6">
                    <span class="choose-files-link">Choose Image</span>
                    <span class="fw-medium">or Drag &amp; Drop</span>
                </div>
                <div id="categoryFileStatus" class="small text-muted mt-1">No file chosen</div>
                <div class="small text-muted mt-1" style="font-size: 11.5px;">Recommended: 600×450 px JPG, JPEG, PNG, WEBP (max 5 MB)</div>
                <input
                    type="file"
                    name="image"
                    id="categoryImageInput"
                    class="d-none"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >
                <input type="hidden" name="remove_image" id="removeCategoryImageFlag" value="0">
            </div>

            <div id="categoryUploadError" class="alert alert-warning py-2 px-3 small mt-2 d-none"></div>

            <div id="categoryImagePreviewWrap" class="{{ $category->exists && $category->image_path ? '' : 'd-none' }}">
                <div class="category-preview-box">
                    <img
                        id="categoryPreviewImg"
                        src="{{ $category->exists && $category->image_path ? asset($category->image_path) : '' }}"
                        alt="{{ $category->name ?: 'Category Image Preview' }}"
                    >
                    <div class="min-w-0">
                        <div class="fw-semibold small text-dark text-truncate" id="categoryPreviewName" style="max-width: 240px;">
                            {{ $category->exists && $category->image_path ? basename($category->image_path) : '' }}
                        </div>
                        <div class="small text-muted mb-2" id="categoryPreviewSub">
                            {{ $category->exists && $category->image_path ? 'Current category image' : '' }}
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="replaceCategoryImageBtn">Replace</button>
                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" id="removeCategoryImageBtn">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Optional Collection Hero Banner Override -->
        <div class="mb-4">
            <label class="jisa-field-label" for="categoryHeroInput">
                <span class="jisa-label-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 16l-5-5-4 4-2-2-7 7"/></svg>
                </span>
                <span>Collection Page Hero Banner (optional)</span>
            </label>
            <input type="file" name="hero_image" id="categoryHeroInput" class="form-control jisa-input" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" onchange="if(this.files[0]){const img=document.getElementById('categoryHeroPrev');if(img){img.src=URL.createObjectURL(this.files[0]);img.classList.remove('d-none');}}">
            <div class="small text-muted mt-1" style="font-size:11.5px;">Optional override for this category's top banner (recommended: 1440×380 px JPG/PNG/WEBP).</div>
            <div class="mt-2 d-flex align-items-center gap-3">
                <img id="categoryHeroPrev" src="{{ $category->exists && $category->hero_image_path ? asset($category->hero_image_path) : '' }}" alt="Hero banner preview" class="{{ $category->exists && $category->hero_image_path ? '' : 'd-none' }}" style="height:46px;width:90px;object-fit:cover;border-radius:6px;border:1px solid #EBDCCB;">
                @if($category->exists && $category->hero_image_path)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_hero_image" id="remove_hero_image" value="1">
                        <label class="form-check-label small text-danger" for="remove_hero_image">Remove custom hero banner</label>
                    </div>
                @endif
            </div>
        </div>

        <!-- Fourth Row: Display Settings -->
        <div class="row g-3 mb-4 align-items-end">
            <div class="col-lg-3 col-md-4">
                <label class="jisa-field-label" for="sortOrderInput">
                    <span class="jisa-label-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg>
                    </span>
                    <span>Sort Order</span>
                </label>
                <input
                    type="number"
                    name="sort_order"
                    id="sortOrderInput"
                    class="form-control jisa-input"
                    min="0"
                    value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                >
            </div>

            <div class="col-lg-9 col-md-8">
                <div class="settings-check-strip-wrap">
                    <div class="settings-check-strip">
                        <label class="jisa-check-item" for="show_on_home">
                            <input class="form-check-input jisa-check-input" type="checkbox" name="show_on_home" id="show_on_home" value="1" {{ old('show_on_home', $category->show_on_home) ? 'checked' : '' }}>
                            <span>Show in Home</span>
                        </label>

                        <label class="jisa-check-item" for="is_featured">
                            <input class="form-check-input jisa-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $category->is_featured) ? 'checked' : '' }}>
                            <span>Featured Category</span>
                        </label>

                        <label class="jisa-check-item" for="is_active">
                            <input class="form-check-input jisa-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $category->exists ? $category->is_active : true) ? 'checked' : '' }}>
                            <span>Active</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fifth Row: Action Buttons -->
        <div class="d-flex flex-wrap gap-2 pt-2 category-actions-row">
            <button type="submit" class="btn-save-category">
                <i class="fa-regular fa-floppy-disk"></i>
                <span>{{ $category->exists ? 'Update Category' : 'Save Category' }}</span>
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn-cancel-category">
                <i class="fa-solid fa-xmark"></i>
                <span>Cancel</span>
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto-generate URL slug from Category Name (while allowing manual edits)
    const nameInput = document.getElementById('categoryNameInput');
    const slugInput = document.getElementById('categorySlugInput');
    let slugManuallyEdited = Boolean(slugInput && slugInput.value.trim() !== '');

    function toSlug(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }

    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function () {
            if (!slugManuallyEdited) {
                slugInput.value = toSlug(nameInput.value);
            }
        });

        slugInput.addEventListener('input', function () {
            slugManuallyEdited = slugInput.value.trim() !== '';
        });
    }

    // 2. Drag & Drop + Preview + Remove/Replace for Category Image
    const dropzone = document.getElementById('categoryDropzone');
    const fileInput = document.getElementById('categoryImageInput');
    const fileStatus = document.getElementById('categoryFileStatus');
    const errorBox = document.getElementById('categoryUploadError');
    const previewWrap = document.getElementById('categoryImagePreviewWrap');
    const previewImg = document.getElementById('categoryPreviewImg');
    const previewName = document.getElementById('categoryPreviewName');
    const previewSub = document.getElementById('categoryPreviewSub');
    const removeFlag = document.getElementById('removeCategoryImageFlag');
    const replaceBtn = document.getElementById('replaceCategoryImageBtn');
    const removeBtn = document.getElementById('removeCategoryImageBtn');

    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    const allowedExts = /\.(jpe?g|png|webp)$/i;
    const maxFileBytes = 5 * 1024 * 1024;

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function applySelectedFile(file) {
        if (!file) return;

        const typeValid = allowedTypes.includes(file.type) || allowedExts.test(file.name);
        if (!typeValid) {
            errorBox.textContent = file.name + ': unsupported format (only JPG, JPEG, PNG, WEBP allowed).';
            errorBox.classList.remove('d-none');
            fileInput.value = '';
            return;
        }
        if (file.size > maxFileBytes) {
            errorBox.textContent = file.name + ': exceeds 5 MB limit.';
            errorBox.classList.remove('d-none');
            fileInput.value = '';
            return;
        }

        errorBox.classList.add('d-none');
        errorBox.textContent = '';
        removeFlag.value = '0';

        const dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;

        fileStatus.textContent = file.name;
        previewName.textContent = file.name;
        previewSub.textContent = formatBytes(file.size) + ' • Ready to upload';

        const reader = new FileReader();
        reader.onload = function (ev) {
            previewImg.src = ev.target.result;
            previewWrap.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    if (dropzone && fileInput) {
        dropzone.addEventListener('click', function () {
            fileInput.click();
        });

        dropzone.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                fileInput.click();
            }
        });

        fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files[0]) {
                applySelectedFile(fileInput.files[0]);
            }
        });

        ['dragenter', 'dragover'].forEach(function (evtName) {
            dropzone.addEventListener(evtName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (evtName) {
            dropzone.addEventListener(evtName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', function (e) {
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
                applySelectedFile(e.dataTransfer.files[0]);
            }
        });
    }

    if (replaceBtn) {
        replaceBtn.addEventListener('click', function () {
            fileInput.click();
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            fileInput.value = '';
            removeFlag.value = '1';
            fileStatus.textContent = 'No file chosen';
            previewImg.src = '';
            previewWrap.classList.add('d-none');
            errorBox.classList.add('d-none');
        });
    }
});
</script>
@endpush
