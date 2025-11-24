@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Sponsorships & Donations')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1><i class="bi bi-cash-coin"></i> Sponsorships & Donations</h1>
            <p class="text-muted mb-0">Track and manage event sponsorships, donations, and funding for your organization</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['total_amount'] ?? 0, 2) }}</h3>
                <p class="text-muted mb-0">Total Confirmed</p>
                <small class="text-muted">All-time funding</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_sponsors'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Sponsors</p>
                <small class="text-muted">Confirmed donors</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['qr_donations'] ?? 0, 2) }}</h3>
                <p class="text-muted mb-0">QR Donations</p>
                <small class="text-muted">GCash/Online</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['cash_donations'] ?? 0, 2) }}</h3>
                <p class="text-muted mb-0">Cash Donations</p>
                <small class="text-muted">Physical payments</small>
            </div>
        </div>
    </div>

    <!-- Pending Sponsorships Alert -->
    @if(($stats['pending_amount'] ?? 0) > 0)
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> You have <strong>₱{{ number_format($stats['pending_amount'], 2) }}</strong> in pending sponsorships awaiting confirmation.
        </div>
    @endif

    <!-- Sponsorships Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> All Sponsorships</h5>
            <div>
                <button class="btn btn-sm btn-outline-primary" onclick="window.location.href='{{ route('subadmin.reports') }}'">
                    <i class="bi bi-file-earmark-pdf"></i> Export Report
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Event</th>
                            <th>Sponsor Name</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sponsorships as $sponsorship)
                            <tr>
                                <td>#{{ str_pad($sponsorship->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <a href="{{ route('subadmin.events.sponsorships', $sponsorship->event_id) }}" class="text-decoration-none">
                                        {{ $sponsorship->event->title }}
                                    </a>
                                </td>
                                <td>
                                    @if($sponsorship->sponsor_name)
                                        {{ $sponsorship->sponsor_name }}
                                    @elseif($sponsorship->user)
                                        {{ $sponsorship->user->full_name }}
                                    @else
                                        <em class="text-muted">Anonymous</em>
                                    @endif
                                </td>
                                <td><strong>₱{{ number_format($sponsorship->amount, 2) }}</strong></td>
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
                                <td>{{ $sponsorship->donated_at?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>
                                    @if($sponsorship->status === 'confirmed')
                                        <span class="badge bg-success">Confirmed</span>
                                    @elseif($sponsorship->status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucfirst($sponsorship->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sponsorship->status === 'pending')
                                        <form action="{{ route('subadmin.sponsorships.confirm', $sponsorship->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Confirm">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('subadmin.sponsorships.cancel', $sponsorship->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" title="Cancel" onclick="return confirm('Cancel this sponsorship?')">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-outline-secondary" disabled>
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2">No sponsorships recorded yet</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $sponsorships->links() }}
            </div>
        </div>
    </div>

    <!-- Help Section -->
    <div class="card mt-4 bg-light">
        <div class="card-body">
            <h5><i class="bi bi-question-circle"></i> How Sponsorships Work</h5>
            <ul class="mb-0">
                <li><strong>QR Code Donations:</strong> Alumni scan the GCash QR code uploaded with your event and send donations directly.</li>
                <li><strong>Cash Donations:</strong> Physical donations collected during events.</li>
                <li><strong>Pending Status:</strong> Donations awaiting your confirmation. Review and confirm once verified.</li>
                <li><strong>Confirmed Status:</strong> Verified donations that count toward your organization's funding.</li>
            </ul>
        </div>
    </div>
@endsection
