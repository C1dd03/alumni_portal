@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'ALUMNI PORTAL'])

@section('title', 'Browse Events')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-house-door"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person"></i>
        <span>My Profile</span>
    </a>
    <a href="{{ route('alumni.browse_events') }}" class="nav-item active">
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
    <!-- Page Header -->
    <div class="alumni-page-header">
        <div class="page-header-content">
            <h1 class="page-title">
                <i class="bi bi-calendar-event"></i>
                Browse Events
            </h1>
            <p class="page-subtitle">Discover and register for upcoming university and organization events</p>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('alumni.browse_events') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="type" class="form-label">Event Type</label>
            <select id="type" name="type" class="form-select">
                <option value="">All Types</option>
                <option value="university" {{ request('type') == 'university' ? 'selected' : '' }}>University</option>
                <option value="organization" {{ request('type') == 'organization' ? 'selected' : '' }}>Organization</option>
            </select>
        </div>
        <div class="col-md-4">
            <label for="organization_id" class="form-label">Organization</label>
            <select id="organization_id" name="organization_id" class="form-select">
                <option value="">All Organizations</option>
                @foreach(($organizations ?? []) as $org)
                    <option value="{{ $org->id }}" {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                        {{ $org->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <!-- Events Grid -->
    <div class="alumni-events-grid">
        @forelse($events as $event)
            <div class="alumni-event-card">
                <div class="event-card-header">
                    <div class="event-date-box">
                        <span class="event-date-day">{{ $event->event_date->format('d') }}</span>
                        <span class="event-date-month">{{ $event->event_date->format('M') }}</span>
                    </div>
                    @if($event->organization)
                        <span class="event-type-badge badge-org">{{ $event->organization->name }}</span>
                    @else
                        <span class="event-type-badge badge-university">University</span>
                    @endif
                </div>
                
                <div class="event-card-body">
                    <h3 class="event-card-title">{{ $event->title }}</h3>
                    <p class="event-card-venue">
                        <i class="bi bi-geo-alt"></i> {{ $event->venue }}
                    </p>
                    <p class="event-card-description">{{ Str::limit($event->description, 120) }}</p>
                    
                    <div class="event-card-meta">
                        <span class="event-participants">
                            <i class="bi bi-people"></i> {{ $event->participants()->count() }} registered
                        </span>
                        <span class="event-time">
                            <i class="bi bi-clock"></i> {{ $event->event_date->format('h:i A') }}
                        </span>
                    </div>
                </div>
                
                <div class="event-card-footer">
                    @if(Auth::user()->eventParticipations()->where('event_id', $event->id)->exists())
                        <button class="btn-event-registered" disabled>
                            <i class="bi bi-check-circle-fill"></i> Already Registered
                        </button>
                    @else
                        <form action="{{ route('alumni.events.register', $event->id) }}" method="POST" class="w-100">
                            @csrf
                            <button type="submit" class="btn-event-register">
                                <i class="bi bi-calendar-plus"></i> Register Now
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state-full">
                <i class="bi bi-calendar-x"></i>
                <h3>No Events Available</h3>
                <p>There are no upcoming events at this time. Check back later!</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($events->hasPages())
        <div class="alumni-pagination">
            {{ $events->links() }}
        </div>
    @endif
@endsection
