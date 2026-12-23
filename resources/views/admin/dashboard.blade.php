@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<style>
    .dashboard-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .dash-stat-card {
        background: #FFFCF8;
        border: 1px solid #EBDCCB;
        border-radius: 14px;
        padding: 20px 20px 22px;
        box-shadow: 0 6px 20px rgba(73, 36, 15, 0.045);
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        color: #211A16;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        min-height: 108px;
    }

    .dash-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(73, 36, 15, 0.08);
        border-color: #E2BFA0;
        color: #211A16;
    }

    .dash-stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 13px;
        background: #FFF1E2;
        color: #F07800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        position: relative;
        z-index: 2;
    }

    .dash-stat-body {
        position: relative;
        z-index: 2;
        min-width: 0;
    }

    .dash-stat-num {
        font-size: 27px;
        font-weight: 800;
        line-height: 1.12;
        color: #211A16;
        letter-spacing: -0.02em;
    }

    .dash-stat-num.is-orange {
        color: #F07800;
    }

    .dash-stat-label {
        font-size: 13px;
        font-weight: 500;
        color: #6E5A4F;
        margin-top: 4px;
        line-height: 1.3;
    }

    .dash-stat-wave {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 78px;
        height: 38px;
        pointer-events: none;
        z-index: 1;
    }

    .recent-enquiries-panel {
        background: #FFFCF8;
        border: 1px solid #EBDCCB;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(73, 36, 15, 0.05);
        padding: 20px 22px 22px;
        position: relative;
        z-index: 2;
    }

    .recent-enquiries-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .recent-enquiries-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-size: 16.5px;
        font-weight: 700;
        color: #211A16;
    }

    .recent-enquiries-table-wrap {
        border: 1px solid #EFE0D0;
        border-radius: 12px;
        overflow: hidden;
        background: #FFFDFA;
    }

    .jisa-enquiries-table {
        margin-bottom: 0;
        font-size: 13.5px;
        color: #211A16;
    }

    .jisa-enquiries-table thead th {
        background: #FCEAD6;
        color: #211A16;
        font-weight: 700;
        font-size: 13px;
        border-bottom: 1px solid #EBDCCB;
        padding: 13px 16px;
        white-space: nowrap;
    }

    .jisa-enquiries-table tbody td {
        padding: 13px 16px;
        border-color: #F4E8DC;
        background: transparent;
        vertical-align: middle;
    }

    .jisa-enquiries-table tbody tr.clickable-row {
        cursor: pointer;
    }

    .jisa-enquiries-table tbody tr:hover td {
        background: #FFF6EC;
    }

    .empty-inbox-state {
        padding: 38px 16px;
        text-align: center;
        color: #6E5A4F;
    }

    .empty-inbox-state svg {
        color: #DEB790;
        margin-bottom: 8px;
    }

    @media (max-width: 1199.98px) {
        .dashboard-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .dashboard-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .dash-stat-card {
            padding: 14px 12px 16px;
            gap: 10px;
            min-height: 92px;
        }
        .dash-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
        }
        .dash-stat-icon svg {
            width: 21px;
            height: 21px;
        }
        .dash-stat-num {
            font-size: 21px;
        }
        .dash-stat-label {
            font-size: 11.5px;
        }
        .recent-enquiries-panel {
            padding: 16px 14px 16px;
        }
    }

    @media (max-width: 399.98px) {
        .dashboard-stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $cardWaveSvg = '<svg class="dash-stat-wave" viewBox="0 0 80 40" width="80" height="40" aria-hidden="true"><path d="M8,40 C30,36 44,18 64,12 C71,10 76,6 80,0 L80,40 Z" fill="rgba(240, 120, 0, 0.16)"/><path d="M28,40 C46,34 55,18 80,14 L80,40 Z" fill="rgba(240, 120, 0, 0.42)"/></svg>';
@endphp

<div class="dashboard-stats-grid">
    <!-- Card 1: Total Products -->
    <a href="{{ route('admin.products.index') }}" class="dash-stat-card">
        <div class="dash-stat-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
        </div>
        <div class="dash-stat-body">
            <div class="dash-stat-num">{{ $stats['products'] }}</div>
            <div class="dash-stat-label">Total Products</div>
        </div>
        {!! $cardWaveSvg !!}
    </a>

    <!-- Card 2: Categories -->
    <a href="{{ route('admin.categories.index') }}" class="dash-stat-card">
        <div class="dash-stat-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 3 2 8 12 13 22 8 12 3"/><polyline points="2 12.5 12 17.5 22 12.5"/><polyline points="2 17 12 22 22 17"/></svg>
        </div>
        <div class="dash-stat-body">
            <div class="dash-stat-num">{{ $stats['categories'] }}</div>
            <div class="dash-stat-label">Categories</div>
        </div>
        {!! $cardWaveSvg !!}
    </a>

    <!-- Card 3: Dealers -->
    <a href="{{ route('admin.dealers.index') }}" class="dash-stat-card">
        <div class="dash-stat-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a3 3 0 0 1 0 5.75"/></svg>
        </div>
        <div class="dash-stat-body">
            <div class="dash-stat-num">{{ $stats['dealers'] }}</div>
            <div class="dash-stat-label">Dealers</div>
        </div>
        {!! $cardWaveSvg !!}
    </a>

    <!-- Card 4: Pending Reminders / Total Enquiries -->
    <a href="{{ route('admin.enquiries.index', ($stats['pending_reminders'] ?? 0) > 0 ? ['reminder' => 'pending'] : []) }}" class="dash-stat-card">
        <div class="dash-stat-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
        </div>
        <div class="dash-stat-body">
            <div class="dash-stat-num is-orange">{{ $stats['pending_reminders'] ?? 0 }} / {{ $stats['enquiries'] }}</div>
            <div class="dash-stat-label">Pending Reminders / Total Enquiries</div>
        </div>
        {!! $cardWaveSvg !!}
    </a>

    <!-- Card 5: Home Banners -->
    <a href="{{ route('admin.banners.index') }}" class="dash-stat-card">
        <div class="dash-stat-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 16l-5-5-4 4-2-2-7 7"/></svg>
        </div>
        <div class="dash-stat-body">
            <div class="dash-stat-num">{{ $stats['banners'] }}</div>
            <div class="dash-stat-label">Home Banners</div>
        </div>
        {!! $cardWaveSvg !!}
    </a>

    <!-- Card 6: Newsletter Subscribers -->
    <a href="{{ route('admin.subscribers.index') }}" class="dash-stat-card">
        <div class="dash-stat-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
        </div>
        <div class="dash-stat-body">
            <div class="dash-stat-num">{{ $stats['subscribers'] }}</div>
            <div class="dash-stat-label">Newsletter Subscribers</div>
        </div>
        {!! $cardWaveSvg !!}
    </a>

    <!-- Card 7: Catalogue Downloads -->
    <a href="{{ route('admin.catalogues.index') }}" class="dash-stat-card">
        <div class="dash-stat-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        </div>
        <div class="dash-stat-body">
            <div class="dash-stat-num">{{ $stats['catalogue_downloads'] }}</div>
            <div class="dash-stat-label">Catalogue Downloads</div>
        </div>
        {!! $cardWaveSvg !!}
    </a>
</div>

<!-- Recent Enquiries Section -->
<section class="recent-enquiries-panel">
    <div class="recent-enquiries-head">
        <h6 class="recent-enquiries-title">
            <span class="topbar-accent-bar" style="height:18px;"></span>
            <span>Recent Enquiries</span>
        </h6>
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-jisa px-3 py-2 rounded-3">
            View All
        </a>
    </div>

    <div class="recent-enquiries-table-wrap">
        <div class="table-responsive">
            <table class="table jisa-enquiries-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Source</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Category / Product</th>
                        <th>Read / Connect / Reply</th>
                        <th>Process Step</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentEnquiries as $enq)
                        <tr class="clickable-row" onclick="window.location='{{ route('admin.enquiries.index') }}'">
                            <td>
                                <strong>{{ $enq->full_name }}</strong>
                                @if($enq->firm_name)
                                    <div class="small text-muted">{{ $enq->firm_name }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($enq->source) }}</span>
                            </td>
                            <td class="text-nowrap">{{ $enq->phone }}</td>
                            <td>{{ $enq->city ?: '—' }}</td>
                            <td>{{ $enq->product_name ?: ($enq->product_category ?: '—') }}</td>
                            <td class="text-nowrap">
                                <span class="badge {{ $enq->is_read ? 'bg-success' : 'bg-warning text-dark' }}">{{ $enq->is_read ? 'Read' : 'Unread' }}</span>
                                <span class="badge {{ $enq->is_connected ? 'bg-success' : 'bg-danger' }}">{{ $enq->is_connected ? 'Connected' : 'Not Connected' }}</span>
                                <span class="badge {{ $enq->is_replied ? 'bg-success' : 'bg-danger' }}">{{ $enq->is_replied ? 'Replied' : 'Not Replied' }}</span>
                            </td>
                            <td class="text-nowrap">
                                <span class="badge {{ $enq->stepBadgeClass() }}">{{ $enq->stepLabel() }}</span>
                            </td>
                            <td class="text-nowrap">{{ $enq->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-0 border-0">
                                <div class="empty-inbox-state">
                                    <svg width="46" height="46" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14a2 2 0 0 0 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 11h-3.5a3.5 3.5 0 0 1-7 0H5V5h14v9z"/>
                                    </svg>
                                    <div class="fw-medium">No enquiries yet.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
