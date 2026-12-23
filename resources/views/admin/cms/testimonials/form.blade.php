@extends('admin.layouts.app')

@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')
@section('page_title', $testimonial->exists ? 'Edit Testimonial' : 'Add New Testimonial')

@section('content')
<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;">
    <div class="card-body p-4">
        <form action="{{ $testimonial->exists ? route('admin.cms.testimonials.update', $testimonial) : route('admin.cms.testimonials.store') }}" method="post">
            @csrf
            @if($testimonial->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Customer Quote *</label>
                    <textarea name="quote" rows="4" class="form-control" placeholder="Enter customer feedback quote..." required>{{ old('quote', $testimonial->quote) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Author Name (optional)</label>
                    <input type="text" name="author_name" class="form-control" placeholder="e.g. Rajesh Patel" value="{{ old('author_name', $testimonial->author_name) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Author Role / City (optional)</label>
                    <input type="text" name="author_role" class="form-control" placeholder="e.g. Homeowner, Jamnagar" value="{{ old('author_role', $testimonial->author_role) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Rating (1–5)</label>
                    <input type="number" name="rating" class="form-control" min="1" max="5" value="{{ old('rating', $testimonial->rating ?? 5) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $testimonial->exists ? $testimonial->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">Active (Show on Home Page)</label>
                    </div>
                </div>
                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-jisa px-4">Save Testimonial</button>
                    <a href="{{ route('admin.cms.testimonials.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
