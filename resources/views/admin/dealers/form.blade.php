@extends('admin.layouts.app')

@section('title', $dealer->exists ? 'Edit Dealer' : 'Add Dealer')
@section('page_title', $dealer->exists ? 'Edit Dealer' : 'Add Dealer')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <form action="{{ $dealer->exists ? route('admin.dealers.update', $dealer) : route('admin.dealers.store') }}" method="post">
            @csrf
            @if($dealer->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Region Tab *</label>
                    <select name="state_tab" class="form-select" required>
                        @foreach(['Madhya Pradesh', 'Maharastra & Rajasthan', 'Gujarat'] as $st)
                            <option value="{{ $st }}" {{ old('state_tab', $dealer->state_tab) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">State Name *</label>
                    <input type="text" name="state" class="form-control" value="{{ old('state', $dealer->state) }}" placeholder="e.g. Gujarat" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">City *</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $dealer->city) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Dealer Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $dealer->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Phone Number *</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $dealer->phone) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $dealer->sort_order ?? 0) }}">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $dealer->exists ? $dealer->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-jisa px-4" type="submit">Save Dealer</button>
                    <a href="{{ route('admin.dealers.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
