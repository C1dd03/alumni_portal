@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Sub-Admin Dashboard')

@section('sidebar')
    @include('subadmin.partials.sidebar')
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
