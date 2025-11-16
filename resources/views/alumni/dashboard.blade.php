@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'MY ALUMNI PROFILE'])

@section('title', 'Alumni Dashboard')

@section('sidebar')
    <a href="#" class="nav-item active" data-page="dashboard">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person-circle"></i>
        <span>Update Profile</span>
    </a>
    <a href="{{ route('alumni.browse_events') }}" class="nav-item">
        <i class="bi bi-calendar-event"></i>
        <span>Browse Events</span>
    </a>
    <a href="{{ route('alumni.my_events') }}" class="nav-item">
        <i class="bi bi-calendar-check"></i>
        <span>My Events</span>
    </a>
    <a href="{{ route('alumni.event_history') }}" class="nav-item">
        <i class="bi bi-clock-history"></i>
        <span>Event History</span>
    </a>
    <a href="{{ route('alumni.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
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
            <p class="text-muted mb-0">Welcome back, {{ auth()->user()->full_name }}!</p>
        </div>

        <div class="role-card">
            <h2>Role Summary</h2>
            <p>The Alumni User is the main system participant. They maintain their personal records and engage with university and organization activities. Alumni can register, update their profile, join events, read announcements, and receive communications—but cannot create administrative content.</p>
            <p class="mt-3"><strong>Key Capabilities:</strong> Account registration & login, profile management, event participation, event history, announcements & communication, and security features.</p>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['total_events'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Registered Events</p>
                    <small class="text-muted">This Year</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['organizations_following'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Organizations You Follow</p>
                    <small class="text-muted">Active</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['profile_completion'] ?? 0 }}%</h3>
                    <p class="text-muted mb-0">Profile Completion Rate</p>
                    <small class="text-muted">Updated</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['unread_announcements'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Unread Announcements</p>
                    <small class="text-muted">New</small>
                </div>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="event-list">
            <h3 class="mb-4">Upcoming Events</h3>
            @forelse($upcomingEvents as $event)
                <div class="event-item d-flex align-items-center">
                    <i class="bi bi-calendar-event"></i>
                    <div class="ms-3 flex-grow-1">
                        <strong>{{ $event->title }}</strong>
                        <p class="text-muted mb-0">{{ $event->event_date->format('F j, Y') }} - {{ $event->venue }}</p>
                    </div>
                    <a href="{{ route('alumni.browse_events') }}" class="btn btn-sm btn-primary ms-auto">View Details</a>
                </div>
            @empty
                <p class="text-muted">No upcoming events at this time.</p>
            @endforelse
        </div>

        <!-- Latest Announcements -->
        <div class="announcement-list mt-4">
            <h3 class="mb-4">Latest Announcements</h3>
            @forelse($announcements as $announcement)
                <div class="announcement-item d-flex align-items-center justify-content-between gap-3">
                    <i class="bi bi-megaphone"></i>
                    <div class="flex-grow-1 ms-3">
                        <strong>{{ $announcement->title }}</strong>
                        <p class="text-muted mb-0">Posted on {{ $announcement->published_at->format('F j, Y') }}</p>
                    </div>
                    <a href="{{ route('alumni.announcements') }}" class="btn btn-sm btn-info">View</a>
                </div>
            @empty
                <p class="text-muted">No announcements at this time.</p>
            @endforelse
        </div>

        <div class="cta-card mt-4">
            <h2>PROFILE MANAGEMENT</h2>
            <p>Update your personal data, employment details, achievements, and maintain up-to-date records</p>
            <a href="{{ route('alumni.profile') }}" class="btn btn-cta">Edit Profile</a>
        </div>
    </div>
@endsection
