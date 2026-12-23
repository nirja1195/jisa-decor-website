@extends('admin.layouts.app')

@section('title', 'Manage Enquiries')
@section('page_title', 'Manage Enquiries')

@section('content')
<style>
    .enquiry-row { cursor: pointer; transition: background-color 0.15s ease; }
    .enquiry-row.is-unread { background-color: #fffbeb; border-left: 4px solid #f59e0b; }
    .enquiry-row.is-unread td:first-child { font-weight: 600; }
    .enquiry-row:hover { background-color: #FFF6EC !important; }
    .summary-pill { border-radius: 20px; border: 1px solid #EBDCCB; background: #FFFCF8; padding: 14px 18px; display: block; text-decoration: none; color: inherit; box-shadow: 0 4px 14px rgba(73, 36, 15, 0.04); transition: border-color 0.15s, box-shadow 0.15s, transform 0.15s; }
    .summary-pill:hover, .summary-pill.active-filter { border-color: #F07800; box-shadow: 0 6px 18px rgba(240, 120, 0, 0.16); color: inherit; transform: translateY(-1px); }
    .status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 4px; }
</style>

@if($summary['pending_reminders'] > 0)
    <div class="alert alert-warning border-warning d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-sm mb-3">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-bell fa-shake text-warning fs-5"></i>
            <div>
                <strong>Follow-up Reminder:</strong>
                <strong>{{ $summary['pending_reminders'] }}</strong> enquiry{{ $summary['pending_reminders'] === 1 ? '' : 's' }} pending action
                <span class="text-muted ms-1">
                    ({{ $summary['unread'] }} unread, {{ $summary['not_connected'] }} not connected, {{ $summary['not_replied'] }} not replied)
                </span>
            </div>
        </div>
        <div class="d-flex gap-2">
            @if(request('reminder') !== 'pending')
                <a href="{{ route('admin.enquiries.index', ['reminder' => 'pending']) }}" class="btn btn-sm btn-dark">
                    Show Pending Reminders
                </a>
            @else
                <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-outline-dark">
                    Show All Enquiries
                </a>
            @endif
        </div>
    </div>
@endif

<div class="row g-2 mb-3">
    <div class="col-6 col-md">
        <a href="{{ route('admin.enquiries.index') }}" class="summary-pill {{ !request('reminder') && !request('status') ? 'active-filter' : '' }}">
            <div class="small text-muted">Total Enquiries</div>
            <div class="fs-4 fw-bold">{{ $summary['total'] }}</div>
        </a>
    </div>
    <div class="col-6 col-md">
        <a href="{{ route('admin.enquiries.index', ['reminder' => 'unread']) }}" class="summary-pill {{ request('reminder') === 'unread' ? 'active-filter' : '' }}">
            <div class="small text-muted">Unread</div>
            <div class="fs-4 fw-bold text-warning">{{ $summary['unread'] }}</div>
        </a>
    </div>
    <div class="col-6 col-md">
        <a href="{{ route('admin.enquiries.index', ['reminder' => 'not_connected']) }}" class="summary-pill {{ request('reminder') === 'not_connected' ? 'active-filter' : '' }}">
            <div class="small text-muted">Not Connected</div>
            <div class="fs-4 fw-bold text-danger">{{ $summary['not_connected'] }}</div>
        </a>
    </div>
    <div class="col-6 col-md">
        <a href="{{ route('admin.enquiries.index', ['reminder' => 'not_replied']) }}" class="summary-pill {{ request('reminder') === 'not_replied' ? 'active-filter' : '' }}">
            <div class="small text-muted">Not Replied</div>
            <div class="fs-4 fw-bold text-danger">{{ $summary['not_replied'] }}</div>
        </a>
    </div>
    <div class="col-12 col-md">
        <a href="{{ route('admin.enquiries.index', ['reminder' => 'pending']) }}" class="summary-pill {{ request('reminder') === 'pending' ? 'active-filter' : '' }}">
            <div class="small text-muted">Pending Reminders</div>
            <div class="fs-4 fw-bold text-primary">{{ $summary['pending_reminders'] }}</div>
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-3 px-3">
        <form method="get" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search name, phone, city, product...">
            </div>
            <div class="col-md-2">
                <select name="source" class="form-select form-select-sm">
                    <option value="">All Sources</option>
                    @foreach(['popup', 'page', 'contact', 'product'] as $src)
                        <option value="{{ $src }}" {{ request('source') === $src ? 'selected' : '' }}>{{ ucfirst($src) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Process Steps</option>
                    @foreach($steps as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="reminder" class="form-select form-select-sm">
                    <option value="">All Follow-ups</option>
                    <option value="pending" {{ request('reminder') === 'pending' ? 'selected' : '' }}>Pending Reminders</option>
                    <option value="unread" {{ request('reminder') === 'unread' ? 'selected' : '' }}>Unread Only</option>
                    <option value="not_connected" {{ request('reminder') === 'not_connected' ? 'selected' : '' }}>Not Connected</option>
                    <option value="not_replied" {{ request('reminder') === 'not_replied' ? 'selected' : '' }}>Not Replied</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-sm btn-dark flex-grow-1" type="submit">Filter</button>
                @if(request()->hasAny(['search', 'source', 'status', 'reminder']))
                    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <span class="small text-muted">
            <i class="fa-solid fa-hand-pointer me-1 text-warning"></i> Click any enquiry row to open full details, mark as read, track connect/reply, and update process step.
        </span>
        <span class="badge bg-light text-dark border">Showing {{ $enquiries->count() }} of {{ $enquiries->total() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Name / Firm</th>
                    <th>Contact</th>
                    <th>City</th>
                    <th>Category / Product</th>
                    <th>Message</th>
                    <th>Read / Connect / Reply</th>
                    <th>Process Step</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enquiries as $enq)
                    @php
                        $payload = [
                            'id' => $enq->id,
                            'source' => ucfirst($enq->source),
                            'full_name' => $enq->full_name,
                            'firm_name' => $enq->firm_name,
                            'email' => $enq->email,
                            'phone' => $enq->phone,
                            'city' => $enq->city,
                            'product_display' => $enq->product_name ?: $enq->product_category,
                            'message' => $enq->message,
                            'status' => $enq->status,
                            'step_label' => $enq->stepLabel(),
                            'is_read' => $enq->is_read,
                            'read_at' => $enq->read_at?->format('d M Y, h:i A'),
                            'is_connected' => $enq->is_connected,
                            'connected_at' => $enq->connected_at?->format('d M Y, h:i A'),
                            'is_replied' => $enq->is_replied,
                            'replied_at' => $enq->replied_at?->format('d M Y, h:i A'),
                            'reminder_at' => $enq->reminder_at?->format('Y-m-d\TH:i'),
                            'reminder_display' => $enq->reminder_at?->format('d M Y, h:i A'),
                            'admin_notes' => $enq->admin_notes,
                            'created_at' => $enq->created_at->format('d M Y, h:i A'),
                            'update_url' => route('admin.enquiries.update', $enq),
                            'mark_read_url' => route('admin.enquiries.markRead', $enq),
                        ];
                    @endphp
                    <tr class="enquiry-row {{ !$enq->is_read ? 'is-unread' : '' }}" data-enquiry="{{ json_encode($payload) }}">
                        <td>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <strong>{{ $enq->full_name }}</strong>
                                @if(!$enq->is_read)
                                    <span class="badge bg-warning text-dark js-unread-badge">UNREAD</span>
                                @endif
                            </div>
                            @if($enq->firm_name)
                                <div class="small text-muted">{{ $enq->firm_name }}</div>
                            @endif
                            <span class="badge bg-secondary mt-1">{{ ucfirst($enq->source) }}</span>
                        </td>
                        <td>
                            <div>
                                <a href="tel:{{ $enq->phone }}" class="text-decoration-none fw-semibold" onclick="event.stopPropagation()">
                                    <i class="fa-solid fa-phone me-1 small text-success"></i>{{ $enq->phone }}
                                </a>
                            </div>
                            @if($enq->email)
                                <div class="small text-muted">
                                    <a href="mailto:{{ $enq->email }}" class="text-muted text-decoration-none" onclick="event.stopPropagation()">{{ $enq->email }}</a>
                                </div>
                            @endif
                        </td>
                        <td>{{ $enq->city ?: '—' }}</td>
                        <td>{{ $enq->product_name ?: ($enq->product_category ?: '—') }}</td>
                        <td style="max-width:220px;">
                            <div class="small">{{ Str::limit($enq->message, 85) ?: '—' }}</div>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge {{ $enq->is_read ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning text-dark' }}">
                                        {{ $enq->is_read ? 'Read' : 'Unread' }}
                                    </span>
                                    <span class="badge {{ $enq->is_connected ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }}">
                                        {{ $enq->is_connected ? 'Connected' : 'Not Connected' }}
                                    </span>
                                    <span class="badge {{ $enq->is_replied ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }}">
                                        {{ $enq->is_replied ? 'Replied' : 'Not Replied' }}
                                    </span>
                                </div>
                                @if($enq->reminder_at && $enq->status !== 'resolved')
                                    <div class="small {{ $enq->reminder_at->lte(now()) ? 'text-danger fw-semibold' : 'text-muted' }}">
                                        <i class="fa-regular fa-clock me-1"></i>Reminder: {{ $enq->reminder_at->format('d M, h:i A') }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td onclick="event.stopPropagation()">
                            <form action="{{ route('admin.enquiries.status', $enq) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="min-width:190px;" onchange="this.form.submit()">
                                    @foreach($steps as $key => $label)
                                        <option value="{{ $key }}" {{ $enq->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="small text-nowrap">{{ $enq->created_at->format('d M Y, h:i A') }}</td>
                        <td class="text-end text-nowrap" onclick="event.stopPropagation()">
                            <button type="button" class="btn btn-sm btn-jisa me-1 js-open-enquiry">Open</button>
                            <form action="{{ route('admin.enquiries.destroy', $enq) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this enquiry?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No enquiries found matching the selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $enquiries->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Enquiry Details & Workflow Modal -->
<div class="modal fade" id="enquiryDetailModal" tabindex="-1" aria-labelledby="enquiryDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <div>
                    <h5 class="modal-title mb-0" id="enquiryDetailModalLabel">
                        Enquiry #<span id="modalEnqId"></span> — <span id="modalEnqName"></span>
                    </h5>
                    <div class="small text-white-50 mt-1">
                        Source: <span id="modalEnqSource" class="badge bg-warning text-dark"></span>
                        <span class="ms-2">Received: <span id="modalEnqCreated"></span></span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="modalEnquiryForm" method="post">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div id="modalReminderAlert" class="alert alert-warning d-none align-items-center justify-content-between gap-2 py-2">
                        <div>
                            <i class="fa-solid fa-bell me-1"></i>
                            <span id="modalReminderText">Reminder: Action pending for this enquiry.</span>
                        </div>
                        <button type="button" id="modalQuickMarkReadBtn" class="btn btn-sm btn-dark d-none">
                            <i class="fa-solid fa-check me-1"></i> Mark as Read
                        </button>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="small text-muted text-uppercase fw-bold mb-2">Customer Details</div>
                                <div class="mb-1"><strong>Name:</strong> <span id="modalDetailName"></span></div>
                                <div class="mb-1"><strong>Firm:</strong> <span id="modalDetailFirm"></span></div>
                                <div class="mb-1"><strong>City:</strong> <span id="modalDetailCity"></span></div>
                                <div class="mb-1"><strong>Product / Category:</strong> <span id="modalDetailProduct"></span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="small text-muted text-uppercase fw-bold mb-2">Contact & Quick Actions</div>
                                <div class="mb-2">
                                    <strong>Phone:</strong> <span id="modalDetailPhone"></span>
                                </div>
                                <div class="mb-3">
                                    <strong>Email:</strong> <span id="modalDetailEmail"></span>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <a id="modalCallLink" href="#" class="btn btn-sm btn-success">
                                        <i class="fa-solid fa-phone me-1"></i> Call
                                    </a>
                                    <a id="modalWhatsappLink" href="#" target="_blank" class="btn btn-sm btn-outline-success">
                                        <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
                                    </a>
                                    <a id="modalEmailLink" href="#" class="btn btn-sm btn-outline-primary d-none">
                                        <i class="fa-solid fa-envelope me-1"></i> Reply by Email
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded p-3 mb-3 bg-white">
                        <div class="small text-muted text-uppercase fw-bold mb-1">Enquiry Message</div>
                        <div id="modalDetailMessage" class="mb-0" style="white-space: pre-wrap;"></div>
                    </div>

                    <div class="border rounded p-3 bg-light">
                        <div class="small text-muted text-uppercase fw-bold mb-3">Read, Connect, Reply & Process Step</div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch p-2 border rounded bg-white">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="modalIsRead" name="is_read" value="1">
                                    <label class="form-check-label fw-semibold" for="modalIsRead">Enquiry Read</label>
                                    <div class="small text-muted mt-1" id="modalReadAt">Not read yet</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch p-2 border rounded bg-white">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="modalIsConnected" name="is_connected" value="1">
                                    <label class="form-check-label fw-semibold" for="modalIsConnected">Connected</label>
                                    <div class="small text-muted mt-1" id="modalConnectedAt">Not connected yet</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch p-2 border rounded bg-white">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="modalIsReplied" name="is_replied" value="1">
                                    <label class="form-check-label fw-semibold" for="modalIsReplied">Replied</label>
                                    <div class="small text-muted mt-1" id="modalRepliedAt">Not replied yet</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="modalProcessStep" class="form-label fw-semibold">Process Step</label>
                                <select name="status" id="modalProcessStep" class="form-select">
                                    @foreach($steps as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="modalReminderAt" class="form-label fw-semibold">Follow-up Reminder Date & Time</label>
                                <input type="datetime-local" name="reminder_at" id="modalReminderAt" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="modalAdminNotes" class="form-label fw-semibold">Admin Notes / Reply Summary</label>
                                <textarea name="admin_notes" id="modalAdminNotes" rows="3" class="form-control" placeholder="Add call summary, quote details, or next follow-up notes..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-jisa">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('enquiryDetailModal');
    if (!modalEl) return;

    const bsModal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('modalEnquiryForm');
    const isReadInput = document.getElementById('modalIsRead');
    const isConnectedInput = document.getElementById('modalIsConnected');
    const isRepliedInput = document.getElementById('modalIsReplied');
    const stepSelect = document.getElementById('modalProcessStep');
    const quickMarkReadBtn = document.getElementById('modalQuickMarkReadBtn');
    const reminderAlert = document.getElementById('modalReminderAlert');
    const reminderText = document.getElementById('modalReminderText');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    let activeRow = null;
    let activeData = null;

    function updateModalReminderNotice() {
        const pending = [];
        if (!isReadInput.checked) pending.push('Not Read');
        if (!isConnectedInput.checked) pending.push('Not Connected');
        if (!isRepliedInput.checked) pending.push('Not Replied');

        if (pending.length > 0 && stepSelect.value !== 'resolved') {
            reminderAlert.classList.remove('d-none');
            reminderAlert.classList.add('d-flex');
            reminderText.textContent = 'Reminder: ' + pending.join(', ') + ' — please follow up with this enquiry.';
        } else {
            reminderAlert.classList.add('d-none');
            reminderAlert.classList.remove('d-flex');
        }

        if (!isReadInput.checked) {
            quickMarkReadBtn.classList.remove('d-none');
        } else {
            quickMarkReadBtn.classList.add('d-none');
        }
    }

    function openEnquiryModal(row) {
        const data = JSON.parse(row.dataset.enquiry);
        activeRow = row;
        activeData = data;

        form.action = data.update_url;
        document.getElementById('modalEnqId').textContent = data.id;
        document.getElementById('modalEnqName').textContent = data.full_name;
        document.getElementById('modalEnqSource').textContent = data.source;
        document.getElementById('modalEnqCreated').textContent = data.created_at;

        document.getElementById('modalDetailName').textContent = data.full_name || '—';
        document.getElementById('modalDetailFirm').textContent = data.firm_name || '—';
        document.getElementById('modalDetailCity').textContent = data.city || '—';
        document.getElementById('modalDetailProduct').textContent = data.product_display || '—';
        document.getElementById('modalDetailPhone').textContent = data.phone || '—';
        document.getElementById('modalDetailEmail').textContent = data.email || '—';
        document.getElementById('modalDetailMessage').textContent = data.message || 'No message provided.';

        const cleanDigits = (data.phone || '').replace(/[^0-9]/g, '');
        document.getElementById('modalCallLink').href = 'tel:' + (data.phone || '');
        document.getElementById('modalWhatsappLink').href = cleanDigits ? ('https://wa.me/' + cleanDigits) : '#';

        const emailLink = document.getElementById('modalEmailLink');
        if (data.email) {
            emailLink.href = 'mailto:' + data.email + '?subject=' + encodeURIComponent('Re: Your Enquiry with Jisa Decor');
            emailLink.classList.remove('d-none');
        } else {
            emailLink.classList.add('d-none');
        }

        isReadInput.checked = Boolean(data.is_read);
        isConnectedInput.checked = Boolean(data.is_connected);
        isRepliedInput.checked = Boolean(data.is_replied);

        document.getElementById('modalReadAt').textContent = data.read_at ? ('Read on ' + data.read_at) : 'Not read yet';
        document.getElementById('modalConnectedAt').textContent = data.connected_at ? ('Connected on ' + data.connected_at) : 'Not connected yet';
        document.getElementById('modalRepliedAt').textContent = data.replied_at ? ('Replied on ' + data.replied_at) : 'Not replied yet';

        stepSelect.value = data.status || 'new';
        document.getElementById('modalReminderAt').value = data.reminder_at || '';
        document.getElementById('modalAdminNotes').value = data.admin_notes || '';

        updateModalReminderNotice();
        bsModal.show();
    }

    document.querySelectorAll('.enquiry-row').forEach(function (row) {
        row.addEventListener('click', function () {
            openEnquiryModal(row);
        });
    });

    document.querySelectorAll('.js-open-enquiry').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const row = btn.closest('.enquiry-row');
            if (row) openEnquiryModal(row);
        });
    });

    isReadInput.addEventListener('change', function () {
        if (isReadInput.checked && (stepSelect.value === 'new' || stepSelect.value === 'pending')) {
            stepSelect.value = 'read';
        }
        updateModalReminderNotice();
    });

    isConnectedInput.addEventListener('change', function () {
        if (isConnectedInput.checked) {
            isReadInput.checked = true;
            if (['new', 'pending', 'read'].includes(stepSelect.value)) {
                stepSelect.value = 'contacted';
            }
        }
        updateModalReminderNotice();
    });

    isRepliedInput.addEventListener('change', function () {
        if (isRepliedInput.checked) {
            isReadInput.checked = true;
            if (['new', 'pending', 'read', 'contacted'].includes(stepSelect.value)) {
                stepSelect.value = 'replied';
            }
        }
        updateModalReminderNotice();
    });

    stepSelect.addEventListener('change', updateModalReminderNotice);

    quickMarkReadBtn.addEventListener('click', async function () {
        if (!activeData) return;
        quickMarkReadBtn.disabled = true;
        try {
            const resp = await fetch(activeData.mark_read_url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({}),
            });
            if (resp.ok) {
                const json = await resp.json();
                isReadInput.checked = true;
                activeData.is_read = true;
                activeData.read_at = json.read_at || 'Just now';
                activeData.status = json.status || activeData.status;
                stepSelect.value = activeData.status;
                document.getElementById('modalReadAt').textContent = 'Read on ' + activeData.read_at;
                if (activeRow) {
                    activeRow.classList.remove('is-unread');
                    activeRow.dataset.enquiry = JSON.stringify(activeData);
                    const badge = activeRow.querySelector('.js-unread-badge');
                    if (badge) badge.remove();
                }
                updateModalReminderNotice();
            }
        } finally {
            quickMarkReadBtn.disabled = false;
        }
    });
});
</script>
@endpush
