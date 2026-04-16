@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <div>
            <h1 class="h2">Provider Details</h1>
            <p class="text-muted mb-0">{{ $provider->name }}</p>
        </div>
        <div class="btn-toolbar gap-2">
            <a href="{{ route('admin.providers.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Providers
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-1"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row g-4">
        {{-- LEFT COLUMN --}}
        <div class="col-lg-8">

            {{-- 1. Profile Information --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-user me-2 text-primary"></i>Profile Information
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        @if($provider->profile_photo)
                            <img src="{{ asset('storage/'.$provider->profile_photo) }}" class="rounded-circle me-4" width="80" height="80" style="object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-4" style="width:80px;height:80px;flex-shrink:0;">
                                <span class="fw-bold text-primary" style="font-size:2rem;">{{ strtoupper(substr($provider->name,0,1)) }}</span>
                            </div>
                        @endif
                        <div>
                            <h4 class="mb-1">{{ $provider->name }}</h4>
                            <p class="text-muted mb-1">{{ $provider->professional_title ?? 'Service Provider' }}</p>
                            <div class="d-flex gap-2">
                                @if($provider->is_verified)
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Verified</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending Verification</span>
                                @endif
                                @if($provider->is_available)
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Available</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-ban me-1"></i>Unavailable</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="160" class="text-muted fw-normal">Email</th>
                            <td>{{ $provider->email }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Phone</th>
                            <td>{{ $provider->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Address</th>
                            <td>{{ $provider->address ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">City / State</th>
                            <td>{{ implode(', ', array_filter([$provider->city, $provider->state])) ?: '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Joined</th>
                            <td>{{ $provider->created_at->format('M d, Y') }} <span class="text-muted">({{ $provider->created_at->diffForHumans() }})</span></td>
                        </tr>
                        @if($provider->admin_notes)
                        <tr>
                            <th class="text-muted fw-normal">Admin Notes</th>
                            <td class="text-danger fw-semibold">{{ $provider->admin_notes }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            {{-- 2. Professional Details --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-briefcase me-2 text-info"></i>Professional Details
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="160" class="text-muted fw-normal">Company</th>
                            <td>{{ $provider->company_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Bio</th>
                            <td>{{ $provider->bio ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Experience</th>
                            <td>{{ $provider->experience_years ? $provider->experience_years.' years' : '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Qualification</th>
                            <td>{{ $provider->qualification ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Hourly Rate</th>
                            <td>{{ $provider->formatted_hourly_rate ? $provider->formatted_hourly_rate.'/hr' : '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Working Hours</th>
                            <td>
                                @if($provider->working_hours_start && $provider->working_hours_end)
                                    {{ $provider->working_hours_start }} – {{ $provider->working_hours_end }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    </table>
                    @if(!empty($provider->service_areas))
                    <hr>
                    <p class="fw-semibold mb-2 small text-muted">SERVICE AREAS</p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(is_array($provider->service_areas) ? $provider->service_areas : explode(',', $provider->service_areas) as $area)
                            <span class="badge bg-light text-dark border">{{ trim($area) }}</span>
                        @endforeach
                    </div>
                    @endif
                    @if(!empty($provider->certifications))
                    <hr>
                    <p class="fw-semibold mb-2 small text-muted">CERTIFICATIONS</p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(is_array($provider->certifications) ? $provider->certifications : explode(',', $provider->certifications) as $cert)
                            <span class="badge bg-info text-dark"><i class="fas fa-certificate me-1"></i>{{ trim($cert) }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            {{-- 4. Recent Jobs --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-history me-2 text-secondary"></i>Recent Assigned Jobs
                </div>
                <div class="card-body p-0">
                    @if($recentJobs->isEmpty())
                        <p class="text-muted text-center py-4 mb-0">No jobs assigned yet.</p>
                    @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-3">Title</th>
                                    <th>Customer</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($recentJobs as $job)
                            <tr>
                                <td class="px-3">
                                    <a href="{{ route('admin.services.show', $job->id) }}" class="text-decoration-none">
                                        {{ Str::limit($job->title, 30) }}
                                    </a>
                                </td>
                                <td>{{ $job->customer->name ?? '—' }}</td>
                                <td>{{ $job->category->name ?? '—' }}</td>
                                <td>
                                    @php
                                        $b = match($job->status) {
                                            'open'        => ['warning','Open'],
                                            'assigned'    => ['info','Assigned'],
                                            'in_progress' => ['primary','In Progress'],
                                            'completed'   => ['success','Completed'],
                                            'cancelled'   => ['danger','Cancelled'],
                                            default       => ['secondary', ucfirst($job->status)],
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $b[0] }} {{ in_array($b[0],['warning','info']) ? 'text-dark' : '' }}">{{ $b[1] }}</span>
                                </td>
                                <td class="text-muted text-nowrap">{{ $job->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-4">

            {{-- 3. Statistics --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-chart-bar me-2 text-success"></i>Statistics
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <div class="fs-3 fw-bold text-primary">{{ $provider->completed_jobs }}</div>
                                <small class="text-muted">Completed Jobs</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3">
                                @if($provider->rating)
                                    <div class="fs-3 fw-bold text-warning">{{ number_format($provider->rating,1) }}</div>
                                    <small class="text-muted"><i class="fas fa-star text-warning"></i> / 5.0</small>
                                @else
                                    <div class="fs-3 fw-bold text-muted">—</div>
                                    <small class="text-muted">No rating yet</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 text-center">
                        <small class="text-muted">Member since {{ $provider->created_at->format('F Y') }}</small>
                    </div>
                </div>
            </div>

            {{-- 6. Verification Actions --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-shield-alt me-2 text-warning"></i>Verification Actions
                </div>
                <div class="card-body d-grid gap-2">
                    @if(!$provider->is_verified)
                    <form action="{{ route('admin.providers.approve', $provider->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check-circle me-1"></i>Approve Provider
                        </button>
                    </form>
                    <button type="button" class="btn btn-danger w-100"
                        onclick="openRejectModal({{ $provider->id }}, '{{ addslashes($provider->name) }}')">
                        <i class="fas fa-times-circle me-1"></i>Reject Provider
                    </button>
                    @else
                    <div class="alert alert-success mb-0 py-2 text-center small">
                        <i class="fas fa-check-circle me-1"></i>This provider is verified.
                    </div>
                    @endif
                    <hr class="my-1">
                    <form action="{{ route('admin.providers.toggle-availability', $provider->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-toggle-{{ $provider->is_available ? 'on' : 'off' }} me-1"></i>
                            Mark as {{ $provider->is_available ? 'Unavailable' : 'Available' }}
                        </button>
                    </form>
                </div>
            </div>

            {{-- Social Links --}}
            @if($provider->fb_link || $provider->ig_link || $provider->li_link || $provider->tw_link)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-share-alt me-2 text-info"></i>Social Links
                </div>
                <div class="card-body d-flex gap-3">
                    @if($provider->fb_link) <a href="{{ $provider->fb_link }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fab fa-facebook"></i></a> @endif
                    @if($provider->ig_link) <a href="{{ $provider->ig_link }}" target="_blank" class="btn btn-sm btn-outline-danger"><i class="fab fa-instagram"></i></a> @endif
                    @if($provider->li_link) <a href="{{ $provider->li_link }}" target="_blank" class="btn btn-sm btn-outline-info"><i class="fab fa-linkedin"></i></a> @endif
                    @if($provider->tw_link) <a href="{{ $provider->tw_link }}" target="_blank" class="btn btn-sm btn-outline-info"><i class="fab fa-twitter"></i></a> @endif
                </div>
            </div>
            @endif

        </div>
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
