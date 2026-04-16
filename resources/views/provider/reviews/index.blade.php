@extends('provider.layouts.provider')

@section('title', 'My Reviews')

@section('content')
<div class="row">
    <!-- Rating Summary -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body py-4">
                <h2 class="display-3 fw-bold text-warning">{{ number_format($avgRating, 1) }}</h2>
                <div class="mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= round($avgRating) ? 'text-warning' : 'text-muted' }}"></i>
                    @endfor
                </div>
                <p class="text-muted">Based on {{ $reviews->total() }} review(s)</p>
                <hr>
                @for($star = 5; $star >= 1; $star--)
                    @php $count = $ratingCounts[$star]->count ?? 0; $pct = $reviews->total() > 0 ? ($count / $reviews->total() * 100) : 0; @endphp
                    <div class="d-flex align-items-center mb-2">
                        <span class="small me-1">{{ $star }}<i class="fas fa-star text-warning ms-1"></i></span>
                        <div class="progress flex-grow-1 mx-2" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="small text-muted">{{ $count }}</span>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="col-lg-8">
        @forelse($reviews as $review)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $review->customer->name }}</h6>
                            <small class="text-muted">{{ $review->created_at->format('M d, Y') }} · Booking #{{ $review->booking_id }}</small>
                        </div>
                        <div>
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }} fa-sm"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="mb-2">{{ $review->comment }}</p>

                    @if($review->provider_response)
                        <div class="bg-light rounded p-3 border-start border-success border-3 mt-2">
                            <small class="text-muted fw-bold d-block mb-1">Your Response:</small>
                            <p class="mb-0 small">{{ $review->provider_response }}</p>
                        </div>
                    @else
                        <!-- Response Form -->
                        <form action="{{ route('provider.reviews.respond', $review->id) }}" method="POST" class="mt-2">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="provider_response" class="form-control form-control-sm" placeholder="Write a public response..." required>
                                <button type="submit" class="btn btn-sm btn-outline-primary">Reply</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="card shadow-sm text-center py-5">
                <p class="text-muted mb-0">No reviews yet. Completed bookings will appear here after customers leave reviews.</p>
            </div>
        @endforelse

        @if($reviews->hasPages())
            <div class="mt-2">{{ $reviews->links() }}</div>
        @endif
    </div>
</div>
@endsection
