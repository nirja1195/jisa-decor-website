@extends('admin.layouts.app')

@section('title', 'All Categories')
@section('page_title', 'All Categories')

@section('content')
<style>
    .categories-panel {
        background: #FFFCF8;
        border: 1px solid #EBDCCB;
        border-radius: 22px;
        box-shadow: 0 8px 26px rgba(73, 36, 15, 0.05);
        padding: 20px 22px 22px;
        position: relative;
        z-index: 2;
    }

    .categories-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .jisa-search-input {
        border: 1px solid #DFD3C7;
        border-radius: 999px;
        height: 40px;
        padding: 7px 16px;
        font-size: 13.5px;
        min-width: 240px;
        background: #FFFFFF;
    }

    .jisa-search-input:focus {
        border-color: #F07800;
        box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.14);
        outline: none;
    }

    .categories-table-wrap {
        border: 1px solid #EFE0D0;
        border-radius: 18px;
        overflow: hidden;
        background: #FFFDFA;
    }

    .jisa-categories-table {
        margin-bottom: 0;
        font-size: 13.5px;
        color: #211A16;
    }

    .jisa-categories-table thead th {
        background: #FCEAD6;
        color: #211A16;
        font-weight: 700;
        font-size: 13px;
        border-bottom: 1px solid #EBDCCB;
        padding: 13px 16px;
        white-space: nowrap;
    }

    .jisa-categories-table tbody td {
        padding: 12px 16px;
        border-color: #F4E8DC;
        vertical-align: middle;
    }

    .jisa-categories-table tbody tr:hover td {
        background: #FFF6EC;
    }

    .category-thumb {
        width: 58px;
        height: 42px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #EBDCCB;
        background: #FFF8F1;
    }

    .slug-pill {
        background: #FFF3E5;
        color: #9A4D00;
        border: 1px solid #F2D6B8;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 12px;
    }

    @media (max-width: 767.98px) {
        .categories-panel {
            padding: 16px 14px 18px;
        }
        .jisa-search-input {
            min-width: 0;
            width: 100%;
        }
        .categories-search-form {
            width: 100%;
        }
    }
</style>

<div class="categories-panel">
    <div class="categories-toolbar">
        <form method="get" class="d-flex flex-wrap gap-2 align-items-center categories-search-form">
            <input
                type="text"
                name="search"
                class="form-control jisa-search-input"
                placeholder="Search category name or slug..."
                value="{{ request('search') }}"
            >
            <button class="btn btn-dark px-3" style="height:40px;border-radius:9px;" type="submit">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Search
            </button>
            @if(request('search'))
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-3" style="height:40px;border-radius:9px;display:inline-flex;align-items:center;">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-jisa px-3 py-2 rounded-3">
            <i class="fa-solid fa-plus me-1"></i> Add New Category
        </a>
    </div>

    <div class="categories-table-wrap">
        <div class="table-responsive">
            <table class="table jisa-categories-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Category Name</th>
                        <th>URL Slug</th>
                        <th>Parent Category</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <img
                                    src="{{ asset($category->image_path ?: 'assets/images/logo/logo.png') }}"
                                    alt="{{ $category->name }}"
                                    class="category-thumb"
                                >
                            </td>
                            <td>
                                <div class="fw-bold">{{ $category->name }}</div>
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    @if($category->show_on_home)
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Home</span>
                                    @endif
                                    @if($category->is_featured)
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Featured</span>
                                    @endif
                                    <span class="small text-muted">{{ $category->products_count }} product{{ $category->products_count === 1 ? '' : 's' }}</span>
                                </div>
                            </td>
                            <td><code class="slug-pill">/{{ $category->slug }}</code></td>
                            <td>
                                @if($category->parent)
                                    <span class="fw-medium">{{ $category->parent->name }}</span>
                                @else
                                    <span class="text-muted">Main Category</span>
                                @endif
                            </td>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary me-1">
                                    Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this category and its products?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($categories->hasPages())
        <div class="mt-3">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
