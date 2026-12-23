@extends('admin.layouts.app')

@section('title', $testimonial->exists ? 'Edit Customer Review' : 'Add New Customer Review')
@section('page_title', $testimonial->exists ? 'Edit Customer Review' : 'Add New Customer Review')

@section('content')
<style>
    .review-form-card {
        background: #FFFCF8;
        border: 1px solid #EBDCCB;
        border-radius: 22px;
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
        width: 18px;
        text-align: center;
        flex-shrink: 0;
    }

    .jisa-input,
    .jisa-select {
        height: 44px;
        border: 1px solid #DFD3C7;
        border-radius: 999px;
        background: #FFFFFF;
        color: #211A16;
        font-size: 14px;
        padding: 8px 16px;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .jisa-select {
        padding-right: 36px;
    }

    .jisa-textarea {
        border: 1px solid #DFD3C7;
        border-radius: 18px;
        background: #FFFFFF;
        color: #211A16;
        font-size: 14px;
        padding: 12px 16px;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .jisa-input:focus,
    .jisa-select:focus,
    .jisa-textarea:focus {
        border-color: #F07800;
        box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.14);
        outline: none;
    }

    /* Interactive 1-5 Star Rating Bar */
    .star-rating-picker {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 44px;
        padding: 6px 16px;
        border: 1px solid #DFD3C7;
        border-radius: 999px;
        background: #FFFFFF;
    }

    .star-pick-btn {
        background: transparent;
        border: none;
        padding: 2px 3px;
        font-size: 20px;
        line-height: 1;
        color: #E2D5C8;
        cursor: pointer;
        transition: transform 0.14s ease, color 0.14s ease;
    }

    .star-pick-btn.is-selected {
        color: #F07800;
    }

    .star-pick-btn:hover {
        transform: scale(1.15);
    }

    .star-rating-text {
        margin-left: auto;
        font-size: 13px;
        font-weight: 700;
        color: #8A4300;
        background: #FFF3E5;
        padding: 3px 10px;
        border-radius: 999px;
    }

    /* Settings Strip & Orange Toggles */
    .review-settings-strip {
        background: #FFF5EA;
        border: 1px solid #F3E2D0;
        border-radius: 18px;
        padding: 16px 20px;
    }

    .jisa-switch-wrap {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        margin: 0;
    }

    .jisa-switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 26px;
        flex-shrink: 0;
    }

    .jisa-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .jisa-switch-slider {
        position: absolute;
        inset: 0;
        background-color: #D7CCC2;
        border-radius: 999px;
        transition: background-color 0.2s ease;
    }

    .jisa-switch-slider::before {
        content: "";
        position: absolute;
        height: 20px;
        width: 20px;
        left: 3px;
        top: 3px;
        background-color: #FFFFFF;
        border-radius: 50%;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.16);
        transition: transform 0.2s ease;
    }

    .jisa-switch input:checked + .jisa-switch-slider {
        background-color: #F07800;
    }

    .jisa-switch input:checked + .jisa-switch-slider::before {
        transform: translateX(20px);
    }

    @media (max-width: 767.98px) {
        .review-form-card {
            padding: 18px 16px 22px;
        }
    }
</style>

@php
    $selectedRating = (int) old('rating', $testimonial->rating ?? 5);
    $selectedActive = (int) old('is_active', $testimonial->exists ? ($testimonial->is_active ? 1 : 0) : 1);
    $selectedFeatured = (int) old('is_featured', $testimonial->exists ? ($testimonial->is_featured ? 1 : 0) : 0);
    $selectedVisible = (bool) old('is_visible', $testimonial->exists ? $testimonial->is_visible : true);
@endphp

