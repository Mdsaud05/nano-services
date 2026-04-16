@extends('provider.layouts.provider')

@section('title', 'My Proposals')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">My Submitted Proposals</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Service Request</th>
                    <th>Category</th>
                    <th>Proposed Price</th>
                    <th>Est. Days</th>
                    <th>Submitted</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proposals as $proposal)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold">{{ $proposal->serviceRequest->title }}</div>
                            <div class="text-muted small">Customer: {{ $proposal->serviceRequest->customer->name }}</div>
                        </td>
                        <td>{{ $proposal->serviceRequest->category->name ?? 'General' }}</td>
                        <td class="fw-bold text-success">{{ \App\Helpers\CurrencyHelper::formatINR($proposal->proposed_price) }}</td>
                        <td>{{ $proposal->estimated_days }} day(s)</td>
                        <td class="text-muted small">{{ $proposal->created_at->format('M d, Y') }}</td>
                        <td>
                            @php
                                $badgeClass = match($proposal->status) {
                                    'accepted' => 'bg-success',
                                    'rejected' => 'bg-danger',
                                    default => 'bg-warning text-dark'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($proposal->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            You haven't submitted any proposals yet.
                            <a href="{{ route('provider.services.index') }}" class="d-block mt-2">Browse Service Requests</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($proposals->hasPages())
        <div class="card-footer bg-white py-3">{{ $proposals->links() }}</div>
    @endif
</div>
@endsection
