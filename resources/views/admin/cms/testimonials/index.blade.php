@extends('admin.layouts.app')

@section('title', 'Customer Reviews')
@section('page_title', 'Customer Reviews')

@section('content')
<style>
    .reviews-panel {
        background: #FFFCF8;
        border: 1px solid #EBDCCB;
        border-radius: 22px;
        box-shadow: 0 8px 26px rgba(73, 36, 15, 0.05);
        padding: 20px 22px 24px;
        position: relative;
        z-index: 2;
    }

    .reviews-top-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .reviews-stat-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }

    .reviews-stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 999px;
        background: #FFF4E8;
        border: 1px solid #F1DEC8;
        color: #49240F;
        font-size: 13px;
        font-weight: 600;
    }

    .reviews-stat-pill strong {
        color: #D96500;
        font-weight: 700;
    }

    .reviews-filter-bar {
        background: #FFF7EE;
        border: 1px solid #F1E1CF;
        border-radius: 18px;
        padding: 14px 16px;
        margin-bottom: 18px;
    }

    .reviews-search-input {
        height: 40px;
        border: 1px solid #DFD0C1;
        border-radius: 999px;
        padding: 7px 16px;
        font-size: 13.5px;
        background: #FFFFFF;
    }

    .reviews-filter-select {
        height: 40px;
        border: 1px solid #DFD0C1;
        border-radius: 999px;
        padding: 7px 34px 7px 14px;
        font-size: 13px;
        background-color: #FFFFFF;
    }

    .reviews-table-wrap {
        border: 1px solid #EFE0D0;
        border-radius: 18px;
        overflow: hidden;
        background: #FFFDFA;
    }

    .jisa-reviews-table {
        margin-bottom: 0;
        font-size: 12.5px;
        color: #211A16;
    }

    .jisa-reviews-table thead th {
        background: #FCEAD6;
        color: #211A16;
        font-weight: 700;
        font-size: 12px;
        border-bottom: 1px solid #EBDCCB;
        padding: 11px 9px !important;
        white-space: nowrap;
    }

    .jisa-reviews-table tbody td {
        padding: 10px 9px !important;
        border-color: #F4E8DC;
        vertical-align: middle;
    }

    .jisa-reviews-table tbody tr:hover td {
        background: #FFF6EC;
    }

    .review-avatar-img {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #F3D9BE;
        background: #FFF3E5;
        display: block;
    }

    .review-avatar-fallback {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FDE8D2 0%, #F8CCA0 100%);
        border: 2px solid #F2CCA4;
        color: #8A3F00;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        letter-spacing: 0.02em;
    }

    .review-quote-preview {
        max-width: 190px;
        color: #3A2E27;
        line-height: 1.4;
        font-size: 12.5px;
    }

    .review-product-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
        padding: 2px 8px;
        border-radius: 999px;
        background: #FFF3E5;
        border: 1px solid #F2D6B8;
        color: #9A4D00;
        font-size: 11px;
        font-weight: 600;
    }

    .review-status-pill {
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 9px;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
        transition: all 0.16s ease;
    }

    .review-status-pill.is-active {
        background: #E9F7EF;
        color: #166534;
        border-color: #B7E4C7;
    }

    .review-status-pill.is-inactive {
        background: #F5F1ED;
        color: #6E5D53;
        border-color: #DDD0C4;
    }

    .review-vis-pill.is-visible {
        background: #FFF4E6;
        color: #B55400;
        border-color: #F3CFA6;
    }

    .review-vis-pill.is-hidden {
        background: #FDECEC;
        color: #991B1B;
        border-color: #F5C2C2;
    }

    .review-feat-btn {
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 9px;
        border: 1px solid #E4D4C3;
        background: #FFFFFF;
        color: #6D5A4E;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }

    .review-feat-btn.is-featured {
        background: linear-gradient(90deg, #F07800 0%, #E87500 100%);
        border-color: #F07800;
        color: #FFFFFF;
        box-shadow: 0 3px 10px rgba(240, 120, 0, 0.22);
    }

    .order-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 26px;
        padding: 0 8px;
        border-radius: 999px;
        background: #FFF4E8;
        border: 1px solid #EED7BF;
        color: #49240F;
        font-weight: 700;
        font-size: 12px;
    }

    @media (max-width: 767.98px) {
        .reviews-panel {
            padding: 16px 14px 18px;
        }
    }
</style>

<div class="reviews-panel">
    <div class="reviews-top-row">
        <div>
            <p class="text-muted small mb-2">
                Manage customer reviews displayed on the JISA DECOR website. Only <strong>Active</strong> and <strong>Visible</strong> reviews appear publicly, sorted by Display Order.
            </p>
            <div class="reviews-stat-pills">
                <span class="reviews-stat-pill"><i class="fa-solid fa-comments text-warning"></i> Total: <strong>{{ $stats['total'] }}</strong></span>
                <span class="reviews-stat-pill"><i class="fa-solid fa-circle-check text-success"></i> Active: <strong>{{ $stats['active'] }}</strong></span>
                <span class="reviews-stat-pill"><i class="fa-solid fa-eye text-warning"></i> Visible on Website: <strong>{{ $stats['visible'] }}</strong></span>
                <span class="reviews-stat-pill"><i class="fa-solid fa-star text-warning"></i> Featured: <strong>{{ $stats['featured'] }}</strong></span>
            </div>
        </div>
        <a href="{{ route('admin.cms.testimonials.create') }}" class="btn btn-jisa px-4 py-2">
            <i class="fa-solid fa-plus me-1"></i> Add New Review
        </a>
    </div>

    <form method="get" action="{{ route('admin.cms.testimonials.index') }}" class="reviews-filter-bar">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-4 col-lg-3">
                <input
                    type="text"
                    name="search"
                    class="form-control reviews-search-input"
                    placeholder="Search name, city, product, review..."
                    value="{{ $search }}"
                >
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select reviews-filter-select" aria-label="Filter by status">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="visibility" class="form-select reviews-filter-select" aria-label="Filter by visibility">
                    <option value="all" {{ $visibility === 'all' ? 'selected' : '' }}>All Visibility</option>
                    <option value="visible" {{ $visibility === 'visible' ? 'selected' : '' }}>Shown on Site</option>
                    <option value="hidden" {{ $visibility === 'hidden' ? 'selected' : '' }}>Hidden</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="featured" class="form-select reviews-filter-select" aria-label="Filter by featured">
                    <option value="all" {{ $featured === 'all' ? 'selected' : '' }}>All Reviews</option>
                    <option value="featured" {{ $featured === 'featured' ? 'selected' : '' }}>Featured Only</option>
                    <option value="standard" {{ $featured === 'standard' ? 'selected' : '' }}>Standard</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="rating" class="form-select reviews-filter-select" aria-label="Filter by rating">
                    <option value="all" {{ $rating === 'all' ? 'selected' : '' }}>All Ratings</option>
                    @for($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ $rating === (string) $r ? 'selected' : '' }}>{{ $r }} Star{{ $r > 1 ? 's' : '' }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12 col-lg-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-1">
                <div class="d-flex align-items-center gap-2">
                    <label for="reviewSortSelect" class="small fw-semibold text-muted mb-0">Sort by:</label>
                    <select id="reviewSortSelect" name="sort" class="form-select reviews-filter-select" style="width:auto;min-width:190px;">
                        <option value="order_asc" {{ $sort === 'order_asc' ? 'selected' : '' }}>Display Order (Low–High)</option>
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest Date First</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest Date First</option>
                        <option value="rating_desc" {{ $sort === 'rating_desc' ? 'selected' : '' }}>Highest Rating</option>
                        <option value="rating_asc" {{ $sort === 'rating_asc' ? 'selected' : '' }}>Lowest Rating</option>
                        <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Customer Name (A–Z)</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark px-4" style="height:38px;">
                        <i class="fa-solid fa-filter me-1"></i> Apply Filters
                    </button>
                    @if(!$isUnfilteredDefaultOrder)
                        <a href="{{ route('admin.cms.testimonials.index') }}" class="btn btn-outline-secondary px-3" style="height:38px;line-height:24px;">
                            <i class="fa-solid fa-rotate-left me-1"></i> Reset
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>

    <div class="reviews-table-wrap">
        <div class="table-responsive">
            <table class="table table-hover jisa-reviews-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer Name</th>
                        <th>Location</th>
                        <th>Review Text</th>
                        <th>Rating</th>
                        <th>Status / Site</th>
                        <th>Featured</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $idx => $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="order-chip">{{ $item->sort_order }}</span>
                                    @if($isUnfilteredDefaultOrder)
                                        <form action="{{ route('admin.cms.testimonials.reorder') }}" method="post" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="testimonial_id" value="{{ $item->id }}">
                                            <input type="hidden" name="direction" value="up">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" {{ $idx === 0 ? 'disabled' : '' }} title="Move Up">
                                                <i class="fa-solid fa-arrow-up small"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.cms.testimonials.reorder') }}" method="post" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="testimonial_id" value="{{ $item->id }}">
                                            <input type="hidden" name="direction" value="down">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" {{ $idx === $testimonials->count() - 1 ? 'disabled' : '' }} title="Move Down">
                                                <i class="fa-solid fa-arrow-down small"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $item->author_name ?: 'Verified Customer' }}</div>
                                @if($item->product_name)
                                    <div class="review-product-chip">
                                        <i class="fa-solid fa-couch"></i>
                                        <span>{{ $item->product_name }}</span>
                                    </div>
                                @endif
                                @if($item->review_date)
                                    <div class="small text-muted mt-1">
                                        <i class="fa-regular fa-calendar me-1"></i>{{ $item->review_date->format('d M Y') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($item->author_role)
                                    <span><i class="fa-solid fa-location-dot text-warning me-1"></i>{{ $item->author_role }}</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="review-quote-preview" title="{{ $item->quote }}">
                                    {{ Str::limit($item->quote, 78) }}
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <div class="text-warning d-inline-flex align-items-center gap-0" title="{{ $item->rating }} out of 5 stars">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="fa-{{ $s <= $item->rating ? 'solid' : 'regular' }} fa-star" style="font-size:11px;"></i>
                                    @endfor
                                    <span class="ms-1 text-dark fw-semibold" style="font-size:11.5px;">{{ $item->rating }}/5</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1 align-items-start">
                                    <form action="{{ route('admin.cms.testimonials.toggle', $item) }}" method="post">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="review-status-pill {{ $item->is_active ? 'is-active' : 'is-inactive' }}" title="Click to toggle Active / Inactive">
                                            <i class="fa-solid fa-{{ $item->is_active ? 'circle-check' : 'circle-pause' }}"></i>
                                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.cms.testimonials.toggle-visibility', $item) }}" method="post">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="review-status-pill review-vis-pill {{ $item->is_visible ? 'is-visible' : 'is-hidden' }}" title="Click to Show / Hide on Website">
                                            <i class="fa-solid fa-{{ $item->is_visible ? 'eye' : 'eye-slash' }}"></i>
                                            {{ $item->is_visible ? 'Visible' : 'Hidden' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.cms.testimonials.toggle-featured', $item) }}" method="post">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="review-feat-btn {{ $item->is_featured ? 'is-featured' : '' }}" title="Click to mark/unmark Featured">
                                        <i class="fa-{{ $item->is_featured ? 'solid' : 'regular' }} fa-star"></i>
                                        {{ $item->is_featured ? 'Featured' : 'Standard' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.cms.testimonials.edit', $item) }}" class="btn btn-sm btn-outline-primary me-1 px-2" style="font-size:12px;" title="Edit Review">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.cms.testimonials.destroy', $item) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this customer review permanently? Any uploaded customer photo will also be removed.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2" style="font-size:12px;" title="Delete Review">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-regular fa-comment-dots fa-2x mb-2 d-block text-warning"></i>
                                No customer reviews matched your filter.
                                <div class="mt-2">
                                    <a href="{{ route('admin.cms.testimonials.create') }}" class="btn btn-sm btn-jisa px-3">Add First Review</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