<div class="review-form-card">
    <form
        action="{{ $testimonial->exists ? route('admin.cms.testimonials.update', $testimonial) : route('admin.cms.testimonials.store') }}"
        method="post"
    >
        @csrf
        @if($testimonial->exists) @method('PUT') @endif

        <div class="row g-3">
            {{-- Row 1: Customer Name, Location / City, Product Name --}}
            <div class="col-12 col-md-4">
                <label class="jisa-field-label" for="author_name">
                    <span class="jisa-label-icon"><i class="fa-solid fa-user"></i></span>
                    <span>Customer Name <span class="text-danger">*</span></span>
                </label>
                <input
                    type="text"
                    id="author_name"
                    name="author_name"
                    class="form-control jisa-input"
                    placeholder="e.g. Rajesh Patel"
                    value="{{ old('author_name', $testimonial->author_name) }}"
                    maxlength="120"
                    required
                >
            </div>

            <div class="col-12 col-md-4">
                <label class="jisa-field-label" for="author_role">
                    <span class="jisa-label-icon"><i class="fa-solid fa-location-dot"></i></span>
                    <span>Customer Location / City</span>
                </label>
                <input
                    type="text"
                    id="author_role"
                    name="author_role"
                    class="form-control jisa-input"
                    placeholder="e.g. Rajkot, Gujarat"
                    value="{{ old('author_role', $testimonial->author_role) }}"
                    maxlength="120"
                >
            </div>

            <div class="col-12 col-md-4">
                <label class="jisa-field-label" for="product_name">
                    <span class="jisa-label-icon"><i class="fa-solid fa-couch"></i></span>
                    <span>Product Name (optional)</span>
                </label>
                <input
                    type="text"
                    id="product_name"
                    name="product_name"
                    class="form-control jisa-input"
                    list="jisaProductSuggestions"
                    placeholder="e.g. Tulip Bed or Crown Sofa"
                    value="{{ old('product_name', $testimonial->product_name) }}"
                    maxlength="160"
                >
                @if(isset($productSuggestions) && $productSuggestions->isNotEmpty())
                    <datalist id="jisaProductSuggestions">
                        @foreach($productSuggestions as $prodName)
                            <option value="{{ $prodName }}"></option>
                        @endforeach
                    </datalist>
                @endif
            </div>

            {{-- Row 2: Star Rating (1-5), Review Date, Display Order --}}
            <div class="col-12 col-md-4">
                <label class="jisa-field-label" for="ratingInput">
                    <span class="jisa-label-icon"><i class="fa-solid fa-star"></i></span>
                    <span>Star Rating (1 to 5) <span class="text-danger">*</span></span>
                </label>
                <input type="hidden" name="rating" id="ratingInput" value="{{ max(1, min(5, $selectedRating)) }}">
                <div class="star-rating-picker" id="starRatingPicker" role="radiogroup" aria-label="Star Rating">
                    @for($s = 1; $s <= 5; $s++)
                        <button
                            type="button"
                            class="star-pick-btn {{ $s <= $selectedRating ? 'is-selected' : '' }}"
                            data-rating="{{ $s }}"
                            aria-label="{{ $s }} Star{{ $s > 1 ? 's' : '' }}"
                        >
                            <i class="fa-solid fa-star"></i>
                        </button>
                    @endfor
                    <span class="star-rating-text" id="starRatingLabel">{{ max(1, min(5, $selectedRating)) }} / 5</span>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label class="jisa-field-label" for="review_date">
                    <span class="jisa-label-icon"><i class="fa-solid fa-calendar-days"></i></span>
                    <span>Review Date</span>
                </label>
                <input
                    type="date"
                    id="review_date"
                    name="review_date"
                    class="form-control jisa-input"
                    value="{{ old('review_date', $testimonial->review_date?->format('Y-m-d') ?? now()->toDateString()) }}"
                >
            </div>

            <div class="col-12 col-md-4">
                <label class="jisa-field-label" for="sort_order">
                    <span class="jisa-label-icon"><i class="fa-solid fa-arrow-up-1-9"></i></span>
                    <span>Display Order</span>
                </label>
                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    class="form-control jisa-input"
                    min="0"
                    value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}"
                >
            </div>

            {{-- Row 3: Review Text --}}
            <div class="col-12">
                <label class="jisa-field-label" for="quote">
                    <span class="jisa-label-icon"><i class="fa-solid fa-quote-left"></i></span>
                    <span>Customer Review Text <span class="text-danger">*</span></span>
                </label>
                <textarea
                    id="quote"
                    name="quote"
                    rows="4"
                    class="form-control jisa-textarea"
                    placeholder="Write the customer's review and furniture feedback here..."
                    maxlength="2000"
                    required
                >{{ old('quote', $testimonial->quote) }}</textarea>
            </div>

            {{-- Row 4: Status, Featured Review, Show on Website --}}
            <div class="col-12">
                <div class="review-settings-strip">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-md-4">
                            <label class="jisa-field-label mb-1" for="is_active">
                                <span class="jisa-label-icon"><i class="fa-solid fa-toggle-on"></i></span>
                                <span>Status</span>
                            </label>
                            <select name="is_active" id="is_active" class="form-select jisa-select">
                                <option value="1" {{ $selectedActive === 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $selectedActive === 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="jisa-field-label mb-1" for="is_featured">
                                <span class="jisa-label-icon"><i class="fa-solid fa-award"></i></span>
                                <span>Featured Review</span>
                            </label>
                            <select name="is_featured" id="is_featured" class="form-select jisa-select">
                                <option value="0" {{ $selectedFeatured === 0 ? 'selected' : '' }}>No (Standard Review)</option>
                                <option value="1" {{ $selectedFeatured === 1 ? 'selected' : '' }}>Yes (Featured Highlight)</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="jisa-field-label mb-1">
                                <span class="jisa-label-icon"><i class="fa-solid fa-globe"></i></span>
                                <span>Website Visibility</span>
                            </label>
                            <div class="d-flex align-items-center bg-white border rounded-pill px-3" style="height:44px;border-color:#DFD3C7 !important;">
                                <label class="jisa-switch-wrap w-100 justify-content-between">
                                    <span class="small fw-semibold text-dark" id="visibilityLabel">
                                        {{ $selectedVisible ? 'Show on Website' : 'Hidden from Website' }}
                                    </span>
                                    <span class="jisa-switch">
                                        <input type="hidden" name="is_visible" value="0">
                                        <input type="checkbox" name="is_visible" id="isVisibleSwitch" value="1" {{ $selectedVisible ? 'checked' : '' }}>
                                        <span class="jisa-switch-slider"></span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Row 6: Actions --}}
            <div class="col-12 pt-2 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-jisa px-4 py-2">
                    <i class="fa-solid fa-floppy-disk me-2"></i>{{ $testimonial->exists ? 'Update Review' : 'Save Review' }}
                </button>
                <a href="{{ route('admin.cms.testimonials.index') }}" class="btn btn-outline-secondary px-4 py-2">
                    <i class="fa-solid fa-xmark me-1"></i>Cancel
                </a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Interactive 1-5 Star Picker
    const ratingInput = document.getElementById('ratingInput');
    const ratingLabel = document.getElementById('starRatingLabel');
    const starBtns = Array.from(document.querySelectorAll('#starRatingPicker .star-pick-btn'));

    const updateStars = (val) => {
        ratingInput.value = String(val);
        ratingLabel.textContent = val + ' / 5';
        starBtns.forEach((btn) => {
            const btnVal = parseInt(btn.getAttribute('data-rating'), 10);
            btn.classList.toggle('is-selected', btnVal <= val);
        });
    };

    starBtns.forEach((btn) => {
        btn.addEventListener('click', function () {
            updateStars(parseInt(this.getAttribute('data-rating'), 10));
        });
    });

    // 2. Website Visibility Switch Label Sync
    const visSwitch = document.getElementById('isVisibleSwitch');
    const visLabel = document.getElementById('visibilityLabel');
    if (visSwitch && visLabel) {
        visSwitch.addEventListener('change', function () {
            visLabel.textContent = this.checked ? 'Show on Website' : 'Hidden from Website';
        });
    }
});
</script>
@endpush
