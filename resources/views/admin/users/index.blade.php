@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Users</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i> Add New User
            </a>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small text-muted">Filter by Role</label>
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="all" {{ request('role') == 'all' ? 'selected' : '' }}>All Roles</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="provider" {{ request('role') == 'provider' ? 'selected' : '' }}>Provider</option>
                        <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted">Search Name or Email</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4">ID</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($users->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No users found.</td>
                        </tr>
                        @else
                        @foreach($users as $user)
                        <tr>
                            <td class="px-4 text-muted">#{{ $user->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        @if($user->profile_photo)
                                            <img src="{{ asset('storage/' . $user->profile_photo) }}" class="rounded-circle" width="40" height="40" alt="">
                                        @else
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-circle fa-2x text-secondary"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $user->name }}</div>
                                        <div class="small text-muted">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger">Admin</span>
                                @elseif($user->role === 'provider')
                                    <span class="badge bg-info text-dark">Provider</span>
                                @else
                                    <span class="badge bg-success">Customer</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <button type="button" class="btn btn-sm btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown">
                                        Status
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><h6 class="dropdown-header">Change Role</h6></li>
                                        <li>
                                            <form action="{{ route('admin.users.change-role', $user->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="role" value="admin">
                                                <button type="submit" class="dropdown-item">Admin</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.users.change-role', $user->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="role" value="provider">
                                                <button type="submit" class="dropdown-item">Provider</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.users.change-role', $user->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="role" value="customer">
                                                <button type="submit" class="dropdown-item">Customer</button>
                                            </form>
                                        </li>
                                    </ul>

                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmDelete('{{ $user->id }}', '{{ $user->name }}')" 
                                            {{ auth()->id() == $user->id ? 'disabled' : '' }}>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Script -->
<script>
function confirmDelete(id, name) {
    if (confirm('Are you sure you want to delete user "' + name + '"? This action cannot be undone.')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endsection
