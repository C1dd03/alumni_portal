@extends('layouts.dashboard')

@section('title', 'Attendance Tracking')

@php
    $sidebarIcon = 'bi-clipboard-check';
    $sidebarTitle = 'Attendance';
@endphp

@section('sidebar')
    <a href="{{ route('subadmin.dashboard') }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('subadmin.profile') }}">
        <i class="bi bi-building"></i>
        <span>Organization Profile</span>
    </a>
    <a href="{{ route('subadmin.members') }}">
        <i class="bi bi-people"></i>
        <span>Members</span>
    </a>
    <a href="{{ route('subadmin.events') }}">
        <i class="bi bi-calendar-event"></i>
        <span>Events</span>
    </a>
    <a href="{{ route('subadmin.university_events') }}">
        <i class="bi bi-calendar-plus"></i>
        <span>University Events</span>
    </a>
    <a href="{{ route('subadmin.attendance') }}" class="active">
        <i class="bi bi-clipboard-check"></i>
        <span>Attendance</span>
    </a>
    <a href="{{ route('subadmin.announcements') }}">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('subadmin.reports') }}">
        <i class="bi bi-graph-up"></i>
        <span>Reports</span>
    </a>
@endsection

@section('content')
    <div class="main-header">
        <h1><i class="bi bi-clipboard-check"></i> Event Attendance Tracking</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @forelse($events as $event)
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">{{ $event->title }}</h5>
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y h:i A') }} | {{ $event->venue }}
                        </small>
                    </div>
                    <div>
                        @php
                            $totalParticipants = $event->participants->count();
                            $attended = $event->participants->where('status', 'attended')->count();
                            $percentage = $totalParticipants > 0 ? round(($attended / $totalParticipants) * 100) : 0;
                        @endphp
                        <span class="badge bg-primary">{{ $attended }}/{{ $totalParticipants }} Attended ({{ $percentage }}%)</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($event->participants->count() > 0)
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Participant Name</th>
                                    <th>Email</th>
                                    <th>Registered At</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($event->participants as $participant)
                                    <tr>
                                        <td>
                                            <strong>{{ $participant->user->full_name }}</strong>
                                        </td>
                                        <td>{{ $participant->user->email }}</td>
                                        <td>{{ $participant->registered_at ? \Carbon\Carbon::parse($participant->registered_at)->format('M d, Y h:i A') : '-' }}</td>
                                        <td>
                                            @if($participant->status === 'attended')
                                                <span class="status-badge active">
                                                    <i class="bi bi-check-circle"></i> Attended
                                                </span>
                                            @elseif($participant->status === 'registered')
                                                <span class="status-badge pending">Registered</span>
                                            @elseif($participant->status === 'absent')
                                                <span class="status-badge inactive">Absent</span>
                                            @else
                                                <span class="status-badge">{{ ucfirst($participant->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($participant->status !== 'attended')
                                                <form action="{{ route('subadmin.attendance.mark', [$event->id, $participant->id]) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Mark this participant as attended?')">
                                                        <i class="bi bi-check2-circle"></i> Mark Attended
                                                    </button>
                                                </form>
                                            @else
                                                <small class="text-muted">
                                                    Marked at {{ $participant->attended_at ? \Carbon\Carbon::parse($participant->attended_at)->format('M d, h:i A') : '-' }}
                                                </small>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No participants registered for this event yet.</p>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> No events found. Create events to start tracking attendance.
        </div>
    @endforelse

    <div class="pagination-wrapper">
        {{ $events->links() }}
    </div>
@endsection
