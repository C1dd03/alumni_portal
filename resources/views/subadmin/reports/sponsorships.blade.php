@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Sponsorship & Donation Reports')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header mb-4">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div>
                <h1 class="mb-1"><i class="bi bi-cash-coin me-2"></i>Sponsorship & Donation Reports</h1>
                <p class="text-muted mb-0">Track and analyze sponsorships and donations</p>
            </div>
            <a href="{{ route('subadmin.reports') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Reports
            </a>
        </div>
    </div>


    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filters</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('subadmin.reports.sponsorships') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="event_id" class="form-label">Event</label>
                    <select class="form-select" id="event_id" name="event_id">
                        <option value="">All Events</option>
                        @foreach($allEvents as $evt)
                            <option value="{{ $evt->id }}" {{ request('event_id') == $evt->id ? 'selected' : '' }}>
                                {{ $evt->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-search me-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('subadmin.reports.sponsorships') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Clear Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card summary-card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Amount</p>
                            <h4 class="mb-0">₱{{ number_format($summary['total_amount'], 2) }}</h4>
                        </div>
                        <i class="bi bi-currency-dollar text-success" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Sponsors</p>
                            <h4 class="mb-0">{{ $summary['total_sponsors'] }}</h4>
                        </div>
                        <i class="bi bi-people text-primary" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">QR Donations</p>
                            <h4 class="mb-0">₱{{ number_format($summary['qr_donations'], 2) }}</h4>
                        </div>
                        <i class="bi bi-qr-code text-info" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Cash Donations</p>
                            <h4 class="mb-0">₱{{ number_format($summary['cash_donations'], 2) }}</h4>
                        </div>
                        <i class="bi bi-cash-stack text-warning" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Average Donation</p>
                            <h4 class="mb-0">₱{{ number_format($summary['average_donation'], 2) }}</h4>
                        </div>
                        <i class="bi bi-graph-up text-secondary" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Pending Amount</p>
                            <h4 class="mb-0">₱{{ number_format($summary['pending_amount'], 2) }}</h4>
                        </div>
                        <i class="bi bi-hourglass-split text-secondary" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Donation Type Breakdown -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Donation Type Breakdown</h5>
                </div>
                <div class="card-body">
                    <canvas id="donationTypeChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Breakdown -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-pie-chart-fill me-2"></i>Status Breakdown</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Trends -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Monthly Donation Trends</h5>
        </div>
        <div class="card-body">
            <canvas id="monthlyTrendsChart" style="max-height: 250px;"></canvas>
        </div>
    </div>

    <!-- Sponsorships Table -->
    <div class="card mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i>All Sponsorships & Donations</h5>
            <div>
                <form method="POST" action="{{ route('subadmin.reports.export') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="type" value="sponsorships">
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <button type="submit" name="format" value="pdf" class="btn btn-sm btn-danger">
                        <i class="bi bi-file-pdf me-1"></i>Export PDF
                    </button>
                    <button type="submit" name="format" value="csv" class="btn btn-sm btn-success">
                        <i class="bi bi-file-excel me-1"></i>Export CSV
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Event</th>
                            <th>Sponsor</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sponsorships as $sponsorship)
                            <tr>
                                <td>
                                    <strong>{{ $sponsorship->event->title }}</strong>
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($sponsorship->event->event_date)->format('M d, Y') }}</small>
                                </td>
                                <td>{{ $sponsorship->user->name ?? 'Anonymous' }}</td>
                                <td><strong class="text-success">₱{{ number_format($sponsorship->amount, 2) }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ $sponsorship->type == 'qr_code' ? 'info' : 'warning' }}">
                                        @if($sponsorship->type == 'qr_code')
                                            <i class="bi bi-qr-code me-1"></i>QR Code
                                        @else
                                            <i class="bi bi-cash me-1"></i>Cash
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $sponsorship->status == 'confirmed' ? 'success' : ($sponsorship->status == 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($sponsorship->status) }}
                                    </span>
                                </td>
                                <td>{{ $sponsorship->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-2">No sponsorship data available for the selected filters.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .summary-card {
            border-left-width: 4px !important;
            transition: all 0.3s ease;
        }
        
        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Donation Type Pie Chart
        const typeCtx = document.getElementById('donationTypeChart').getContext('2d');
        const typeData = {!! json_encode($chartData['donation_types']) !!};
        
        new Chart(typeCtx, {
            type: 'pie',
            data: {
                labels: typeData.labels,
                datasets: [{
                    data: typeData.data,
                    backgroundColor: [
                        'rgba(23, 162, 184, 0.8)',
                        'rgba(255, 193, 7, 0.8)'
                    ],
                    borderColor: [
                        'rgba(23, 162, 184, 1)',
                        'rgba(255, 193, 7, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.parsed || 0;
                                return label + ': ₱' + value.toLocaleString('en-US', {minimumFractionDigits: 2});
                            }
                        }
                    }
                }
            }
        });

        // Status Breakdown Pie Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusData = {!! json_encode($chartData['status_breakdown']) !!};
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusData.labels,
                datasets: [{
                    data: statusData.data,
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });

        // Monthly Trends Line Chart
        const monthlyCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
        const monthlyData = {!! json_encode($monthlyTrends) !!};
        
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(m => m.month),
                datasets: [{
                    label: 'Donation Amount (₱)',
                    data: monthlyData.map(m => m.amount),
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Amount: ₱' + context.parsed.y.toLocaleString('en-US', {minimumFractionDigits: 2});
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
