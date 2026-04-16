@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Categories</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i> Add Category
            </a>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small text-muted">Search Name</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search categories..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4">ID</th>
                            <th>Icon</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Services Count</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($categories->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No categories found.</td>
                        </tr>
                        @else
                        @foreach($categories as $category)
                        <tr>
                            <td class="px-4 text-muted">#{{ $category->id }}</td>
                            <td>
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" class="rounded" width="40" height="40" alt="{{ $category->name }}" style="object-fit: cover;">
                                @elseif($category->icon)
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas {{ $category->icon }} fa-lg text-secondary"></i>
                                    </div>
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-folder fa-lg text-secondary"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $category->name }}</td>
                            <td>
                                <span title="{{ $category->description }}">
                                    {{ Str::limit($category->description, 50) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $category->service_requests_count ?? 0 }} Services</span>
                            </td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $category->created_at->format('M d, Y') }}</td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.categories.toggle', $category->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Toggle Status">
                                            @if($category->is_active)
                                                <i class="fas fa-toggle-on"></i>
                                            @else
                                                <i class="fas fa-toggle-off"></i>
                                            @endif
                                        </button>
                                    </form>

                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmDelete('{{ $category->id }}', '{{ addslashes($category->name) }}', {{ $category->service_requests_count ?? 0 }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $category->id }}" action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-none">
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
        @if($categories->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $categories->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Script -->
<script>
function confirmDelete(id, name, count) {
    if (count > 0) {
        if (!confirm('Warning: This category has ' + count + ' service(s). Are you sure you want to delete category "' + name + '"? This may affect associated services and cannot be undone.')) {
            return;
        }
    } else {
        if (!confirm('Are you sure you want to delete category "' + name + '"? This action cannot be undone.')) {
            return;
        }
    }
    
    document.getElementById('delete-form-' + id).submit();
}
</script>
@endsection
