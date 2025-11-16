@extends('layouts.dashboard')

@section('title', 'Sub-Admin Management')

@php
    $sidebarIcon = 'bi-people-fill';
    $sidebarTitle = 'Sub-Admin Management';
@endphp

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users') }}">
        <i class="bi bi-person-check"></i>
        <span>User Accounts</span>
    </a>
    <a href="{{ route('admin.subadmins') }}" class="active">
        <i class="bi bi-people-fill"></i>
        <span>Sub-Admins</span>
    </a>
    <a href="{{ route('admin.organizations') }}">
        <i class="bi bi-building"></i>
        <span>Organizations</span>
    </a>
    <a href="{{ route('admin.events') }}">
        <i class="bi bi-calendar-event"></i>
        <span>Events</span>
    </a>
    <a href="{{ route('admin.announcements') }}">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('admin.reports') }}">
        <i class="bi bi-graph-up"></i>
        <span>Reports</span>
    </a>
    <a href="{{ route('admin.activity_logs') }}">
        <i class="bi bi-clock-history"></i>
        <span>Activity Logs</span>
    </a>
@endsection

@section('content')
    <div class="main-header">
        <h1><i class="bi bi-people-fill"></i> Sub-Admin Management</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSubAdminModal">
            <i class="bi bi-plus-circle"></i> Add Sub-Admin
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Organization</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subAdmins as $subAdmin)
                    <tr>
                        <td>
                            <div class="user-info">
                                <strong>{{ $subAdmin->name }}</strong>
                            </div>
                        </td>
                        <td>{{ $subAdmin->email }}</td>
                        <td>
                            @if($subAdmin->organization)
                                <span class="badge bg-info">{{ $subAdmin->organization->name }}</span>
                            @else
                                <span class="text-muted">No organization</span>
                            @endif
                        </td>
                        <td>
                            @if($subAdmin->status === 'active')
                                <span class="status-badge active">Active</span>
                            @elseif($subAdmin->status === 'pending')
                                <span class="status-badge pending">Pending</span>
                            @else
                                <span class="status-badge inactive">{{ ucfirst($subAdmin->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $subAdmin->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="action-buttons">
                                @if($subAdmin->status === 'active')
                                    <form action="{{ route('admin.users.deactivate', $subAdmin->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action btn-delete" title="Deactivate" onclick="return confirm('Deactivate this sub-admin?')">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.approve', $subAdmin->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action btn-edit" title="Activate">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                <button class="btn-action btn-view" title="View Details" data-bs-toggle="modal" data-bs-target="#viewSubAdminModal{{ $subAdmin->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- View Sub-Admin Modal -->
                    <div class="modal fade" id="viewSubAdminModal{{ $subAdmin->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Sub-Admin Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Name:</strong> {{ $subAdmin->name }}</p>
                                    <p><strong>Email:</strong> {{ $subAdmin->email }}</p>
                                    <p><strong>Organization:</strong> {{ $subAdmin->organization->name ?? 'None' }}</p>
                                    <p><strong>Status:</strong> {{ ucfirst($subAdmin->status) }}</p>
                                    <p><strong>Created:</strong> {{ $subAdmin->created_at->format('F d, Y h:i A') }}</p>
                                    <p><strong>Last Updated:</strong> {{ $subAdmin->updated_at->format('F d, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No sub-admins found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $subAdmins->links() }}
    </div>

    <!-- Create Sub-Admin Modal -->
    <div class="modal fade" id="createSubAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Sub-Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.subadmins.create') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Organization *</label>
                            <select class="form-select" name="organization_id" required>
                                <option value="">Select Organization</option>
                                @foreach(\App\Models\Organization::where('status', 'active')->get() as $org)
                                    <option value="{{ $org->id }}">{{ $org->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password *</label>
                            <input type="password" class="form-control" name="password" required minlength="8">
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Sub-Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
