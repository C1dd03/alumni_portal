@extends('layouts.admin')

@section('title', 'Event Participation Report')
@section('page-title', 'Event Participation Report')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Event Participation Report</h1>
                <p class="text-muted">View event registration statistics</p>
            </div>
            <div>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Reports
                </a>
                <a href="{{ route('admin.reports.event-participation', ['export' => 'csv']) }}" class="btn btn-success">
                    <i class="fas fa-download"></i> Export CSV
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Events</h5>
                    <h2>{{ $summary['total_events'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Registrations</h5>
                    <h2>{{ $summary['total_registrations'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Upcoming Events</h5>
                    <h2>{{ $summary['upcoming_events'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h5 class="card-title">Past Events</h5>
                    <h2>{{ $summary['past_events'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Event Participation Details</h6>
        </div>
        <div class="card-body">
            @if($events->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Event Title</th>
                                <th>Start Date</th>
                                <th>Venue</th>
                                <th>Registrations</th>
                                <th>Capacity</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                                <tr>
                                    <td><strong>{{ $event->title }}</strong></td>
                                    <td>{{ $event->start_date->format('M d, Y H:i') }}</td>
                                    <td>{{ $event->venue }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $event->registrations_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        @if($event->capacity)
                                            {{ $event->registrations_count ?? 0 }} / {{ $event->capacity }}
                                        @else
                                            <span class="text-muted">Unlimited</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($event->start_date > now())
                                            <span class="badge bg-success">Upcoming</span>
                                        @else
                                            <span class="badge bg-secondary">Past</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $events->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-check fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">No event data available.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

