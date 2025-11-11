@extends('layouts.admin')

@section('title', 'Rejected Events')
@section('page-title', 'Rejected Events')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Rejected Events</h1>
                    <p class="text-muted">View all rejected events</p>
                </div>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to All Events
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Rejected Events ({{ $events->total() }} total)</h6>
        </div>
        <div class="card-body">
            @if($events->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Organization</th>
                                <th>Start Date</th>
                                <th>Venue</th>
                                <th>Created By</th>
                                <th>Rejection Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                                <tr>
                                    <td>
                                        <strong>{{ $event->title }}</strong>
                                    </td>
                                    <td>{{ $event->organization->name ?? 'N/A' }}</td>
                                    <td>{{ $event->start_date->format('M d, Y H:i') }}</td>
                                    <td>{{ $event->venue }}</td>
                                    <td>{{ $event->creator->full_name ?? 'N/A' }}</td>
                                    <td>
                                        <small class="text-muted">{{ $event->rejection_reason ?? 'No reason provided' }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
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
                    <i class="fas fa-calendar-times fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">No rejected events found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

