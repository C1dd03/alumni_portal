@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Event Registrants')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1><i class="bi bi-people"></i> {{ $event->title }} - Registrants</h1>
            <p class="text-muted mb-0">View and manage event registrations</p>
        </div>
        <a href="{{ route('subadmin.events') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Events
        </a>
    </div>

    <!-- Event Info -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5>{{ $event->title }}</h5>
                    <p class="text-muted">{{ $event->description }}</p>
                    <p class="mb-0">
                        <i class="bi bi-calendar"></i> {{ $event->event_date->format('F d, Y') }} | 
                        <i class="bi bi-geo-alt"></i> {{ $event->venue }}
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <h3>{{ $event->participants->count() }}</h3>
                        <p class="text-muted mb-0">Total Registrants</p>
                        @if($event->max_participants)
                            <small class="text-muted">Max: {{ $event->max_participants }}</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registrants Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> Registered Participants</h5>
            <div>
                <span class="badge bg-success">{{ $event->participants->where('status', 'attended')->count() }} Attended</span>
                <span class="badge bg-primary">{{ $event->participants->where('status', 'registered')->count() }} Registered</span>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Batch</th>
                            <th>Registered At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($event->participants as $participant)
                            <tr>
                                <td>#{{ str_pad($participant->user->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td><strong>{{ $participant->user->full_name }}</strong></td>
                                <td>{{ $participant->user->email }}</td>
                                <td>{{ $participant->user->course ?? 'N/A' }}</td>
                                <td>{{ $participant->user->batch_year ?? 'N/A' }}</td>
                                <td>{{ $participant->registered_at?->format('M d, Y g:i A') }}</td>
                                <td>
                                    @if($participant->status === 'attended')
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Attended</span>
                                    @elseif($participant->status === 'registered')
                                        <span class="badge bg-primary"><i class="bi bi-person-check"></i> Registered</span>
                                    @elseif($participant->status === 'cancelled')
                                        <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Cancelled</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($participant->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($participant->status === 'registered')
                                        <form action="{{ route('subadmin.attendance.mark', [$event->id, $participant->id]) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Mark as Attended">
                                                <i class="bi bi-check-lg"></i> Mark Attended
                                            </button>
                                        </form>
                                    @elseif($participant->status === 'attended')
                                        <span class="text-success">
                                            <i class="bi bi-check-circle-fill"></i> Attended at {{ $participant->attended_at?->format('g:i A') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2">No registrants yet</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card mt-4">
        <div class="card-body">
            <h5><i class="bi bi-lightning"></i> Quick Actions</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('subadmin.attendance') }}" class="btn btn-primary">
                    <i class="bi bi-clipboard-check"></i> Go to Attendance Tracking
                </a>
                <a href="{{ route('subadmin.events.sponsorships', $event->id) }}" class="btn btn-outline-primary">
                    <i class="bi bi-cash-coin"></i> View Sponsorships
                </a>
            </div>
        </div>
    </div>
@endsection
