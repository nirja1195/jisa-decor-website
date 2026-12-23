@extends('admin.layouts.app')

@section('title', 'Manage Dealers')
@section('page_title', 'Manage Dealers')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form method="get" class="d-flex gap-2 flex-wrap align-items-center flex-grow-1">
            <select name="state_tab" class="form-select form-select-sm flex-grow-1" style="max-width:220px;min-width:150px;">
                <option value="">All Regions</option>
                @foreach(['Madhya Pradesh', 'Maharastra & Rajasthan', 'Gujarat'] as $st)
                    <option value="{{ $st }}" {{ request('state_tab') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <input type="text" name="search" class="form-control form-control-sm flex-grow-1" style="max-width:220px;min-width:140px;" placeholder="Search name or city..." value="{{ request('search') }}">
            <button class="btn btn-sm btn-dark px-4" type="submit">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
            </button>
            @if(request()->hasAny(['state_tab', 'search']) && (request('state_tab') || request('search')))
                <a href="{{ route('admin.dealers.index') }}" class="btn btn-sm btn-outline-secondary px-3">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.dealers.create') }}" class="btn btn-sm btn-jisa px-4 py-2">
            <i class="fa-solid fa-plus me-1"></i> Add Dealer
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Dealer Name</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Region Tab</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dealers as $dealer)
                    <tr>
                        <td class="fw-semibold">{{ $dealer->name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $dealer->phone }}</span></td>
                        <td>{{ $dealer->city }}</td>
                        <td>{{ $dealer->state }}</td>
                        <td><span class="badge" style="background:#FFF3E5;color:#9A4D00;border:1px solid #F2D6B8;">{{ $dealer->state_tab }}</span></td>
                        <td><span class="badge bg-{{ $dealer->is_active ? 'success' : 'secondary' }}">{{ $dealer->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.dealers.edit', $dealer) }}" class="btn btn-sm btn-outline-primary px-3 me-1">
                                <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                            </a>
                            <form action="{{ route('admin.dealers.destroy', $dealer) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this dealer?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger px-3" type="submit">
                                    <i class="fa-solid fa-trash me-1"></i>Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No dealers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $dealers->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
