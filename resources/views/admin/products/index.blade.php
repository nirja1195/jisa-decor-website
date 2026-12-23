@extends('admin.layouts.app')

@section('title', 'Manage Products')
@section('page_title', 'Manage Products')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form method="get" class="d-flex gap-2 flex-wrap align-items-center flex-grow-1">
            <select name="category_id" class="form-select form-select-sm flex-grow-1" style="max-width:220px;min-width:150px;">
                <option value="">All Categories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <input type="text" name="search" class="form-control form-control-sm flex-grow-1" style="max-width:220px;min-width:140px;" placeholder="Search product..." value="{{ request('search') }}">
            <button class="btn btn-sm btn-dark px-4" type="submit">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
            </button>
            @if(request()->hasAny(['category_id', 'search']) && (request('category_id') || request('search')))
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary px-3">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-jisa px-4 py-2">
            <i class="fa-solid fa-plus me-1"></i> Add Product
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Home Featured</th>
                    <th>Images</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <img src="{{ asset($product->primary_image_path) }}" alt="{{ $product->name }}" style="width:68px;height:46px;object-fit:cover;border-radius:14px;border:1px solid #EBDCCB;">
                        </td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $product->category->name ?? '—' }}</span>
                        </td>
                        <td>
                            @if($product->is_featured)
                                <span class="badge" style="background:#FFF0DF;color:#C85A00;border:1px solid #F2D2B0;">Home Featured</span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $product->images->count() }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                {{ $product->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary px-3 me-1">
                                <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger px-3" type="submit">
                                    <i class="fa-solid fa-trash me-1"></i>Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No products found matching your filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
