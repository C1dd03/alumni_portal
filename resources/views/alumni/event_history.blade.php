@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'MY ALUMNI PROFILE'])

@section('title', 'Event History')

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
    <a href="{{ route('alumni.my_events') }}" class="nav-item">
        <i class="bi bi-calendar-check"></i>
        <span>My Events</span>
    </a>
    <a href="{{ route('alumni.event_history') }}" class="nav-item active">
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
        <h1><i class="bi bi-clock-history"></i> My Event History</h1>
        <p class="text-muted mb-0">View your past event participation and attendance record</p>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4">
                    <h3>{{ $pastEvents->total() }}</h3>
                    <p class="text-muted mb-0">Total Events</p>
                </div>
                <div class="col-md-4">
                    <h3>{{ $pastEvents->where('status', 'attended')->count() }}</h3>
                    <p class="text-muted mb-0">Attended</p>
                </div>
                <div class="col-md-4">
                    @php
                        $total = $pastEvents->total();
                        $attended = $pastEvents->where('status', 'attended')->count();
                        $rate = $total > 0 ? round(($attended / $total) * 100) : 0;
                    @endphp
                    <h3>{{ $rate }}%</h3>
                    <p class="text-muted mb-0">Attendance Rate</p>
                </div>
            </div>
        </div>
    </div>

    <div class="user-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Event Title</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Organization</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pastEvents as $participation)
                    @php
                        $event = $participation->event;
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $event->title }}</strong>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y h:i A') }}</td>
                        <td>{{ $event->venue }}</td>
                        <td>
                            @if($event->organization)
                                <span class="badge bg-info">{{ $event->organization->name }}</span>
                            @else
                                <span class="badge bg-primary">University</span>
                            @endif
                        </td>
                        <td>
                            @if($participation->status === 'attended')
                                <span class="status-badge active">
                                    <i class="bi bi-check-circle"></i> Attended
                                </span>
                            @elseif($participation->status === 'absent')
                                <span class="status-badge inactive">
                                    <i class="bi bi-x-circle"></i> Absent
                                </span>
                            @else
                                <span class="status-badge">{{ ucfirst($participation->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn-action btn-view" data-bs-toggle="modal" data-bs-target="#eventModal{{ $event->id }}" title="View Details">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Event Details Modal -->
                    <div class="modal fade" id="eventModal{{ $event->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">{{ $event->title }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y h:i A') }}</p>
                                    <p><strong>Venue:</strong> {{ $event->venue }}</p>
                                    <p><strong>Organization:</strong> 
                                        @if($event->organization)
                                            {{ $event->organization->name }}
                                        @else
                                            University Event
                                        @endif
                                    </p>
                                    <p><strong>Description:</strong></p>
                                    <p>{{ $event->description ?? 'No description available.' }}</p>
                                    <hr>
                                    <p><strong>Your Participation:</strong></p>
                                    <p>Registered: {{ $participation->registered_at ? \Carbon\Carbon::parse($participation->registered_at)->format('F d, Y h:i A') : '-' }}</p>
                                    <p>Status: 
                                        @if($participation->status === 'attended')
                                            <span class="badge bg-success">Attended</span>
                                        @elseif($participation->status === 'absent')
                                            <span class="badge bg-danger">Absent</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($participation->status) }}</span>
                                        @endif
                                    </p>
                                    @if($participation->attended_at)
                                        <p>Attended at: {{ \Carbon\Carbon::parse($participation->attended_at)->format('F d, Y h:i A') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No past events found in your history</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-4">
            {{ $pastEvents->links() }}
        </div>
    </div>
@endsection
