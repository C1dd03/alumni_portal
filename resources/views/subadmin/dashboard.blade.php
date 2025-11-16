@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Sub-Admin Dashboard')

@section('sidebar')
    <a href="#" class="nav-item active" data-page="dashboard">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('subadmin.profile') }}" class="nav-item">
        <i class="bi bi-person-circle"></i>
        <span>Organization Profile</span>
    </a>
    <a href="{{ route('subadmin.members') }}" class="nav-item">
        <i class="bi bi-people"></i>
        <span>Member Management</span>
    </a>
    <a href="{{ route('subadmin.events') }}" class="nav-item">
        <i class="bi bi-calendar-plus"></i>
        <span>Event Creation</span>
    </a>
    <a href="{{ route('subadmin.university_events') }}" class="nav-item">
        <i class="bi bi-calendar-check"></i>
        <span>University Events</span>
    </a>
    <a href="{{ route('subadmin.attendance') }}" class="nav-item">
        <i class="bi bi-clipboard-check"></i>
        <span>Attendance Tracking</span>
    </a>
    <a href="{{ route('subadmin.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('subadmin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>Reporting & Analytics</span>
    </a>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <div id="dashboard" class="page-section active">
        <div class="dashboard-header">
            <h1>Dashboard</h1>
            <p class="text-muted mb-0">Welcome back, {{ $organization->name ?? 'Organization' }} Admin!</p>
        </div>

        <div class="role-card">
            <h2>Role Summary</h2>
            <p>The Sub-Administrator represents a department, school club, or student/alumni organization. They manage members who were affiliated with their group and handle organization-specific events, announcements, and engagement activities.</p>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['total_members'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Active Members</p>
                    <small class="text-muted">Current Semester</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['upcoming_events'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Upcoming Events</p>
                    <small class="text-muted">Next 30 Days</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['pending_proposals'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Pending Proposals</p>
                    <small class="text-muted">For Approval</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['engagement_rate'] ?? 0 }}%</h3>
                    <p class="text-muted mb-0">Engagement Rate</p>
                    <small class="text-muted">Last 30 Days</small>
                </div>
            </div>
        </div>

        <div class="cta-card">
            <h2>EVENT CREATION & MANAGEMENT</h2>
            <p>Create organization-level events or submit university-wide event proposals for approval</p>
            <a href="{{ route('subadmin.events') }}" class="btn btn-cta">Go to Event Creator</a>
        </div>
    </div>
@endsection
