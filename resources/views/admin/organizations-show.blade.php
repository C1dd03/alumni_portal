@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center">
                <a href="{{ route('admin.organizations.index') }}" class="btn btn-secondary me-3">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Organization Details</h1>
                    <p class="text-muted">{{ $organization->name }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Organization Information</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Name:</div>
                        <div class="col-md-9">{{ $organization->name }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Type:</div>
                        <div class="col-md-9">
                            <span class="badge bg-info">{{ ucfirst($organization->type) }}</span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Description:</div>
                        <div class="col-md-9">{{ $organization->description ?? 'No description provided' }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Contact Email:</div>
                        <div class="col-md-9">{{ $organization->contact_email }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Contact Person:</div>
                        <div class="col-md-9">{{ $organization->contact_person ?? 'Not specified' }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Status:</div>
                        <div class="col-md-9">
                            @if($organization->is_approved)
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-warning">Pending Approval</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Created:</div>
                        <div class="col-md-9">{{ $organization->created_at->format('F d, Y g:i A') }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Last Updated:</div>
                        <div class="col-md-9">{{ $organization->updated_at->format('F d, Y g:i A') }}</div>
                    </div>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Associated Users</h6>
                </div>
                <div class="card-body">
                    @if($organization->users->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($organization->users as $user)
                                        <tr>
                                            <td>{{ $user->getFullNameAttribute() }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ ucfirst($user->role) }}</span>
                                            </td>
                                            <td>
                                                @if($user->is_approved)
                                                    <span class="badge bg-success">Approved</span>
                                                @else
                                                    <span class="badge bg-warning">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">No users are associated with this organization yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Organization Logo</h6>
                </div>
                <div class="card-body text-center">
                    @if($organization->logo_path)
                        <img src="{{ Storage::url($organization->logo_path) }}" alt="{{ $organization->name }}" class="img-fluid rounded mb-3" style="max-height: 200px;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 200px;">
                            <i class="fas fa-building fa-4x text-gray-400"></i>
                        </div>
                    @endif
                    <p class="text-muted small">Logo will appear on organization pages and user profiles</p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if(!$organization->is_approved)
                            <form action="{{ route('admin.organizations.approve', $organization) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to approve this organization?')">
                                    <i class="fas fa-check"></i> Approve Organization
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.organizations.reject', $organization) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-warning" onclick="return confirm('Are you sure you want to reject this organization?')">
                                    <i class="fas fa-times"></i> Reject Organization
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('admin.organizations.edit', $organization) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Organization
                        </a>
                        
                        <form action="{{ route('admin.organizations.destroy', $organization) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this organization? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Organization
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection