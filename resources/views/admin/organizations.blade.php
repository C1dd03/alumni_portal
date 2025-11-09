@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Organization Management</h1>
                    <p class="text-muted">Manage organizations and their approval status</p>
                </div>
                <a href="{{ route('admin.organizations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Organization
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.organizations') }}">
                <div class="row">
                    <div class="col-md-4">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="deactivated" {{ request('status') == 'deactivated' ? 'selected' : '' }}>Deactivated</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="search">Search</label>
                        <input type="text" name="search" id="search" class="form-control" 
                               value="{{ request('search') }}" placeholder="Organization name...">
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Apply Filters</button>
                            <a href="{{ route('admin.organizations') }}" class="btn btn-secondary">Clear</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Organizations Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Organizations ({{ $organizations->total() }} total)</h6>
        </div>
        <div class="card-body">
            @if($organizations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($organizations as $org)
                                <tr>
                                    <td>{{ $org->name }}</td>
                                    <td>{{ Str::limit($org->description, 100) }}</td>
                                    <td>
                                        {{ $org->type ? ucfirst(str_replace('_', ' ', $org->type)) : 'N/A' }}
                                    </td>
                                    <td>
                                        {{ $org->is_approved ? 'Approved' : 'Pending' }}
                                    </td>
                                    <td>{{ $org->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if(!$org->is_approved)
                                                <form action="{{ route('admin.organizations.approve', $org) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-success btn-sm" 
                                                            onclick="return confirm('Approve this organization?')">
                                                        Approve
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <a href="{{ route('admin.organizations.edit', $org) }}" class="btn btn-info btn-sm">
                                                Edit
                                            </a>
                                            
                                            <form action="{{ route('admin.organizations.toggle_approval', $org) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                @php
                                                    $confirmMessage = $org->is_approved ? 'Deactivate this organization?' : 'Activate this organization?';
                                                @endphp
                                                <button type="submit" class="btn btn-warning btn-sm"
                                                        onclick="return confirm('{{ $confirmMessage }}')">
                                                    {{ $org->is_approved ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            
                                            <form action="{{ route('admin.organizations.delete', $org) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('Delete this organization permanently?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $organizations->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-building fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">No organizations found matching your criteria.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection