@extends('layouts.dashboard')

@section('title', 'University Event Proposals')

@php
    $sidebarIcon = 'bi-calendar-plus';
    $sidebarTitle = 'University Events';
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
    <a href="{{ route('subadmin.university_events') }}" class="active">
        <i class="bi bi-calendar-plus"></i>
        <span>University Events</span>
    </a>
    <a href="{{ route('subadmin.attendance') }}">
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
        <h1><i class="bi bi-calendar-plus"></i> University Event Proposals</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#submitProposalModal">
            <i class="bi bi-plus-circle"></i> Submit Proposal
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> University-wide events require admin approval before they become active.
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Event Title</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proposals as $proposal)
                    <tr>
                        <td>
                            <strong>{{ $proposal->title }}</strong>
                            @if($proposal->target_audience)
                                <br><small class="text-muted">{{ $proposal->target_audience }}</small>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($proposal->event_date)->format('M d, Y h:i A') }}</td>
                        <td>{{ $proposal->venue }}</td>
                        <td>
                            @if($proposal->status === 'pending')
                                <span class="status-badge pending">Pending Review</span>
                            @elseif($proposal->status === 'approved')
                                <span class="status-badge active">Approved</span>
                            @elseif($proposal->status === 'rejected')
                                <span class="status-badge inactive">Rejected</span>
                            @else
                                <span class="status-badge">{{ ucfirst($proposal->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $proposal->created_at->format('M d, Y') }}</td>
                        <td>
                            <button class="btn-action btn-view" data-bs-toggle="modal" data-bs-target="#viewProposalModal{{ $proposal->id }}" title="View Details">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- View Proposal Modal -->
                    <div class="modal fade" id="viewProposalModal{{ $proposal->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Event Proposal Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <p><strong>Title:</strong> {{ $proposal->title }}</p>
                                            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($proposal->event_date)->format('F d, Y h:i A') }}</p>
                                            <p><strong>Venue:</strong> {{ $proposal->venue }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Target Audience:</strong> {{ $proposal->target_audience ?? 'All Alumni' }}</p>
                                            <p><strong>Status:</strong> 
                                                @if($proposal->status === 'pending')
                                                    <span class="badge bg-warning">Pending Review</span>
                                                @elseif($proposal->status === 'approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($proposal->status === 'rejected')
                                                    <span class="badge bg-danger">Rejected</span>
                                                @endif
                                            </p>
                                            <p><strong>Submitted:</strong> {{ $proposal->created_at->format('F d, Y h:i A') }}</p>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <p><strong>Description:</strong></p>
                                        <p>{{ $proposal->description ?? 'No description provided.' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No university event proposals submitted yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $proposals->links() }}
    </div>

    <!-- Submit Proposal Modal -->
    <div class="modal fade" id="submitProposalModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Submit University Event Proposal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('subadmin.university_events.submit') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> University-wide events must be reviewed and approved by the admin before they become active.
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Event Title *</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Event Date & Time *</label>
                                <input type="datetime-local" class="form-control" name="event_date" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Venue *</label>
                                <input type="text" class="form-control" name="venue" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Target Audience</label>
                            <input type="text" class="form-control" name="target_audience" placeholder="e.g., All Alumni, Batch 2020, Computer Science">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit for Approval</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
