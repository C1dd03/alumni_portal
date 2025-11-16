@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'MY ALUMNI PROFILE'])

@section('title', 'Browse Events')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person-circle"></i>
        <span>Update Profile</span>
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
    <div class="dashboard-header">
        <h1>Browse Events</h1>
        <p class="text-muted mb-0">Discover and register for upcoming events</p>
    </div>

    <div class="row">
        @forelse($events as $event)
            <div class="col-md-6 mb-3">
                <div class="event-card">
                    <div class="event-date">
                        <h4>{{ $event->event_date->format('d') }}</h4>
                        <p>{{ $event->event_date->format('F Y') }}</p>
                    </div>
                    <h5>{{ $event->title }}</h5>
                    <p class="text-muted">{{ $event->venue }}</p>
                    <p>{{ Str::limit($event->description, 150) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-people"></i> {{ $event->participants()->count() }} Registered
                        </small>
                        
                        @if(auth()->user()->eventParticipations()->where('event_id', $event->id)->exists())
                            <button class="btn btn-sm btn-secondary" disabled>
                                <i class="bi bi-check-circle"></i> Registered
                            </button>
                        @else
                            <form action="{{ route('alumni.events.register', $event->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-calendar-plus"></i> Register
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">No events available at this time</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $events->links() }}
    </div>
@endsection
