@extends('provider.layouts.provider')

@section('title', 'Browse Service Requests')

@section('content')
<!-- Filters -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('provider.services.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <input type="text" name="location" class="form-control" placeholder="Filter by location..." value="{{ request('location') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('provider.services.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Requests List -->
<div class="row">
    @forelse($requests as $req)
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-light text-dark border">{{ $req->category->name ?? 'General' }}</span>
                        <small class="text-muted">{{ $req->created_at->diffForHumans() }}</small>
                    </div>
                    <h5 class="card-title">{{ $req->title }}</h5>
                    <p class="text-muted small">{{ Str::limit($req->description, 100) }}</p>
                    <div class="d-flex gap-3 text-muted small mb-3">
                        <span><i class="fas fa-map-marker-alt me-1"></i>{{ $req->location }}</span>
                        @if($req->preferred_date)
                            <span><i class="fas fa-calendar me-1"></i>{{ $req->preferred_date->format('M d') }}</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-success">
                            ₹{{ number_format($req->budget_min, 0) }} – ₹{{ number_format($req->budget_max, 0) }}
                        </span>
                        @if(in_array($req->id, $proposedIds))
                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Proposed</span>
                        @else
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#proposalModal{{ $req->id }}">
                                Submit Proposal
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Proposal Modal -->
        @if(!in_array($req->id, $proposedIds))
            <div class="modal fade" id="proposalModal{{ $req->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Submit Proposal – {{ Str::limit($req->title, 40) }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('provider.services.proposal', $req->id) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Proposed Price (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="proposed_price" class="form-control" step="0.01" min="0" required placeholder="Budget: ₹{{ number_format($req->budget_min,0) }} – ₹{{ number_format($req->budget_max,0) }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Estimated Days <span class="text-danger">*</span></label>
                                    <input type="number" name="estimated_days" class="form-control" min="1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control" rows="4" required placeholder="Describe your approach, experience, etc."></textarea>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Additional Notes</label>
                                    <textarea name="notes" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Submit Proposal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @empty
        <div class="col-12">
            <div class="card shadow-sm text-center py-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3 text-light d-block"></i>
                <p>No open service requests found.</p>
            </div>
        </div>
    @endforelse
</div>

@if($requests->hasPages())
    <div class="mt-2">{{ $requests->links() }}</div>
@endif
@endsection
