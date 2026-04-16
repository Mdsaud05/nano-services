@extends('provider.layouts.provider')

@section('title', 'Earnings History')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Earnings History</h5>
        <a href="{{ route('provider.earnings.index') }}" class="btn btn-sm btn-outline-secondary">← Back to Earnings</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Booking ID</th>
                    <th>Service</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Payment</th>
                    <th class="text-end pe-3">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($earnings as $earning)
                    <tr>
                        <td class="ps-3 text-primary fw-bold">#{{ $earning->id }}</td>
                        <td>{{ $earning->serviceRequest->title ?? 'Service' }}</td>
                        <td>{{ $earning->customer->name }}</td>
                        <td>{{ $earning->booking_date->format('M d, Y') }}</td>
                        <td>
                            <span class="badge {{ $earning->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($earning->payment_status) }}
                            </span>
                        </td>
                        <td class="text-end pe-3 fw-bold text-success">{{ $earning->formatted_total_amount }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">No earnings history found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($earnings->hasPages())
        <div class="card-footer bg-white py-3">{{ $earnings->links() }}</div>
    @endif
</div>
@endsection
