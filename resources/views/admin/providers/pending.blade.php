@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <div>
            <h1 class="h2">Pending Provider Verifications</h1>
            <p class="text-muted mb-0">{{ $pendingProviders->count() }} application(s) awaiting review</p>
        </div>
        <a href="{{ route('admin.providers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-list me-1"></i>All Providers
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-1"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @if($pendingProviders->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="fas fa-check-double fa-3x text-success mb-3 d-block"></i>
            <h5 class="fw-semibold">All caught up!</h5>
            <p class="text-muted mb-0">There are no pending provider verifications at this time.</p>
        </div>
    </div>
    @else
    <div class="row g-4">
        @foreach($pendingProviders as $provider)
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-warning bg-opacity-10 border-bottom border-warning border-opacity-25 d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span>
                    <span class="text-muted small ms-auto">Applied {{ $provider->created_at->diffForHumans() }}</span>
                </div>
                <div class="card-body">
                    {{-- Identity --}}
                    <div class="d-flex align-items-center mb-3">
                        @if($provider->profile_photo)
                            <img src="{{ asset('storage/'.$provider->profile_photo) }}" class="rounded-circle me-3" width="56" height="56" style="object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-warning bg-opacity-20 d-flex align-items-center justify-content-center me-3" style="width:56px;height:56px;flex-shrink:0;">
                                <span class="fw-bold text-warning fs-4">{{ strtoupper(substr($provider->name,0,1)) }}</span>
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold">{{ $provider->name }}</div>
                            <small class="text-muted">{{ $provider->email }}</small>
                            @if($provider->phone)
                            <div><small class="text-muted"><i class="fas fa-phone me-1"></i>{{ $provider->phone }}</small></div>
                            @endif
                        </div>
                    </div>

                    {{-- Company --}}
                    @if($provider->company_name)
                    <div class="mb-2">
                        <i class="fas fa-building text-muted me-1"></i>
                        <strong>{{ $provider->company_name }}</strong>
                    </div>
                    @endif

                    {{-- Bio --}}
                    @if($provider->bio)
                    <p class="text-muted small mb-3">{{ Str::limit($provider->bio, 100) }}</p>
                    @endif

                    {{-- Details --}}
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @if($provider->experience_years)
                        <span class="badge bg-light text-dark border"><i class="fas fa-clock me-1"></i>{{ $provider->experience_years }} yrs exp.</span>
                        @endif
                        @if($provider->qualification)
                        <span class="badge bg-light text-dark border"><i class="fas fa-graduation-cap me-1"></i>{{ $provider->qualification }}</span>
                        @endif
                        @if($provider->hourly_rate)
                        <span class="badge bg-light text-dark border"><i class="fas fa-indian-rupee-sign me-1"></i>{{ $provider->formatted_hourly_rate }}/hr</span>
                        @endif
                    </div>

                    {{-- Service Areas --}}
                    @if(!empty($provider->service_areas))
                    <div class="mb-3">
                        <p class="small text-muted mb-1 fw-semibold">SERVICE AREAS</p>
                        <div class="d-flex flex-wrap gap-1">
                            @php
                                $s_areas = is_array($provider->service_areas) ? $provider->service_areas : explode(',', $provider->service_areas);
                            @endphp
                            @foreach(array_slice($s_areas, 0, 3) as $area)
                            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">{{ trim($area) }}</span>
                            @endforeach
                            @if(count($s_areas) > 3)
                            <span class="text-muted small">+{{ count($s_areas) - 3 }} more</span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
                <div class="card-footer bg-white border-top d-flex gap-2">
                    <form action="{{ route('admin.providers.approve', $provider->id) }}" method="POST" class="flex-fill">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 btn-sm">
                            <i class="fas fa-check me-1"></i>Approve
                        </button>
                    </form>
                    <button type="button" class="btn btn-danger btn-sm flex-fill"
                        onclick="openRejectModal({{ $provider->id }}, '{{ addslashes($provider->name) }}')">
                        <i class="fas fa-times me-1"></i>Reject
                    </button>
                    <a href="{{ route('admin.providers.show', $provider->id) }}" class="btn btn-outline-secondary btn-sm" title="View Details">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-times-circle me-2"></i>Reject Provider</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>You are about to reject the application for: <strong id="rejectProviderName"></strong></p>
                    <div class="mb-3">
                        <label class="form-label">Reason (optional)</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="Enter rejection reason..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-times me-1"></i>Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openRejectModal(id, name) {
    document.getElementById('rejectForm').action = '/admin/providers/' + id + '/reject';
    document.getElementById('rejectProviderName').textContent = name;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endsection
