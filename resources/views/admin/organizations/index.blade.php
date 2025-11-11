@extends('layouts.admin')

@section('title', 'Organizations')
@section('page-title', 'Organizations Management')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Organizations Management</h5>
            <a href="{{ route('admin.organizations.create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus"></i> Create Organization
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.organizations.index') }}" class="btn btn-outline-primary active">All</a>
                <a href="{{ route('admin.organizations.pending') }}" class="btn btn-outline-warning">Pending Approval</a>
            </div>
            
            <form method="GET" action="{{ route('admin.organizations.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Search organizations..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Search</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Contact Email</th>
                        <th>Contact Person</th>
                        <th>Users</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($organizations as $organization)
                        <tr>
                            <td>{{ $organization->name }}</td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $organization->type)) }}</span>
                            </td>
                            <td>{{ $organization->contact_email ?? 'N/A' }}</td>
                            <td>{{ $organization->contact_person ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $organization->users_count ?? 0 }}</span>
                            </td>
                            <td>
                                @if($organization->is_approved)
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.organizations.show', $organization) }}" class="btn btn-outline-primary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.organizations.edit', $organization) }}" class="btn btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if(!$organization->is_approved)
                                        <form action="{{ route('admin.organizations.approve', $organization) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-outline-success" title="Approve">
                                                <i class="bi bi-check"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.organizations.reject', $organization) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-outline-warning" title="Reject" onclick="return confirm('Are you sure you want to reject this organization?')">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.organizations.destroy', $organization) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this organization?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No organizations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $organizations->links() }}
        </div>
    </div>
</div>
@endsection

