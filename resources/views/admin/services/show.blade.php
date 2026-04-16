@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Service Request <span class="text-muted">#{{ $serviceRequest->id }}</span></h1>
        <div class="btn-toolbar gap-2">
            <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-4">
        {{-- LEFT COLUMN --}}
        <div class="col-lg-8">

            {{-- 1. Request Information --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-file-alt me-2 text-primary"></i>Request Information
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th width="160" class="text-muted fw-normal">Title</th>
                                <td class="fw-semibold">{{ $serviceRequest->title }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Description</th>
                                <td>{{ $serviceRequest->description }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Category</th>
                                <td>
                                    @if($serviceRequest->category)
                                        <span class="badge bg-light text-dark border">{{ $serviceRequest->category->name }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Budget Range</th>
                                <td>
                                    @if($serviceRequest->budget_min || $serviceRequest->budget_max)
                                        <span class="fw-semibold text-success">
                                            {{ $serviceRequest->formatted_budget_min }} – {{ $serviceRequest->formatted_budget_max }}
                                        </span>
                                    @else
                                        <span class="text-muted">Not specified</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Location</th>
                                <td>{{ $serviceRequest->location ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Status</th>
                                <td>
                                    @php
                                        $badge = match($serviceRequest->status) {
                                            'open'        => ['warning', 'fa-clock',        'Open'],
                                            'assigned'    => ['info',    'fa-user-check',   'Assigned'],
                                            'in_progress' => ['primary', 'fa-spinner',      'In Progress'],
                                            'completed'   => ['success', 'fa-check-circle', 'Completed'],
                                            'cancelled'   => ['danger',  'fa-times-circle', 'Cancelled'],
                                            default       => ['secondary','fa-question',     ucfirst($serviceRequest->status)],
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge[0] }} {{ in_array($badge[0], ['warning','info']) ? 'text-dark' : '' }} fs-6">
                                        <i class="fas {{ $badge[1] }} me-1"></i>{{ $badge[2] }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Preferred Date</th>
                                <td>{{ $serviceRequest->preferred_date ? $serviceRequest->preferred_date->format('D, M d Y \a\t H:i') : '—' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Created</th>
                                <td>{{ $serviceRequest->created_at->format('M d, Y H:i') }} <span class="text-muted">({{ $serviceRequest->created_at->diffForHumans() }})</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 4. Status Update --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-exchange-alt me-2 text-warning"></i>Update Status
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.services.update-status', $serviceRequest->id) }}" method="POST" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label small text-muted">New Status</label>
                            <select name="status" class="form-select">
                                <option value="open"        @selected($serviceRequest->status === 'open')>Open</option>
                                <option value="assigned"    @selected($serviceRequest->status === 'assigned')>Assigned</option>
                                <option value="in_progress" @selected($serviceRequest->status === 'in_progress')>In Progress</option>
                                <option value="completed"   @selected($serviceRequest->status === 'completed')>Completed</option>
                                <option value="cancelled"   @selected($serviceRequest->status === 'cancelled')>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-save me-1"></i>Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- 5. Delete --}}
            <div class="card border-0 shadow-sm mb-4 border-danger border-opacity-25">
                <div class="card-header bg-white fw-semibold border-bottom text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Danger Zone
                </div>
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-semibold">Delete this service request</div>
                        <small class="text-muted">This action cannot be undone.</small>
                    </div>
                    <form action="{{ route('admin.services.destroy', $serviceRequest->id) }}" method="POST"
                          onsubmit="return confirm('Delete this service request? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-4">

            {{-- 2. Customer Information --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-user me-2 text-info"></i>Customer
                </div>
                <div class="card-body">
                    @if($serviceRequest->customer)
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;flex-shrink:0;">
                            <span class="fw-bold text-primary fs-5">{{ strtoupper(substr($serviceRequest->customer->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $serviceRequest->customer->name }}</div>
                            <small class="text-muted">{{ $serviceRequest->customer->email }}</small>
                        </div>
                    </div>
                    <table class="table table-sm table-borderless mb-0 small">
                        <tr>
                            <th class="text-muted fw-normal ps-0">Phone</th>
                            <td>{{ $serviceRequest->customer->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal ps-0">Address</th>
                            <td>{{ $serviceRequest->customer->address ?? '—' }}</td>
                        </tr>
                    </table>
                    <a href="{{ route('admin.users.edit', $serviceRequest->customer->id) }}" class="btn btn-sm btn-outline-info w-100 mt-2">
                        <i class="fas fa-external-link-alt me-1"></i>View Customer Profile
                    </a>
                    @else
                        <p class="text-muted mb-0">Customer not found.</p>
                    @endif
                </div>
            </div>

            {{-- 3. Assign Provider --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="fas fa-user-tie me-2 text-success"></i>Assigned Provider
                </div>
                <div class="card-body">
                    @if($serviceRequest->assignedProvider)
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;flex-shrink:0;">
                            <span class="fw-bold text-success fs-5">{{ strtoupper(substr($serviceRequest->assignedProvider->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $serviceRequest->assignedProvider->name }}</div>
                            <small class="text-muted">{{ $serviceRequest->assignedProvider->email }}</small>
                        </div>
                    </div>
                    <table class="table table-sm table-borderless mb-0 small">
                        <tr>
                            <th class="text-muted fw-normal ps-0">Phone</th>
                            <td>{{ $serviceRequest->assignedProvider->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal ps-0">Role</th>
                            <td><span class="badge bg-success">Provider</span></td>
                        </tr>
                    </table>
                    @else
                        <p class="text-muted small mb-2">No provider assigned yet.</p>
                    @endif

                    <hr class="my-3">
                    <form action="{{ route('admin.services.assign', $serviceRequest->id) }}" method="POST" class="row g-2">
                        @csrf
                        <div class="col-12">
                            <label class="form-label small text-muted">Assign / Reassign Provider</label>
                            <select name="assigned_provider_id" class="form-select form-select-sm">
                                <option value="">— Select Provider —</option>
                                @foreach($providers as $provider)
                                <option value="{{ $provider->id }}" @selected($serviceRequest->assigned_provider_id == $provider->id)>
                                    {{ $provider->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-success w-100">
                                <i class="fas fa-user-check me-1"></i>Assign Provider
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
