@extends('provider.layouts.provider')

@section('title', 'Booking #' . $booking->id)

@section('content')
<div class="mb-3">
    <a href="{{ route('provider.bookings.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Bookings
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Booking Info -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Booking Details</h5>
                @php
                    $badgeClass = match($booking->status) {
                        'pending' => 'bg-warning text-dark',
                        'confirmed' => 'bg-info',
                        'in_progress' => 'bg-primary',
                        'completed' => 'bg-success',
                        'cancelled' => 'bg-danger',
                        default => 'bg-secondary'
                    };
                @endphp
                <span class="badge {{ $badgeClass }} fs-6">{{ ucfirst($booking->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Booking ID</label>
                        <p class="fw-bold text-primary">#{{ $booking->id }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Service</label>
                        <p>{{ $booking->serviceRequest->title ?? 'General Service' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Booking Date</label>
                        <p>{{ $booking->booking_date->format('l, F j, Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Time</label>
                        <p>{{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }} ({{ $booking->duration }})</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Total Amount</label>
                        <p class="fw-bold text-success fs-5">{{ $booking->formatted_total_amount }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Payment Status</label>
                        <p>
                            @if($booking->payment_status === 'paid')
                                <span class="badge bg-success">Paid</span>
                            @elseif($booking->payment_status === 'refunded')
                                <span class="badge bg-warning text-dark">Refunded</span>
                            @else
                                <span class="badge bg-secondary">Pending</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($booking->customer_notes)
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold">Customer Notes</label>
                        <div class="bg-light rounded p-3">{{ $booking->customer_notes }}</div>
                    </div>
                @endif

                @if($booking->provider_notes)
                    <div class="mb-0">
                        <label class="text-muted small text-uppercase fw-bold">Your Notes</label>
                        <div class="bg-light rounded p-3">{{ $booking->provider_notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Customer Info -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Name</label>
                        <p>{{ $booking->customer->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Email</label>
                        <p>{{ $booking->customer->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Phone</label>
                        <p>{{ $booking->customer->phone ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Address</label>
                        <p class="mb-0">{{ $booking->customer->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Update Status Card -->
        @if(!in_array($booking->status, ['completed', 'cancelled']))
            <div class="card shadow-sm mb-4 border-primary">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('provider.bookings.update-status', $booking->id) }}" method="POST">
                        @csrf
                        @php
                            $allowedTransitions = match($booking->status) {
                                'pending' => ['confirmed', 'cancelled'],
                                'confirmed' => ['in_progress', 'cancelled'],
                                'in_progress' => ['completed', 'cancelled'],
                                default => [],
                            };
                        @endphp
                        <div class="mb-3">
                            <label for="status" class="form-label">New Status</label>
                            <select name="status" id="status" class="form-select" required>
                                @foreach($allowedTransitions as $s)
                                    <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (optional)</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Add any relevant notes..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Are you sure you want to update the status?')">Update Status</button>
                    </form>
                </div>
            </div>
        @else
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center text-muted py-4">
                    <i class="fas fa-check-circle fa-3x mb-2 {{ $booking->status === 'completed' ? 'text-success' : 'text-danger' }}"></i>
                    <p class="mb-0">Booking is <strong>{{ ucfirst($booking->status) }}</strong>. No further status changes possible.</p>
                </div>
            </div>
        @endif

        <!-- Booking Timeline -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Booking Timeline</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    @php $statusOrder = ['pending', 'confirmed', 'in_progress', 'completed']; @endphp
                    @foreach($statusOrder as $step)
                        @php
                            $isDone = in_array($booking->status, array_slice($statusOrder, array_search($step, $statusOrder)));
                            if($booking->status === 'cancelled') $isDone = false;
                        @endphp
                        <li class="d-flex align-items-center mb-3">
                            <div class="rounded-circle me-3 d-flex align-items-center justify-content-center {{ $isDone ? 'bg-success' : 'bg-secondary' }} text-white" style="width: 28px; height: 28px; flex-shrink: 0;">
                                @if($isDone) <i class="fas fa-check fa-xs"></i>
                                @else <span class="small">•</span>
                                @endif
                            </div>
                            <span class="{{ $isDone ? 'text-dark fw-bold' : 'text-muted' }}">{{ ucfirst(str_replace('_', ' ', $step)) }}</span>
                        </li>
                    @endforeach
                    @if($booking->status === 'cancelled')
                        <li class="d-flex align-items-center mb-0">
                            <div class="rounded-circle me-3 d-flex align-items-center justify-content-center bg-danger text-white" style="width: 28px; height: 28px; flex-shrink: 0;">
                                <i class="fas fa-times fa-xs"></i>
                            </div>
                            <span class="text-danger fw-bold">Cancelled</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
