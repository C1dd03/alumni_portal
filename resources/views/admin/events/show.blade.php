@extends('layouts.admin')

@section('title', 'Event Details')
@section('page-title', 'Event Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Event Details</h1>
                <p class="text-muted">View and manage event information</p>
            </div>
            <div>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Events
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Event Information</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Title</th>
                            <td><strong>{{ $event->title }}</strong></td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $event->description }}</td>
                        </tr>
                        <tr>
                            <th>Organization</th>
                            <td>{{ $event->organization->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Start Date</th>
                            <td>{{ $event->start_date->format('F d, Y H:i A') }}</td>
                        </tr>
                        <tr>
                            <th>End Date</th>
                            <td>{{ $event->end_date->format('F d, Y H:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Venue</th>
                            <td>{{ $event->venue }}</td>
                        </tr>
                        <tr>
                            <th>Capacity</th>
                            <td>{{ $event->capacity ?? 'Unlimited' }}</td>
                        </tr>
                        <tr>
                            <th>Organizer Name</th>
                            <td>{{ $event->organizer_name }}</td>
                        </tr>
                        <tr>
                            <th>Organizer Contact</th>
                            <td>{{ $event->organizer_contact }}</td>
                        </tr>
                        <tr>
                            <th>Created By</th>
                            <td>{{ $event->creator->full_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($event->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($event->status === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                    @if($event->rejection_reason)
                                        <br><small class="text-muted">Reason: {{ $event->rejection_reason }}</small>
                                    @endif
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $event->created_at->format('F d, Y H:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    @if($event->status === 'pending')
                        <form action="{{ route('admin.events.approve', $event) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success btn-block" 
                                    onclick="return confirm('Approve this event?')">
                                <i class="fas fa-check"></i> Approve Event
                            </button>
                        </form>
                        <form action="{{ route('admin.events.reject', $event) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <label for="rejection_reason" class="form-label">Rejection Reason</label>
                                <textarea name="rejection_reason" id="rejection_reason" 
                                          class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger btn-block" 
                                    onclick="return confirm('Reject this event?')">
                                <i class="fas fa-times"></i> Reject Event
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary btn-block mb-2">
                        <i class="fas fa-edit"></i> Edit Event
                    </a>

                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this event?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-trash"></i> Delete Event
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

