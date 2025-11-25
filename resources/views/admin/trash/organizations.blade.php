@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Deleted Organizations')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users') }}" class="nav-item">
        <i class="bi bi-people"></i>
        <span>User Accounts</span>
    </a>
    <a href="{{ route('admin.subadmins') }}" class="nav-item">
        <i class="bi bi-person-badge"></i>
        <span>Sub-Admin Management</span>
    </a>
    <a href="{{ route('admin.organizations') }}" class="nav-item">
        <i class="bi bi-building"></i>
        <span>Organization Management</span>
    </a>
    <a href="{{ route('admin.events') }}" class="nav-item">
        <i class="bi bi-calendar-event"></i>
        <span>Event Management</span>
    </a>
    <a href="{{ route('admin.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('admin.sponsorships') }}" class="nav-item">
        <i class="bi bi-gift"></i>
        <span>Sponsorships</span>
    </a>
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="{{ route('admin.trash.users') }}" class="nav-item active">
        <i class="bi bi-trash"></i>
        <span>Trash Management</span>
    </a>
    <a href="{{ route('admin.activity_logs') }}" class="nav-item">
        <i class="bi bi-clock-history"></i>
        <span>Activity Logs</span>
    </a>
    <a href="{{ route('admin.settings') }}" class="nav-item">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
    </a>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="fas fa-trash-restore"></i> Deleted Organizations</h2>
                <a href="{{ route('admin.organizations') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Organizations
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Total Deleted Organizations</h5>
                    <h2>{{ $stats['total_trashed'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Associated Events</h5>
                    <h2>{{ $stats['total_events'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Deleted Organizations Table -->
    <div class="card">
        <div class="card-header">
            <h4>Deleted Organizations ({{ $organizations->total() }})</h4>
        </div>
        <div class="card-body">
            @if($organizations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Admin</th>
                                <th>Events</th>
                                <th>Announcements</th>
                                <th>Deleted At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($organizations as $organization)
                                <tr>
                                    <td>
                                        @if($organization->logo)
                                            <img src="{{ Storage::url($organization->logo) }}" 
                                                 alt="{{ $organization->name }}" 
                                                 style="width: 30px; height: 30px; object-fit: cover; border-radius: 50%;">
                                        @endif
                                        {{ $organization->name }}
                                    </td>
                                    <td>
                                        @if($organization->admin)
                                            {{ $organization->admin->name }}
                                        @else
                                            <span class="text-muted">No Admin</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-info">{{ $organization->events_count }} Events</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-warning">{{ $organization->announcements_count }} Announcements</span>
                                    </td>
                                    <td>{{ $organization->deleted_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <form action="{{ route('admin.trash.organizations.restore', $organization->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Restore this organization?')">
                                                <i class="fas fa-undo"></i> Restore
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.trash.organizations.force_delete', $organization->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('PERMANENTLY delete this organization and all its data? This cannot be undone!')">
                                                <i class="fas fa-trash"></i> Delete Forever
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $organizations->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No deleted organizations found.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
