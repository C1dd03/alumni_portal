@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Event Sponsorships')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1><i class="bi bi-calendar-event"></i> {{ $event->title }} - Sponsorships</h1>
            <p class="text-muted mb-0">Track donations and sponsorships for this specific event</p>
        </div>
        <a href="{{ route('subadmin.sponsorships') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to All Sponsorships
        </a>
    </div>

    <!-- Event Info Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5>{{ $event->title }}</h5>
                    <p class="text-muted mb-2">{{ $event->description }}</p>
                    <p class="mb-0">
                        <i class="bi bi-calendar"></i> {{ $event->event_date->format('F d, Y') }} | 
                        <i class="bi bi-geo-alt"></i> {{ $event->venue }}
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    @if($event->gcash_qr_code)
                        <img src="{{ asset('storage/' . $event->gcash_qr_code) }}" alt="GCash QR" class="img-thumbnail" style="max-width: 150px;">
                        <p class="text-muted small mt-2">GCash QR Code</p>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> No GCash QR uploaded
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['total_amount'] ?? 0, 2) }}</h3>
                <p class="text-muted mb-0">Total Confirmed</p>
                <small class="text-muted">For this event</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_sponsors'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Sponsors</p>
                <small class="text-muted">Confirmed</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['qr_donations'] ?? 0, 2) }}</h3>
                <p class="text-muted mb-0">QR Donations</p>
                <small class="text-muted">Online</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['cash_donations'] ?? 0, 2) }}</h3>
                <p class="text-muted mb-0">Cash Donations</p>
                <small class="text-muted">Physical</small>
            </div>
        </div>
    </div>

    <!-- Pending Alert -->
    @if(($stats['pending_amount'] ?? 0) > 0)
        <div class="alert alert-warning">
            <i class="bi bi-clock"></i> <strong>₱{{ number_format($stats['pending_amount'], 2) }}</strong> in pending donations awaiting confirmation.
        </div>
    @endif

    <!-- Sponsorships List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> Sponsorships for this Event</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sponsor</th>
                            <th>Contact</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Reference</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($event->sponsorships as $sponsorship)
                            <tr>
                                <td>#{{ str_pad($sponsorship->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    @if($sponsorship->sponsor_name)
                                        <strong>{{ $sponsorship->sponsor_name }}</strong>
                                    @elseif($sponsorship->user)
                                        <strong>{{ $sponsorship->user->full_name }}</strong>
                                    @else
                                        <em class="text-muted">Anonymous</em>
                                    @endif
                                </td>
                                <td>
                                    @if($sponsorship->sponsor_email)
                                        <small>{{ $sponsorship->sponsor_email }}</small><br>
                                    @endif
                                    @if($sponsorship->sponsor_phone)
                                        <small>{{ $sponsorship->sponsor_phone }}</small>
                                    @endif
                                </td>
                                <td><strong class="text-success">₱{{ number_format($sponsorship->amount, 2) }}</strong></td>
                                <td>
                                    @if($sponsorship->type === 'qr_code')
                                        <span class="badge bg-info"><i class="bi bi-qr-code"></i> QR</span>
                                    @elseif($sponsorship->type === 'cash')
                                        <span class="badge bg-success"><i class="bi bi-cash"></i> Cash</span>
                                    @elseif($sponsorship->type === 'in_kind')
                                        <span class="badge bg-warning"><i class="bi bi-gift"></i> In-Kind</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($sponsorship->type) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sponsorship->reference_number)
                                        <code>{{ $sponsorship->reference_number }}</code>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $sponsorship->donated_at?->format('M d, Y g:i A') ?? 'N/A' }}</td>
                                <td>
                                    @if($sponsorship->status === 'confirmed')
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Confirmed</span>
                                    @elseif($sponsorship->status === 'pending')
                                        <span class="badge bg-warning"><i class="bi bi-clock"></i> Pending</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucfirst($sponsorship->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sponsorship->status === 'pending')
                                        <div class="btn-group btn-group-sm">
                                            <form action="{{ route('subadmin.sponsorships.confirm', $sponsorship->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success" title="Confirm">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('subadmin.sponsorships.cancel', $sponsorship->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger" title="Cancel" onclick="return confirm('Cancel this sponsorship?')">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2">No sponsorships for this event yet</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($sponsorship->notes ?? false)
                <div class="mt-3">
                    <h6>Notes:</h6>
                    <p class="text-muted">{{ $sponsorship->notes }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Export Options -->
    <div class="card mt-4">
        <div class="card-body">
            <h5><i class="bi bi-download"></i> Export Sponsorship Report</h5>
            <p class="text-muted">Download a detailed report of all sponsorships for this event.</p>
            <form action="{{ route('subadmin.reports.export') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="type" value="sponsorships">
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <button type="submit" name="format" value="csv" class="btn btn-outline-primary me-2">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
                </button>
                <button type="submit" name="format" value="pdf" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </button>
            </form>
        </div>
    </div>
@endsection
