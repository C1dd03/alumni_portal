@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'SYSTEM ADMIN'])

@section('title', 'Sponsorship Details')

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
    <a href="{{ route('admin.events') }}" class="nav-item">
        <i class="bi bi-calendar-event"></i>
        <span>Event Management</span>
    </a>
    <a href="{{ route('admin.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('admin.sponsorships') }}" class="nav-item active">
        <i class="bi bi-gift"></i>
        <span>Sponsorships</span>
    </a>
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="{{ route('admin.trash.users') }}" class="nav-item">
        <i class="bi bi-trash"></i>
        <span>Trash Management</span>
    </a>
    <a href="{{ route('admin.organization_reports') }}" class="nav-item">
        <i class="bi bi-bar-chart"></i>
        <span>Organization Reports</span>
    </a>
    <a href="{{ route('admin.analytics') }}" class="nav-item">
        <i class="bi bi-graph-up"></i>
        <span>Analytics</span>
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
            <h1><i class="bi bi-gift"></i> Sponsorship Details</h1>
            <p class="text-muted mb-0">Complete information about this sponsorship</p>
        </div>
        <a href="{{ route('admin.sponsorships') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Sponsorships
        </a>
    </div>

    <!-- Status Badge -->
    <div class="mb-4">
        @if($sponsorship->status === 'confirmed')
            <span class="badge bg-success" style="font-size: 1.1rem; padding: 0.5rem 1rem;">
                <i class="bi bi-check-circle"></i> CONFIRMED
            </span>
        @elseif($sponsorship->status === 'pending')
            <span class="badge bg-warning" style="font-size: 1.1rem; padding: 0.5rem 1rem;">
                <i class="bi bi-clock"></i> PENDING REVIEW
            </span>
        @elseif($sponsorship->status === 'rejected')
            <span class="badge bg-danger" style="font-size: 1.1rem; padding: 0.5rem 1rem;">
                <i class="bi bi-x-circle"></i> REJECTED
            </span>
        @else
            <span class="badge bg-secondary" style="font-size: 1.1rem; padding: 0.5rem 1rem;">
                {{ strtoupper($sponsorship->status) }}
            </span>
        @endif
    </div>

    <div class="row">
        <!-- Main Information -->
        <div class="col-md-8">
            <!-- Sponsorship Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Sponsorship Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Sponsorship ID</label>
                            <p class="fw-bold">#{{ str_pad($sponsorship->id, 4, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Amount</label>
                            <p class="fw-bold text-success" style="font-size: 1.5rem;">₱{{ number_format($sponsorship->amount, 2) }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Type</label>
                            <p>
                                @if($sponsorship->type === 'qr_code')
                                    <span class="badge bg-info"><i class="bi bi-qr-code"></i> QR Code / GCash</span>
                                @elseif($sponsorship->type === 'cash')
                                    <span class="badge bg-success"><i class="bi bi-cash"></i> Cash</span>
                                @elseif($sponsorship->type === 'in_kind')
                                    <span class="badge bg-warning"><i class="bi bi-gift"></i> In-Kind</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($sponsorship->type) }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Date Submitted</label>
                            <p>{{ $sponsorship->donated_at?->format('F d, Y g:i A') ?? $sponsorship->created_at->format('F d, Y g:i A') }}</p>
                        </div>
                    </div>
                    @if($sponsorship->notes)
                        <div class="mb-3">
                            <label class="text-muted">Message/Notes</label>
                            <div class="alert alert-light">
                                {{ $sponsorship->notes }}
                            </div>
                        </div>
                    @endif
                    @if($sponsorship->reference_number)
                        <div class="mb-3">
                            <label class="text-muted">Reference Number</label>
                            <p><code>{{ $sponsorship->reference_number }}</code></p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Event Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Event Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="text-muted">Event Title</label>
                            <p class="fw-bold">
                                <a href="{{ route('admin.events.participants', $sponsorship->event_id) }}" class="text-decoration-none">
                                    {{ $sponsorship->event->title }}
                                </a>
                            </p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Event Date</label>
                            <p>{{ $sponsorship->event->event_date->format('F d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Venue</label>
                            <p>{{ $sponsorship->event->venue }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="text-muted">Organization</label>
                            <p>
                                @if($sponsorship->event->organization)
                                    <a href="{{ route('admin.organizations') }}" class="text-decoration-none">
                                        {{ $sponsorship->event->organization->name }}
                                    </a>
                                @else
                                    <span class="badge bg-primary">University Event</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sponsor Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person"></i> Sponsor Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Name</label>
                            <p class="fw-bold">{{ $sponsorship->sponsor_name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Email</label>
                            <p>{{ $sponsorship->sponsor_email ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted">Phone</label>
                            <p>{{ $sponsorship->sponsor_phone ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">User Account</label>
                            <p>
                                @if($sponsorship->user)
                                    <a href="{{ route('admin.users.activity', $sponsorship->user_id) }}" class="text-decoration-none">
                                        View User Profile
                                    </a>
                                @else
                                    <span class="text-muted">Not linked</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review Information -->
            @if($sponsorship->reviewed_at)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Review Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted">Reviewed By</label>
                                <p class="fw-bold">{{ $sponsorship->reviewer->full_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted">Reviewed At</label>
                                <p>{{ $sponsorship->reviewed_at->format('F d, Y g:i A') }}</p>
                            </div>
                        </div>
                        @if($sponsorship->review_notes)
                            <div>
                                <label class="text-muted">Review Notes</label>
                                <div class="alert {{ $sponsorship->status === 'rejected' ? 'alert-danger' : 'alert-info' }}">
                                    {{ $sponsorship->review_notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Proof of Payment -->
            @if($sponsorship->proof_of_payment)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-image"></i> Proof of Payment</h5>
                    </div>
                    <div class="card-body text-center">
                        <img src="{{ asset('storage/' . $sponsorship->proof_of_payment) }}" 
                             alt="Proof of Payment" 
                             class="img-fluid rounded mb-3" 
                             style="max-height: 400px; cursor: pointer;"
                             data-bs-toggle="modal" 
                             data-bs-target="#proofModal">
                        <p class="text-muted small">Click to view full size</p>
                    </div>
                </div>
            @else
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-image"></i> Proof of Payment</h5>
                    </div>
                    <div class="card-body text-center">
                        <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-2">No proof of payment uploaded</p>
                    </div>
                </div>
            @endif

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.events.participants', $sponsorship->event_id) }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-calendar-event"></i> View Event Details
                    </a>
                    @if($sponsorship->event->organization)
                        <a href="{{ route('admin.organization_reports.detail', $sponsorship->event->organization_id) }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-building"></i> View Organization
                        </a>
                    @endif
                    @if($sponsorship->user)
                        <a href="{{ route('admin.users.activity', $sponsorship->user_id) }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-person"></i> View Sponsor Activity
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Proof Modal -->
    @if($sponsorship->proof_of_payment)
        <div class="modal fade" id="proofModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Proof of Payment - Full View</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset('storage/' . $sponsorship->proof_of_payment) }}" 
                             alt="Proof of Payment" 
                             class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
