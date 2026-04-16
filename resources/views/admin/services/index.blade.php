@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Service Requests</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <span class="badge bg-secondary fs-6">{{ $serviceRequests->total() }} total</span>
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

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.services.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted">Search</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Title, location..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="open"        @selected(request('status') === 'open')>Open</option>
                        <option value="assigned"    @selected(request('status') === 'assigned')>Assigned</option>
                        <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
                        <option value="completed"   @selected(request('status') === 'completed')>Completed</option>
                        <option value="cancelled"   @selected(request('status') === 'cancelled')>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Category</label>
                    <select name="category_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">From</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">To</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" onchange="this.form.submit()">
                </div>
                @if(request()->hasAny(['search','status','category_id','date_from','date_to']))
                <div class="col-12">
                    <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-light">
                        <i class="fas fa-times me-1"></i>Reset Filters
                    </a>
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
                            <th>Title</th>
                            <th>Customer</th>
                            <th>Category</th>
                            <th>Budget</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Preferred Date</th>
                            <th>Created</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($serviceRequests as $sr)
                        <tr>
                            <td class="px-4 text-muted">#{{ $sr->id }}</td>
                            <td>
                                <a href="{{ route('admin.services.show', $sr->id) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ Str::limit($sr->title, 35) }}
                                </a>
                            </td>
                            <td>
                                @if($sr->customer)
                                    <div>{{ $sr->customer->name }}</div>
                                    <small class="text-muted">{{ $sr->customer->email }}</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($sr->category)
                                    <span class="badge bg-light text-dark border">{{ $sr->category->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                                @if($sr->budget_min || $sr->budget_max)
                                    {{ $sr->formatted_budget_min }} – {{ $sr->formatted_budget_max }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $sr->location ?? '—' }}</td>
                            <td>
                                @php
                                    $badge = match($sr->status) {
                                        'open'        => ['warning', 'fa-clock', 'Open'],
                                        'assigned'    => ['info',    'fa-user-check', 'Assigned'],
                                        'in_progress' => ['primary', 'fa-spinner',    'In Progress'],
                                        'completed'   => ['success', 'fa-check-circle','Completed'],
                                        'cancelled'   => ['danger',  'fa-times-circle','Cancelled'],
                                        default       => ['secondary','fa-question',    ucfirst($sr->status)],
                                    };
                                @endphp
                                <span class="badge bg-{{ $badge[0] }} {{ $badge[0] === 'warning' || $badge[0] === 'info' ? 'text-dark' : '' }}">
                                    <i class="fas {{ $badge[1] }} me-1"></i>{{ $badge[2] }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                {{ $sr->preferred_date ? $sr->preferred_date->format('M d, Y H:i') : '—' }}
                            </td>
                            <td class="text-nowrap text-muted">
                                {{ $sr->created_at->format('M d, Y') }}
                            </td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.services.show', $sr->id) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle dropdown-toggle-split"
                                        data-bs-toggle="dropdown" title="Change Status"></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><span class="dropdown-item-text small text-muted fw-semibold">Change Status</span></li>
                                        <li><hr class="dropdown-divider my-1"></li>
                                        @foreach($statuses as $status)
                                        <li>
                                            <form action="{{ route('admin.services.update-status', $sr->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="{{ $status }}">
                                                <button type="submit" class="dropdown-item {{ $sr->status === $status ? 'fw-bold text-primary' : '' }}">
                                                    {{ ucwords(str_replace('_', ' ', $status)) }}
                                                    @if($sr->status === $status) <i class="fas fa-check ms-1 small"></i> @endif
                                                </button>
                                            </form>
                                        </li>
                                        @endforeach
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <button type="button" class="dropdown-item text-danger"
                                                onclick="confirmDelete({{ $sr->id }}, '{{ addslashes($sr->title) }}')">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </button>
                                            <form id="delete-sr-{{ $sr->id }}" action="{{ route('admin.services.destroy', $sr->id) }}" method="POST" class="d-none">
                                                @csrf @method('DELETE')
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No service requests found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($serviceRequests->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $serviceRequests->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function confirmDelete(id, title) {
    if (confirm('Are you sure you want to delete service request "' + title + '"? This cannot be undone.')) {
        document.getElementById('delete-sr-' + id).submit();
    }
}
</script>
@endsection
