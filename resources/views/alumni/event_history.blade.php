@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'ALUMNI PORTAL'])

@section('title', 'Event History')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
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
    <a href="{{ route('alumni.event_history') }}" class="nav-item active">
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
    <!-- Page Header -->
    <div class="alumni-page-header">
        <div class="page-header-content">
            <h1 class="page-title">
                <i class="bi bi-clock-history"></i>
                Event History
            </h1>
            <p class="page-subtitle">View your past event participation and attendance record</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="alumni-history-stats">
        <div class="history-stat-card">
            <div class="stat-icon-circle stat-blue">
                <i class="bi bi-calendar-event"></i>
            </div>
            <div class="stat-details">
                <h3 class="stat-value">{{ $pastEvents->total() }}</h3>
                <p class="stat-name">Total Events</p>
            </div>
        </div>
        
        <div class="history-stat-card">
            <div class="stat-icon-circle stat-green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-details">
                <h3 class="stat-value">{{ $pastEvents->where('status', 'attended')->count() }}</h3>
                <p class="stat-name">Attended</p>
            </div>
        </div>
        
        <div class="history-stat-card">
            <div class="stat-icon-circle stat-purple">
                <i class="bi bi-graph-up"></i>
            </div>
            <div class="stat-details">
                @php
                    $total = $pastEvents->total();
                    $attended = $pastEvents->where('status', 'attended')->count();
                    $rate = $total > 0 ? round(($attended / $total) * 100) : 0;
                @endphp
                <h3 class="stat-value">{{ $rate }}%</h3>
                <p class="stat-name">Attendance Rate</p>
            </div>
        </div>
    </div>

    <!-- Event History List -->
    <div class="alumni-history-list">
        @forelse($pastEvents as $participation)
            @php
                $event = $participation->event;
            @endphp
            @if($event)
            <div class="history-event-card">
                <div class="history-event-header">
                    <div class="event-date-indicator">
                        <span class="date-day">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</span>
                        <span class="date-month">{{ \Carbon\Carbon::parse($event->event_date)->format('M Y') }}</span>
                    </div>
                    <div class="event-main-info">
                        <h3 class="event-name">{{ $event->title }}</h3>
                        <p class="event-location">
                            <i class="bi bi-geo-alt"></i> {{ $event->venue }}
                            <span class="separator">•</span>
                            <i class="bi bi-clock"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('h:i A') }}
                        </p>
                    </div>
                    <div class="event-status-indicator">
                        @if($participation->status === 'attended')
                            <span class="status-badge-history status-attended">
                                <i class="bi bi-check-circle-fill"></i> Attended
                            </span>
                        @elseif($participation->status === 'absent')
                            <span class="status-badge-history status-absent">
                                <i class="bi bi-x-circle-fill"></i> Absent
                            </span>
                        @else
                            <span class="status-badge-history status-other">
                                {{ ucfirst($participation->status) }}
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="history-event-body">
                    <div class="event-org-badge">
                        @if($event->organization)
                            <i class="bi bi-building"></i> {{ $event->organization->name }}
                        @else
                            <i class="bi bi-globe"></i> University Event
                        @endif
                    </div>
                    <p class="event-brief-desc">{{ Str::limit($event->description ?? 'No description available.', 150) }}</p>
                    
                    <div class="event-participation-details">
                        <span class="participation-info">
                            <i class="bi bi-calendar-check"></i>
                            Registered: {{ $participation->registered_at ? \Carbon\Carbon::parse($participation->registered_at)->format('M d, Y') : '-' }}
                        </span>
                        @if($participation->attended_at)
                            <span class="participation-info">
                                <i class="bi bi-clock-fill"></i>
                                Attended: {{ \Carbon\Carbon::parse($participation->attended_at)->format('M d, Y h:i A') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        @empty
            <div class="empty-state-full">
                <i class="bi bi-clock-history"></i>
                <h3>No Event History</h3>
                <p>You don't have any past events in your history yet</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($pastEvents->hasPages())
        <div class="alumni-pagination">
            {{ $pastEvents->links() }}
        </div>
    @endif
@endsection
