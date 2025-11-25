@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Event Participants')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users') }}" class="nav-item">
        <i class="bi bi-people"></i>
        <span>User Accounts</span>
    </a>
    <a href="{{ route('admin.subadmins') }}" class="nav-item">
        <i class="bi bi-person-badge"></i>
        <span>Sub-Admin Management</span>
    </a>
    <a href="{{ route('admin.organizations') }}" class="nav-item">
        <i class="bi bi-building"></i>
        <span>Organization Management</span>
    </a>
    <a href="{{ route('admin.events') }}" class="nav-item active">
        <i class="bi bi-calendar-event"></i>
        <span>Event Management</span>
    </a>
    <a href="{{ route('admin.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="{{ route('admin.trash.users') }}" class="nav-item">
        <i class="bi bi-trash"></i>
        <span>Trash Management</span>
    </a>
    <a href="{{ route('admin.activity_logs') }}" class="nav-item">
        <i class="bi bi-clock-history"></i>
        <span>Activity Logs</span>
    </a>
    <a href="{{ route('admin.settings') }}" class="nav-item">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
    </a>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Event Participants</h1>
            <p class="text-muted mb-0">{{ $event->title }}</p>
        </div>
        <a href="{{ route('admin.events') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Events
        </a>
    </div>

    <!-- Event Details Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="card-title">{{ $event->title }}</h5>
                    <p class="text-muted mb-2">{{ $event->description }}</p>
                    <div class="d-flex gap-3 mt-3">
                        <div>
                            <i class="bi bi-calendar-event"></i>
                            <strong>Date:</strong> {{ $event->event_date->format('M d, Y') }}
                        </div>
                        <div>
                            <i class="bi bi-geo-alt"></i>
                            <strong>Venue:</strong> {{ $event->venue }}
                        </div>
                        <div>
                            <i class="bi bi-tag"></i>
                            <strong>Type:</strong> {{ ucfirst($event->type) }}
                        </div>
                    </div>
                    @if($event->organization)
                    <div class="mt-2">
                        <i class="bi bi-building"></i>
                        <strong>Organization:</strong> {{ $event->organization->name }}
                    </div>
                    @endif
                    @if($event->creator)
                    <div class="mt-2">
                        <i class="bi bi-person"></i>
                        <strong>Created by:</strong> {{ $event->creator->name }} ({{ ucfirst($event->creator->role) }})
                    </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        @if($event->status === 'approved')
                            <span class="badge bg-success" style="font-size: 1rem; padding: 0.5rem 1rem;">Approved</span>
                        @elseif($event->status === 'pending')
                            <span class="badge bg-warning" style="font-size: 1rem; padding: 0.5rem 1rem;">Pending</span>
                        @else
                            <span class="badge bg-secondary" style="font-size: 1rem; padding: 0.5rem 1rem;">{{ ucfirst($event->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Participant Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_registered'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Registered</p>
                <small class="text-muted">All participants</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['attended'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Attended</p>
                <small class="text-muted">Confirmed attendance</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_sponsorships'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Sponsorships</p>
                <small class="text-muted">Confirmed donations</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['total_funding'] ?? 0, 2) }}</h3>
                <p class="text-muted mb-0">Total Funding</p>
                <small class="text-muted">QR: ₱{{ number_format($stats['qr_donations'] ?? 0, 2) }}</small>
            </div>
        </div>
    </div>

    <!-- Participants List -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-people"></i> Participant List</h5>
            
            @if($event->participants->count() > 0)
            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Batch Year</th>
                            <th>Registered At</th>
                            <th>Attendance</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($event->participants as $index => $participant)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $participant->user->full_name ?? $participant->user->name }}</strong>
                            </td>
                            <td>{{ $participant->user->email }}</td>
                            <td>{{ $participant->user->course ?? 'N/A' }}</td>
                            <td>{{ $participant->user->batch_year ?? 'N/A' }}</td>
                            <td>
                                <small>{{ $participant->registered_at ? $participant->registered_at->format('M d, Y h:i A') : $participant->created_at->format('M d, Y h:i A') }}</small>
                            </td>
                            <td>
                                @if($participant->attended_at)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Attended
                                    </span>
                                    <br>
                                    <small class="text-muted">{{ $participant->attended_at->format('M d, Y h:i A') }}</small>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-clock"></i> Not Yet
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($participant->status === 'registered')
                                    <span class="badge bg-primary">Registered</span>
                                @elseif($participant->status === 'attended')
                                    <span class="badge bg-success">Attended</span>
                                @elseif($participant->status === 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($participant->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Export Options -->
            <div class="mt-4">
                <h6>Export Participant List</h6>
                <form action="{{ route('admin.reports.export') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="type" value="event_participants">
                    <input type="hidden" name="event_id" value="{{ $event->id }}">
                    <input type="hidden" name="format" value="csv">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Export as CSV
                    </button>
                </form>
            </div>
            @else
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i> No participants have registered for this event yet.
            </div>
            @endif
        </div>
    </div>

    <!-- Event Sponsorships/Donations -->
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-cash-coin"></i> Event Sponsorships & Donations</h5>
            
            @if($event->sponsorships->count() > 0)
            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Sponsor Name</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Donated At</th>
                            <th>Reference</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($event->sponsorships as $index => $sponsorship)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $sponsorship->sponsor_name }}</strong>
                                @if($sponsorship->user)
                                    <br><small class="text-muted">{{ $sponsorship->user->email }}</small>
                                @elseif($sponsorship->sponsor_email)
                                    <br><small class="text-muted">{{ $sponsorship->sponsor_email }}</small>
                                @endif
                            </td>
                            <td>
                                @if($sponsorship->type === 'qr_code')
                                    <span class="badge bg-info"><i class="bi bi-qr-code"></i> QR Code</span>
                                @elseif($sponsorship->type === 'cash')
                                    <span class="badge bg-success"><i class="bi bi-cash"></i> Cash</span>
                                @elseif($sponsorship->type === 'in_kind')
                                    <span class="badge bg-warning"><i class="bi bi-gift"></i> In-Kind</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($sponsorship->type) }}</span>
                                @endif
                            </td>
                            <td><strong>₱{{ number_format($sponsorship->amount, 2) }}</strong></td>
                            <td>
                                @if($sponsorship->status === 'confirmed')
                                    <span class="badge bg-success">Confirmed</span>
                                @elseif($sponsorship->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>
                            <td>
                                @if($sponsorship->donated_at)
                                    <small>{{ $sponsorship->donated_at->format('M d, Y h:i A') }}</small>
                                @else
                                    <small class="text-muted">N/A</small>
                                @endif
                            </td>
                            <td>
                                @if($sponsorship->reference_number)
                                    <small>{{ $sponsorship->reference_number }}</small>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <td colspan="3" class="text-end"><strong>Total Confirmed:</strong></td>
                            <td><strong>₱{{ number_format($event->sponsorships()->where('status', 'confirmed')->sum('amount'), 2) }}</strong></td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @else
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i> No sponsorships or donations recorded for this event yet.
            </div>
            @endif
        </div>
    </div>

    <!-- Event Summary Report -->
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-bar-chart"></i> Event Summary Report</h5>
            <div class="row mt-3">
                <div class="col-md-6">
                    <h6>Registration Statistics</h6>
                    <ul class="list-unstyled">
                        <li><strong>Total Capacity:</strong> {{ $event->max_participants ?? 'Unlimited' }}</li>
                        <li><strong>Total Registered:</strong> {{ $stats['total_registered'] }}</li>
                        <li><strong>Attendance Rate:</strong> 
                            {{ $stats['total_registered'] > 0 ? round(($stats['attended'] / $stats['total_registered']) * 100, 2) : 0 }}%
                        </li>
                        <li><strong>No-Show Rate:</strong> 
                            {{ $stats['total_registered'] > 0 ? round(($stats['pending'] / $stats['total_registered']) * 100, 2) : 0 }}%
                        </li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Event Timeline</h6>
                    <ul class="list-unstyled">
                        <li><strong>Created:</strong> {{ $event->created_at->format('M d, Y h:i A') }}</li>
                        <li><strong>Event Date:</strong> {{ $event->event_date->format('M d, Y') }}</li>
                        @if($event->event_end_date)
                        <li><strong>End Date:</strong> {{ $event->event_end_date->format('M d, Y') }}</li>
                        @endif
                        <li><strong>Status:</strong> {{ ucfirst($event->status) }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
