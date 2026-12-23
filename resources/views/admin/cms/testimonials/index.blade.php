@extends('admin.layouts.app')

@section('title', 'Testimonials CMS')
@section('page_title', 'Customer Testimonials')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted small mb-0">Create, edit, reorder, enable/disable, or delete testimonials shown on the Home page.</p>
    <a href="{{ route('admin.cms.testimonials.create') }}" class="btn btn-sm btn-jisa">
        <i class="fa-solid fa-plus me-1"></i> Add Testimonial
    </a>
</div>

<div class="card border-0 shadow-sm" style="background:#FFFCF8;border:1px solid #EBDCCB !important;border-radius:16px;overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#FCEAD6;">
                <tr>
                    <th style="width:100px;">Order</th>
                    <th>Quote</th>
                    <th>Author</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $idx => $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-light text-dark border">{{ $item->sort_order }}</span>
                                <form action="{{ route('admin.cms.testimonials.reorder') }}" method="post" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="testimonial_id" value="{{ $item->id }}">
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" {{ $idx === 0 ? 'disabled' : '' }} title="Move Up">
                                        <i class="fa-solid fa-arrow-up small"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.cms.testimonials.reorder') }}" method="post" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="testimonial_id" value="{{ $item->id }}">
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-0 px-1" {{ $idx === $testimonials->count() - 1 ? 'disabled' : '' }} title="Move Down">
                                        <i class="fa-solid fa-arrow-down small"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td style="max-width:440px;">{{ Str::limit($item->quote, 130) }}</td>
                        <td>
                            @if($item->author_name)
                                <div class="fw-semibold">{{ $item->author_name }}</div>
                                @if($item->author_role)<div class="small text-muted">{{ $item->author_role }}</div>@endif
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="text-warning text-nowrap">
                            @for($s = 1; $s <= 5; $s++)
                                <i class="fa-{{ $s <= $item->rating ? 'solid' : 'regular' }} fa-star small"></i>
                            @endfor
                        </td>
                        <td>
                            <form action="{{ route('admin.cms.testimonials.toggle', $item) }}" method="post">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $item->is_active ? 'btn-success' : 'btn-outline-secondary' }} py-0 px-2">
                                    {{ $item->is_active ? 'Active' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.cms.testimonials.edit', $item) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                            <form action="{{ route('admin.cms.testimonials.destroy', $item) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this testimonial?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No testimonials created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
