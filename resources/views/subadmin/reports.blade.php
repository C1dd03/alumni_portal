@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Organization Reports')

@section('sidebar')
    <a href="{{ route('subadmin.dashboard') }}" class="nav-item">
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
    <a href="{{ route('subadmin.reports') }}" class="nav-item active">
        <i class="bi bi-file-earmark-text"></i>
        <span>Reporting & Analytics</span>
    </a>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <div class="dashboard-header">
        <h1><i class="bi bi-graph-up"></i> Organization Reports & Analytics</h1>
        <p class="text-muted mb-0">View detailed analytics and export reports for your organization</p>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
                    <h3 class="mt-2">{{ $organization->members->count() }}</h3>
                    <p class="text-muted mb-0">Total Members</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-event text-success" style="font-size: 2rem;"></i>
                    <h3 class="mt-2">{{ $organization->events->count() }}</h3>
                    <p class="text-muted mb-0">Total Events</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-check text-info" style="font-size: 2rem;"></i>
                    <h3 class="mt-2">{{ $organization->events()->where('event_date', '>', now())->count() }}</h3>
                    <p class="text-muted mb-0">Upcoming Events</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-megaphone text-warning" style="font-size: 2rem;"></i>
                    <h3 class="mt-2">{{ $organization->announcements->count() }}</h3>
                    <p class="text-muted mb-0">Announcements</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Attendance Report -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Event Attendance Summary</h5>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Registered</th>
                            <th>Attended</th>
                            <th>Attendance Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($organization->events()->latest()->take(10)->get() as $event)
                            @php
                                $registered = $event->participants->count();
                                $attended = $event->participants->where('status', 'attended')->count();
                                $rate = $registered > 0 ? round(($attended / $registered) * 100) : 0;
                            @endphp
                            <tr>
                                <td>{{ $event->title }}</td>
                                <td>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</td>
                                <td>{{ $registered }}</td>
                                <td>{{ $attended }}</td>
                                <td>
                                    @php 
                                        $progressClass = $rate >= 75 ? 'bg-success' : ($rate >= 50 ? 'bg-warning' : 'bg-danger');
                                    @endphp
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar {{ $progressClass }}" 
                                             role="progressbar" 
                                             style="width: {{ $rate }}%;" 
                                             aria-valuenow="{{ $rate }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            {{ $rate }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No events data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Member Engagement Report -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-person-check"></i> Top Engaged Members</h5>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Member Name</th>
                            <th>Email</th>
                            <th>Events Registered</th>
                            <th>Events Attended</th>
                            <th>Engagement Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $members = $organization->members()
                                ->with(['eventParticipations' => function($query) use ($organization) {
                                    $query->whereHas('event', function($q) use ($organization) {
                                        $q->where('organization_id', $organization->id);
                                    });
                                }])
                                ->get()
                                ->sortByDesc(function($member) {
                                    return $member->eventParticipations->count();
                                })
                                ->take(10);
                        @endphp
                        @forelse($members as $member)
                            @php
                                $registered = $member->eventParticipations->count();
                                $attended = $member->eventParticipations->where('status', 'attended')->count();
                                $score = $registered > 0 ? round(($attended / $registered) * 100) : 0;
                            @endphp
                            <tr>
                                <td>{{ $member->full_name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $registered }}</td>
                                <td>{{ $attended }}</td>
                                <td>
                                    <span class="badge {{ $score >= 75 ? 'bg-success' : ($score >= 50 ? 'bg-warning' : 'bg-secondary') }}">
                                        {{ $score }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No member engagement data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Export Options -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-download"></i> Export Reports</h5>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">Download reports in various formats for further analysis.</p>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary" disabled>
                    <i class="bi bi-file-earmark-pdf"></i> Export as PDF
                </button>
                <button type="button" class="btn btn-outline-success" disabled>
                    <i class="bi bi-file-earmark-excel"></i> Export as Excel
                </button>
                <button type="button" class="btn btn-outline-info" disabled>
                    <i class="bi bi-file-earmark-text"></i> Export as CSV
                </button>
            </div>
            <p class="text-muted mt-2 mb-0"><small><i class="bi bi-info-circle"></i> Export functionality coming soon.</small></p>
        </div>
    </div>
@endsection
