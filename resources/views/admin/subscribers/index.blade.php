@extends('admin.layouts.app')

@section('title', 'Manage Subscribers')
@section('page_title', 'Newsletter Subscribers')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-bold"><i class="fa-solid fa-envelope-open-text text-warning me-2"></i>All Newsletter Subscribers</span>
        <span class="badge bg-light text-dark border">{{ $subscribers->total() }} Total</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Email Address</th>
                    <th>Status</th>
                    <th>Subscribed At</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscribers as $sub)
                    <tr>
                        <td><span class="badge bg-light text-dark border">#{{ $sub->id }}</span></td>
                        <td class="fw-semibold">{{ $sub->email }}</td>
                        <td><span class="badge bg-{{ $sub->is_active ? 'success' : 'secondary' }}">{{ $sub->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="small text-muted">{{ $sub->created_at->format('d M Y H:i') }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.subscribers.destroy', $sub) }}" method="post" onsubmit="return confirm('Remove subscriber?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger px-3" type="submit">
                                    <i class="fa-solid fa-trash me-1"></i>Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">No newsletter subscribers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $subscribers->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
