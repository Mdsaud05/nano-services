@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Service Providers</h1>
        <div class="btn-toolbar gap-2">
            <a href="{{ route('admin.providers.pending') }}" class="btn btn-sm btn-warning">
                <i class="fas fa-clock me-1"></i>Pending Verifications
                @php $pCount = \App\Models\User::where('role','provider')->where('is_verified',false)->count(); @endphp
                @if($pCount > 0) <span class="badge bg-dark ms-1">{{ $pCount }}</span> @endif
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-1"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.providers.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small text-muted">Search</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Name, email, company..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Verification Status</label>
                    <select name="verified" class="form-select" onchange="this.form.submit()">
                        <option value="">All Providers</option>
                        <option value="verified" @selected(request('verified') === 'verified')>Verified</option>
                        <option value="pending"  @selected(request('verified') === 'pending')>Pending</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Availability</label>
                    <select name="availability" class="form-select" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="available"   @selected(request('availability') === 'available')>Available</option>
                        <option value="unavailable" @selected(request('availability') === 'unavailable')>Unavailable</option>
                    </select>
                </div>
                @if(request()->hasAny(['search','verified','availability']))
                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('admin.providers.index') }}" class="btn btn-light w-100"><i class="fas fa-times me-1"></i>Reset</a>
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
                            <th>Provider</th>
                            <th>Company</th>
                            <th>Verified</th>
                            <th>Available</th>
                            <th>Exp.</th>
                            <th>Rating</th>
                            <th>Jobs</th>
                            <th>Joined</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($providers as $provider)
                        <tr>
                            <td class="px-4 text-muted">#{{ $provider->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($provider->profile_photo)
                                        <img src="{{ asset('storage/'.$provider->profile_photo) }}" class="rounded-circle" width="38" height="38" style="object-fit:cover;" alt="">
                                    @else
                                        <div class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center" style="width:38px;height:38px;flex-shrink:0;">
                                            <span class="fw-bold text-secondary">{{ strtoupper(substr($provider->name,0,1)) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $provider->name }}</div>
                                        <small class="text-muted">{{ $provider->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $provider->company_name ?? '—' }}</td>
                            <td>
                                @if($provider->is_verified)
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Verified</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span>
                                @endif
                            </td>
                            <td>
                                @if($provider->is_available)
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Available</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-ban me-1"></i>Busy</span>
                                @endif
                            </td>
                            <td>{{ $provider->experience_years ? $provider->experience_years.' yrs' : '—' }}</td>
                            <td>
                                @if($provider->rating)
                                    <span class="text-warning"><i class="fas fa-star"></i></span>
                                    {{ number_format($provider->rating, 1) }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $provider->completed_jobs }}</td>
                            <td class="text-muted text-nowrap">{{ $provider->created_at->format('M d, Y') }}</td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.providers.show', $provider->id) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(!$provider->is_verified)
                                    <form action="{{ route('admin.providers.approve', $provider->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Reject"
                                        onclick="openRejectModal({{ $provider->id }}, '{{ addslashes($provider->name) }}')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    @endif
                                    <form action="{{ route('admin.providers.toggle-availability', $provider->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Toggle Availability">
                                            <i class="fas fa-toggle-{{ $provider->is_available ? 'on' : 'off' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fas fa-user-tie fa-2x mb-2 d-block"></i>No providers found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($providers->hasPages())
        <div class="card-footer bg-white border-0 py-3">{{ $providers->links() }}</div>
        @endif
    </div>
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
                    <p>Rejecting application for: <strong id="rejectProviderName"></strong></p>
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
