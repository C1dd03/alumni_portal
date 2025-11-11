@extends('layouts.admin')

@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0 text-gray-800">User Details</h1>
                <p class="text-muted">View user information and profile</p>
            </div>
            <div>
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit User
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Users
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Basic Information</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Full Name</th>
                            <td>{{ $user->full_name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td>
                                <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Organization</th>
                            <td>{{ $user->organization->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($user->is_approved)
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning">Pending Approval</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Registration Date</th>
                            <td>{{ $user->created_at->format('F d, Y H:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Last Updated</th>
                            <td>{{ $user->updated_at->format('F d, Y H:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($user->alumniProfile)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Alumni Profile</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Student Number</th>
                            <td>{{ $user->alumniProfile->student_number ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Course</th>
                            <td>{{ $user->alumniProfile->course ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Batch</th>
                            <td>{{ $user->alumniProfile->batch ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Contact Number</th>
                            <td>{{ $user->alumniProfile->contact_number ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>{{ $user->alumniProfile->address ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Employer</th>
                            <td>{{ $user->alumniProfile->employer ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Position</th>
                            <td>{{ $user->alumniProfile->position ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Employment Status</th>
                            <td>{{ $user->alumniProfile->employment_status ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    @if(!$user->is_approved)
                        <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success btn-block" 
                                    onclick="return confirm('Approve this user?')">
                                <i class="fas fa-check"></i> Approve User
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.users.reject', $user) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-warning btn-block" 
                                    onclick="return confirm('Deactivate this user?')">
                                <i class="fas fa-ban"></i> Deactivate User
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-trash"></i> Delete User
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

