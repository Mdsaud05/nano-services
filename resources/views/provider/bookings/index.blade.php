@extends('provider.layouts.provider')

@section('title', 'Manage Bookings')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Filter Bookings</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('provider.bookings.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(\App\Models\Booking::STATUSES as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="search" class="form-label">Search</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="ID, Customer Name" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label">Date From</label>
                <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label">Date To</label>
                <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('provider.bookings.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Bookings List</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Booking ID</th>
                        <th>Service</th>
                        <th>Customer</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="ps-4 text-primary fw-bold">#{{ $booking->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $booking->serviceRequest->title ?? 'General Service' }}</div>
                                <div class="text-muted small">{{ $booking->serviceRequest->category->name ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <div>{{ $booking->customer->name }}</div>
                                <div class="text-muted small">{{ $booking->customer->phone }}</div>
                            </td>
                            <td>
                                <div>{{ $booking->booking_date->format('M d, Y') }}</div>
                                <div class="text-muted small">{{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}</div>
                            </td>
                            <td>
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
                                <span class="badge {{ $badgeClass }}">{{ ucfirst($booking->status) }}</span>
                            </td>
                            <td class="fw-bold">{{ $booking->formatted_total_amount }}</td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('provider.bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-primary shadow-none">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No bookings found matching your criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($bookings->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
