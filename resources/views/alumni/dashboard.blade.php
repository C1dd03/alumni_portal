@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'ALUMNI PORTAL'])

@section('title', 'Alumni Dashboard')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item active">
        <i class="bi bi-house-door"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person"></i>
        <span>My Profile</span>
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
    <a href="{{ route('alumni.sponsorships') }}" class="nav-item">
        <i class="bi bi-gift"></i>
        <span>Sponsorships</span>
    </a>
    <a href="{{ route('alumni.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <div class="nav-divider"></div>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <!-- Welcome Header -->
    <div class="alumni-welcome-header">
        <div class="welcome-content">
            <h1 class="welcome-title">Welcome back, {{ Auth::user()->full_name }}! 👋</h1>
            <p class="welcome-subtitle">Here's what's happening with your alumni activities</p>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="alumni-stats-grid">
        <div class="alumni-stat-card">
            <div class="stat-icon stat-icon-blue">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $stats['total_events'] ?? 0 }}</h3>
                <p class="stat-label">Registered Events</p>
                <span class="stat-badge">This Year</span>
            </div>
        </div>

        <div class="alumni-stat-card">
            <div class="stat-icon stat-icon-purple">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $stats['organizations_following'] ?? 0 }}</h3>
                <p class="stat-label">Organizations</p>
                <span class="stat-badge">Following</span>
            </div>
        </div>

        <div class="alumni-stat-card">
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-person-check"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $stats['profile_completion'] ?? 0 }}%</h3>
                <p class="stat-label">Profile Complete</p>
                <span class="stat-badge">Updated</span>
            </div>
        </div>

        <div class="alumni-stat-card">
            <div class="stat-icon stat-icon-orange">
                <i class="bi bi-bell"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $stats['unread_announcements'] ?? 0 }}</h3>
                <p class="stat-label">Announcements</p>
                <span class="stat-badge">Unread</span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="alumni-content-grid">
        <!-- Upcoming Events Section -->
        <div class="alumni-section-card">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-calendar-event"></i>
                    Upcoming Events
                </h2>
                <a href="{{ route('alumni.browse_events') }}" class="section-link">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="section-content">
                @forelse($upcomingEvents as $event)
                    <div class="alumni-event-item">
                        <div class="event-date-badge">
                            <span class="event-day">{{ $event->event_date->format('d') }}</span>
                            <span class="event-month">{{ $event->event_date->format('M') }}</span>
                        </div>
                        <div class="event-details">
                            <h4 class="event-title">{{ $event->title }}</h4>
                            <p class="event-meta">
                                <i class="bi bi-geo-alt"></i> {{ $event->venue }}
                            </p>
                        </div>
                        <a href="{{ route('alumni.browse_events') }}" class="event-action-btn">
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <p>No upcoming events at this time</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Latest Announcements Section -->
        <div class="alumni-section-card">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-megaphone"></i>
                    Latest Announcements
                </h2>
                <a href="{{ route('alumni.announcements') }}" class="section-link">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="section-content">
                @forelse($announcements as $announcement)
                    <div class="alumni-announcement-item">
                        <div class="announcement-icon">
                            <i class="bi bi-megaphone-fill"></i>
                        </div>
                        <div class="announcement-details">
                            <h4 class="announcement-title">{{ $announcement->title }}</h4>
                            <p class="announcement-meta">
                                {{ $announcement->published_at->format('M d, Y') }}
                                @if($announcement->type === 'global')
                                    <span class="announcement-badge badge-global">University</span>
                                @else
                                    <span class="announcement-badge badge-org">{{ $announcement->organization->name ?? 'Organization' }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-megaphone-fill"></i>
                        <p>No announcements at this time</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="alumni-quick-actions">
        <a href="{{ route('alumni.profile') }}" class="quick-action-card">
            <div class="action-icon">
                <i class="bi bi-person-circle"></i>
            </div>
            <div class="action-content">
                <h3>Update Profile</h3>
                <p>Manage your personal information</p>
            </div>
            <i class="bi bi-chevron-right"></i>
        </a>

        <a href="{{ route('alumni.sponsorships') }}" class="quick-action-card">
            <div class="action-icon">
                <i class="bi bi-gift"></i>
            </div>
            <div class="action-content">
                <h3>Sponsor Events</h3>
                <p>Support university & organization events</p>
            </div>
            <i class="bi bi-chevron-right"></i>
        </a>

        <a href="{{ route('alumni.event_history') }}" class="quick-action-card">
            <div class="action-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="action-content">
                <h3>Event History</h3>
                <p>View your past event participation</p>
            </div>
            <i class="bi bi-chevron-right"></i>
        </a>
    </div>
@endsection
