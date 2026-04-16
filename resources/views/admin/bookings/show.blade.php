@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Booking Details #{{ $booking->id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        {{-- Left Column: Booking & Service Info --}}
        <div class="col-lg-8">
            {{-- Booking Information --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2 text-primary"></i>Booking Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th class="text-muted fw-normal w-50">Booking ID</th>
                                    <td class="fw-bold">#{{ $booking->id }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Booking Date</th>
                                    <td>{{ $booking->booking_date->format('F d, Y') }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Start Time</th>
                                    <td>{{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">End Time</th>
                                    <td>{{ $booking->end_time ? \Carbon\Carbon::parse($booking->end_time)->format('h:i A') : '—' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Duration</th>
                                    <td class="text-primary fw-semibold">{{ $booking->duration ?? 'Not specified' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 border-start ps-md-4">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th class="text-muted fw-normal w-50">Total Amount</th>
                                    <td class="fs-5 fw-bold text-success">{{ $booking->formatted_total_amount }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal text-nowrap">Payment Status</th>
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
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Booking Status</th>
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
                                        <span class="badge bg-{{ $badge[0] }} {{ $badge[0] === 'warning' || $badge[0] === 'info' ? 'text-dark' : '' }} fs-6">
                                            <i class="fas {{ $badge[1] }} me-1"></i>{{ $badge[2] }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Service Details --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-tools me-2 text-primary"></i>Service Details</h5>
                </div>
                <div class="card-body">
                    <h5 class="mb-2 text-dark">{{ $booking->serviceRequest->title }}</h5>
                    <div class="mb-3">
                        <span class="badge bg-light text-dark border">{{ $booking->serviceRequest->category->name }}</span>
                        <span class="text-muted ms-2 ps-2 border-start"><i class="fas fa-map-marker-alt me-1"></i>{{ $booking->serviceRequest->location }}</span>
                    </div>
                    <p class="text-muted mb-0 small lh-base">{{ $booking->serviceRequest->description }}</p>
                </div>
            </div>

            {{-- Payment Details --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-credit-card me-2 text-primary"></i>Payment Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th class="text-muted fw-normal w-50">Transaction ID</th>
                                    <td>{{ $booking->transaction_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Payment Method</th>
                                    <td>{{ ucfirst($booking->payment_method ?? 'Unknown') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th class="text-muted fw-normal w-50">Update Status At</th>
                                    <td>{{ $booking->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-sticky-note me-2 text-primary"></i>Notes</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label small text-muted text-uppercase fw-bold">Customer Notes</label>
                            <div class="p-3 bg-light rounded small h-100">
                                {{ $booking->customer_notes ?? 'No notes provided by customer.' }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted text-uppercase fw-bold">Provider Notes</label>
                            <div class="p-3 bg-light rounded small h-100">
                                {{ $booking->provider_notes ?? 'No notes provided by provider.' }}
                            </div>
                        </div>
                        @if($booking->status === 'cancelled')
                        <div class="col-12">
                            <div class="alert alert-danger mb-0">
                                <h6 class="alert-heading small fw-bold mb-1 uppercase">Cancellation Reason</h6>
                                <p class="mb-0 small">"{{ $booking->cancellation_reason }}" — <span class="fw-bold">By {{ ucfirst($booking->cancelled_by) }}</span> at {{ $booking->cancelled_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                        <div class="col-12">
                            <label class="form-label small text-muted text-uppercase fw-bold">Admin Remarks</label>
                            <form action="#" method="POST">
                                <textarea name="admin_notes" class="form-control" rows="2" placeholder="Add private admin notes..."></textarea>
                                <button type="button" class="btn btn-sm btn-outline-secondary mt-2">Save Remarks</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Parties & Actions --}}
        <div class="col-lg-4">
            {{-- Customer Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-user text-primary me-2"></i>Customer Information</h5>
                </div>
                <div class="card-body text-center py-4">
                    <div class="mb-3">
                        <div class="avatar-circle mx-auto bg-primary text-white d-flex align-items-center justify-content-center fs-3 fw-bold" style="width: 64px; height: 64px; border-radius: 50%;">
                            {{ substr($booking->customer->name, 0, 1) }}
                        </div>
                    </div>
                    <h5 class="mb-1">{{ $booking->customer->name }}</h5>
                    <p class="text-muted small mb-3">{{ $booking->customer->email }}</p>
                    <div class="text-start border-top pt-3">
                        <div class="mb-2 small">
                            <i class="fas fa-phone me-2 text-muted"></i>{{ $booking->customer->phone ?? 'No phone' }}
                        </div>
                        <div class="mb-0 small">
                            <i class="fas fa-map-marker-alt me-2 text-muted"></i>{{ $booking->customer->address ?? 'No address' }}
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="{{ route('admin.users.edit', $booking->customer->id) }}" class="btn btn-sm btn-link text-decoration-none">
                        View Customer Profile <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </div>
            </div>

            {{-- Provider Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-user-tie text-primary me-2"></i>Provider Information</h5>
                </div>
                <div class="card-body text-center py-4">
                    <div class="mb-3">
                        <div class="avatar-circle mx-auto bg-dark text-white d-flex align-items-center justify-content-center fs-3 fw-bold" style="width: 64px; height: 64px; border-radius: 50%;">
                            {{ substr($booking->provider->name, 0, 1) }}
                        </div>
                    </div>
                    <h5 class="mb-1">{{ $booking->provider->name }}</h5>
                    <p class="text-muted small mb-1">{{ $booking->provider->company_name ?? 'Individual Provider' }}</p>
                    <div class="text-warning mb-3">
                        @for($i=1; $i<=5; $i++)
                            <i class="fas fa-star {{ $i <= $booking->provider->rating ? 'text-warning' : 'text-muted opacity-25' }}"></i>
                        @endfor
                        <span class="text-muted small ms-1">{{ number_format($booking->provider->rating, 1) }}</span>
                    </div>
                    <div class="text-start border-top pt-3">
                        <div class="mb-2 small">
                            <i class="fas fa-envelope me-2 text-muted"></i>{{ $booking->provider->email }}
                        </div>
                        <div class="mb-0 small">
                            <i class="fas fa-phone me-2 text-muted"></i>{{ $booking->provider->phone ?? 'No phone' }}
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="{{ route('admin.providers.show', $booking->provider->id) }}" class="btn btn-sm btn-link text-decoration-none">
                        View Provider Profile <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </div>
            </div>

            {{-- Actions Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-bolt text-danger me-2"></i>Actions</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label small text-muted text-uppercase fw-bold">Update Status</label>
                        <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST">
                            @csrf
                            <div class="input-group">
                                <select name="status" class="form-select">
                                    @foreach(\App\Models\Booking::STATUSES as $status)
                                    <option value="{{ $status }}" @selected($booking->status === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-dark">Update</button>
                            </div>
                        </form>
                    </div>

                    <div class="d-grid gap-2">
                        @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                        <button type="button" class="btn btn-outline-warning" 
                            onclick="openRescheduleModal({{ $booking->id }}, '{{ $booking->booking_date->format('Y-m-d') }}', '{{ $booking->start_time }}')">
                            <i class="fas fa-calendar-alt me-2"></i>Reschedule Booking
                        </button>
                        <button type="button" class="btn btn-outline-danger" onclick="openCancelModal({{ $booking->id }})">
                            <i class="fas fa-times me-2"></i>Cancel Booking
                        </button>
                        @endif
                        <hr class="my-2">
                        <button type="button" class="btn btn-light btn-sm text-start"><i class="fas fa-bell me-2"></i>Send Email Notification</button>
                        <button type="button" class="btn btn-light btn-sm text-start"><i class="fas fa-print me-2"></i>Print Booking Invoice</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modals --}}
{{-- Actually I'll just keep them here to be clean --}}

{{-- Cancel Modal --}}
<div class="modal fade" id="cancelModalDetails" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-times-circle me-2"></i>Cancel Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST">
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
<div class="modal fade" id="rescheduleModalDetails" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-calendar-alt me-2"></i>Reschedule Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.bookings.reschedule', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">New Date</label>
                        <input type="date" name="booking_date" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ $booking->booking_date->format('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Start Time</label>
                        <input type="time" name="start_time" class="form-control" required value="{{ $booking->start_time }}">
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
function openCancelModal() {
    new bootstrap.Modal(document.getElementById('cancelModalDetails')).show();
}

function openRescheduleModal() {
    new bootstrap.Modal(document.getElementById('rescheduleModalDetails')).show();
}
</script>
@endsection
