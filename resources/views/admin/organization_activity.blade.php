@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Organization Activity')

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
    <a href="{{ route('admin.organizations') }}" class="nav-item active">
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
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="{{ route('admin.trash.users') }}" class="nav-item">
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
    <div class="dashboard-header">
        <div>
            <h1>Organization Activity Monitor</h1>
            <p class="text-muted mb-0">{{ $organization->name }}</p>
        </div>
        <a href="{{ route('admin.organizations') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Organizations
        </a>
    </div>

    <!-- Organization Details Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="card-title">{{ $organization->name }}</h5>
                    <p class="text-muted mb-2">{{ $organization->description }}</p>
                    <div class="d-flex gap-3 mt-3">
                        <div>
                            <i class="bi bi-tag"></i>
                            <strong>Category:</strong> {{ $organization->category ?? 'N/A' }}
                        </div>
                        <div>
                            <i class="bi bi-envelope"></i>
                            <strong>Email:</strong> {{ $organization->contact_email ?? 'N/A' }}
                        </div>
                        @if($organization->admin)
                        <div>
                            <i class="bi bi-person-badge"></i>
                            <strong>Sub-Admin:</strong> {{ $organization->admin->name }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        @if($organization->status === 'active')
                            <span class="badge bg-success" style="font-size: 1rem; padding: 0.5rem 1rem;">Active</span>
                        @elseif($organization->status === 'pending')
                            <span class="badge bg-warning" style="font-size: 1rem; padding: 0.5rem 1rem;">Pending</span>
                        @elseif($organization->status === 'suspended')
                            <span class="badge bg-danger" style="font-size: 1rem; padding: 0.5rem 1rem;">Suspended</span>
                        @else
                            <span class="badge bg-secondary" style="font-size: 1rem; padding: 0.5rem 1rem;">{{ ucfirst($organization->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_members'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Members</p>
                <small class="text-muted">Registered alumni</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_events'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Events</p>
                <small class="text-muted">Upcoming: {{ $stats['upcoming_events'] ?? 0 }}</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_announcements'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Announcements</p>
                <small class="text-muted">Published</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['recent_activity'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Recent Activity</p>
                <small class="text-muted">Last 30 days</small>
            </div>
        </div>
    </div>

    <!-- Members List -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-people"></i> Organization Members</h5>
            
            @if($organization->members->count() > 0)
            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Batch Year</th>
                            <th>Status</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organization->members as $index => $member)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $member->name }}</strong></td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->course ?? 'N/A' }}</td>
                            <td>{{ $member->batch_year ?? 'N/A' }}</td>
                            <td>
                                @if($member->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($member->status) }}</span>
                                @endif
                            </td>
                            <td><small>{{ $member->created_at->format('M d, Y') }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i> No members have joined this organization yet.
            </div>
            @endif
        </div>
    </div>

    <!-- Events List -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-calendar-event"></i> Organization Events</h5>
            
            @if($organization->events->count() > 0)
            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Event Title</th>
                            <th>Date</th>
                            <th>Venue</th>
                            <th>Status</th>
                            <th>Participants</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organization->events as $index => $event)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $event->title }}</strong></td>
                            <td>{{ $event->event_date->format('M d, Y') }}</td>
                            <td>{{ $event->venue }}</td>
                            <td>
                                @if($event->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($event->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-danger">{{ ucfirst($event->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $event->participants()->count() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i> No events created by this organization yet.
            </div>
            @endif
        </div>
    </div>

    <!-- Activity Logs -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-clock-history"></i> Activity Logs</h5>
            
            @if($activityLogs->count() > 0)
            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activityLogs as $log)
                        <tr>
                            <td><small>{{ $log->created_at->format('M d, Y h:i A') }}</small></td>
                            <td>
                                <span class="badge bg-primary">{{ str_replace('_', ' ', ucfirst($log->action)) }}</span>
                            </td>
                            <td>{{ $log->description }}</td>
                            <td>
                                @if($log->user)
                                    {{ $log->user->name }}
                                    <br><small class="text-muted">{{ ucfirst($log->user->role) }}</small>
                                @else
                                    <small class="text-muted">System</small>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $activityLogs->links() }}
            </div>
            @else
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i> No activity logs found for this organization.
            </div>
            @endif
        </div>
    </div>
@endsection
