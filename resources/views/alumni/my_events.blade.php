@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'MY ALUMNI PROFILE'])

@section('title', 'My Events')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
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
    <a href="{{ route('alumni.my_events') }}" class="nav-item active">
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
        <h1><i class="bi bi-calendar-check"></i> My Registered Events</h1>
        <p class="text-muted mb-0">View and manage your event registrations</p>
    </div>

    <div class="row">
        @forelse($registeredEvents as $participation)
            @php
                $event = $participation->event;
                $isPast = \Carbon\Carbon::parse($event->event_date)->isPast();
            @endphp
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $event->title }}</h5>
                            @if($isPast)
                                <span class="badge bg-secondary">Past Event</span>
                            @else
                                <span class="badge bg-success">Upcoming</span>
                            @endif
                        </div>
                        
                        <p class="text-muted mb-2">
                            <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y h:i A') }}
                        </p>
                        <p class="text-muted mb-2">
                            <i class="bi bi-geo-alt"></i> {{ $event->venue }}
                        </p>
                        
                        @if($event->organization)
                            <p class="text-muted mb-2">
                                <i class="bi bi-building"></i> {{ $event->organization->name }}
                            </p>
                        @else
                            <p class="text-muted mb-2">
                                <i class="bi bi-globe"></i> University Event
                            </p>
                        @endif
                        
                        <p class="mb-3">{{ Str::limit($event->description, 120) }}</p>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="bi bi-check-circle"></i> Registered: {{ $participation->registered_at ? \Carbon\Carbon::parse($participation->registered_at)->format('M d, Y') : '-' }}
                                </small>
                            </div>
                            @if(!$isPast)
                                <form action="{{ route('alumni.events.cancel', $event->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your registration?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-x-circle"></i> Cancel Registration
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> You haven't registered for any events yet.
                    <br>
                    <a href="{{ route('alumni.browse_events') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-calendar-event"></i> Browse Available Events
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $registeredEvents->links() }}
    </div>
@endsection
