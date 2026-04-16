@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Booking Management</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary active">
                    <i class="fas fa-list me-1"></i> List View
                </a>
                <a href="{{ route('admin.bookings.calendar') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-calendar-alt me-1"></i> Calendar View
                </a>
            </div>
            <span class="badge bg-secondary fs-6 align-self-center">{{ $bookings->total() }} total</span>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Search</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="ID, customer, service..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Provider</label>
                    <select name="provider_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Providers</option>
                        @foreach($providers as $provider)
                        <option value="{{ $provider->id }}" @selected(request('provider_id') == $provider->id)>{{ $provider->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">From</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">To</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" onchange="this.form.submit()">
                </div>
                @if(request()->hasAny(['search','status','provider_id','date_from','date_to']))
                <div class="col-12 mt-2">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-light">
                        <i class="fas fa-times me-1"></i>Reset Filters
                    </a>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4">ID</th>
                            <th>Service</th>
                            <th>Customer</th>
                            <th>Provider</th>
                            <th>Date & Time</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="px-4 text-muted">#{{ $booking->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ str($booking->serviceRequest->title)->limit(30) }}</div>
                                <small class="text-muted">{{ $booking->serviceRequest->category->name }}</small>
                            </td>
                            <td>
                                <div>{{ $booking->customer->name }}</div>
                                <small class="text-muted">{{ $booking->customer->email }}</small>
                            </td>
                            <td>
                                @if($booking->provider)
                                    <div>{{ $booking->provider->name }}</div>
                                    <small class="text-muted">{{ $booking->provider->company_name ?? 'Individual' }}</small>
                                @else
                                    <span class="text-muted">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $booking->booking_date->format('M d, Y') }}</div>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }}</small>
                            </td>
                            <td class="fw-bold">{{ $booking->formatted_total_amount }}</td>
                            <td>
                                @php
                                    $pBadge = match($booking->payment_status) {
                                        'pending'  => 'warning',
                                        'paid'     => 'success',
                                        'refunded' => 'danger',
                                        default    => 'secondary',
                                    };
                                @endphp
                                <span class="badge bg-{{ $pBadge }} {{ $pBadge === 'warning' ? 'text-dark' : '' }}">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $badge = match($booking->status) {
                                        'pending'     => ['warning', 'fa-hourglass-half', 'Pending'],
                                        'confirmed'   => ['info',    'fa-check-circle',   'Confirmed'],
                                        'in_progress' => ['primary', 'fa-spinner',        'In Progress'],
                                        'completed'   => ['success', 'fa-check-double',   'Completed'],
                                        'cancelled'   => ['danger',  'fa-times-circle',   'Cancelled'],
                                        'no_show'     => ['secondary','fa-user-slash',    'No Show'],
                                        default       => ['secondary','fa-question',      ucfirst($booking->status)],
                                    };
                                @endphp
                                <span class="badge bg-{{ $badge[0] }} {{ $badge[0] === 'warning' || $badge[0] === 'info' ? 'text-dark' : '' }}">
                                    <i class="fas {{ $badge[1] }} me-1"></i>{{ $badge[2] }}
                                </span>
                            </td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                                    <button type="button" class="btn btn-sm btn-outline-warning" 
                                        onclick="openRescheduleModal({{ $booking->id }}, '{{ $booking->booking_date->format('Y-m-d') }}', '{{ $booking->start_time }}')" title="Reschedule">
                                        <i class="fas fa-calendar-day"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                        onclick="openCancelModal({{ $booking->id }})" title="Cancel">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-minus fa-2x mb-2 d-block"></i>
                                No bookings found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($bookings->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Cancel Modal --}}
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-times-circle me-2"></i>Cancel Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="cancelForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to cancel this booking? This action cannot be undone.</p>
                    <div class="mb-3">
                        <label class="form-label">Reason for Cancellation</label>
                        <textarea name="reason" class="form-control" rows="3" required placeholder="Enter reason..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Booking</button>
                    <button type="submit" class="btn btn-danger">Cancel Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reschedule Modal --}}
<div class="modal fade" id="rescheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-calendar-alt me-2"></i>Reschedule Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rescheduleForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">New Date</label>
                        <input type="date" name="booking_date" id="rescheduleDate" class="form-control" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Start Time</label>
                        <input type="time" name="start_time" id="rescheduleTime" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openCancelModal(id) {
    const form = document.getElementById('cancelForm');
    form.action = `/admin/bookings/${id}/cancel`;
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}

function openRescheduleModal(id, date, time) {
    const form = document.getElementById('rescheduleForm');
    form.action = `/admin/bookings/${id}/reschedule`;
    document.getElementById('rescheduleDate').value = date;
    document.getElementById('rescheduleTime').value = time;
    new bootstrap.Modal(document.getElementById('rescheduleModal')).show();
}
</script>
@endsection
