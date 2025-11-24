@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Event Management')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Event Creation & Publication</h1>
            <p class="text-muted mb-0">Create organization-level events with venue, date, time, and target member settings</p>
        </div>
        <button class="btn btn-cta" data-bs-toggle="modal" data-bs-target="#createEventModal">
            <i class="bi bi-plus-circle"></i> Create New Event
        </button>
    </div>

    <div class="row">
        @forelse($events as $event)
            <div class="col-md-6 mb-3">
                <div class="event-card">
                    <div class="event-header">
                        <div>
                            <h5 class="event-title">{{ $event->title }}</h5>
                            @if($event->status === 'approved')
                                <span class="event-status active">Active</span>
                            @elseif($event->status === 'pending')
                                <span class="event-status pending">Pending</span>
                            @elseif($event->status === 'completed')
                                <span class="event-status inactive">Completed</span>
                            @endif
                        </div>
                        <span class="event-date">{{ $event->event_date->format('F j, Y') }}</span>
                    </div>
                    <p class="text-muted"><i class="bi bi-geo-alt"></i> {{ $event->venue }}</p>
                    <p>{{ Str::limit($event->description, 100) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <small class="text-muted">
                                <i class="bi bi-people"></i> <strong>{{ $event->participants()->count() }}</strong> Registrants
                            </small>
                            @if($event->gcash_qr_code)
                                <br><small class="text-success"><i class="bi bi-qr-code"></i> QR Code Uploaded</small>
                            @endif
                        </div>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('subadmin.events.registrants', $event->id) }}" class="btn btn-outline-primary" title="View Registrants">
                                <i class="bi bi-people"></i>
                            </a>
                            <a href="{{ route('subadmin.events.sponsorships', $event->id) }}" class="btn btn-outline-success" title="View Sponsorships">
                                <i class="bi bi-cash-coin"></i>
                            </a>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#updateOrgQrModal{{ $event->id }}" title="Update GCash QR">
                                <i class="bi bi-qr-code"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Organization Event QR Modal -->
            <div class="modal fade" id="updateOrgQrModal{{ $event->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Update GCash QR Code</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('subadmin.events.update_qr', $event->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="bi bi-qr-code"></i> New GCash QR Code
                                    </label>
                                    <input type="file" class="form-control" name="gcash_qr_code" accept="image/*" required>
                                    <small class="text-muted">Upload a new QR code to replace the existing one for this organization event.</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update QR Code</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">No events created yet</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $events->links() }}
    </div>

    <!-- Create Event Modal -->
    <div class="modal fade" id="createEventModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-calendar-plus"></i> Create Organization Event</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('subadmin.events.create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Event Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="event_date" class="form-label">Event Date *</label>
                                <input type="datetime-local" class="form-control" id="event_date" name="event_date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="event_end_date" class="form-label">End Date (Optional)</label>
                                <input type="datetime-local" class="form-control" id="event_end_date" name="event_end_date">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="venue" class="form-label">Venue *</label>
                                <input type="text" class="form-control" id="venue" name="venue" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="event_time" class="form-label">Time (HH:MM)</label>
                                <input type="time" class="form-control" id="event_time" name="event_time" placeholder="e.g., 09:00">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="target_audience" class="form-label">Target Audience</label>
                                <input type="text" class="form-control" id="target_audience" name="target_audience" placeholder="e.g., all members, cs students">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="max_participants" class="form-label">Max Participants</label>
                                <input type="number" class="form-control" id="max_participants" name="max_participants" min="1" placeholder="Leave blank for unlimited">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="gcash_qr_code" class="form-label">
                                <i class="bi bi-qr-code"></i> GCash QR Code (for Donations/Sponsorships)
                            </label>
                            <input type="file" class="form-control" id="gcash_qr_code" name="gcash_qr_code" accept="image/*">
                            <small class="text-muted">Upload a GCash QR code to allow alumni to donate/sponsor this event</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Create Event
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
