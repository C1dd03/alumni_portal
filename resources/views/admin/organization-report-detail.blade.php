@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Organization Detailed Report - ' . $organization->name)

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
    <a href="{{ route('admin.reports') }}" class="nav-item active">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="{{ route('admin.trash.users') }}" class="nav-item">
        <i class="bi bi-trash"></i>
        <span>Trash Management</span>
    </a>
    <a href="{{ route('admin.analytics') }}" class="nav-item">
        <i class="bi bi-graph-up"></i>
        <span>Engagement Analytics</span>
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
            <h1><i class="bi bi-building"></i> {{ $organization->name }} - Detailed Report</h1>
            <p class="text-muted mb-0">Comprehensive performance breakdown and analytics</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.organization_reports') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Reports
            </a>
            <button onclick="exportDetailedReport('csv')" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-spreadsheet"></i> CSV
            </button>
            <button onclick="exportDetailedReport('pdf')" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </button>
            <button onclick="window.print()" class="btn btn-outline-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <!-- Organization Profile -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-info-circle"></i> Organization Profile</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 text-center">
                    @if($organization->logo)
                        <img src="{{ asset('storage/' . $organization->logo) }}" alt="{{ $organization->name }}" 
                             class="img-fluid rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" 
                             style="width: 120px; height: 120px; font-size: 48px;">
                            {{ strtoupper(substr($organization->name, 0, 2)) }}
                        </div>
                    @endif
                </div>
                <div class="col-md-10">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ $organization->name }}</p>
                            <p><strong>Status:</strong> 
                                @if($organization->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($organization->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-secondary">Disabled</span>
                                @endif
                            </p>
                            <p><strong>Category:</strong> {{ ucfirst($organization->category ?? 'N/A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Assigned Sub-Admin:</strong> {{ $organization->admin ? $organization->admin->name : 'Not Assigned' }}</p>
                            <p><strong>Contact Email:</strong> {{ $organization->contact_email ?? 'N/A' }}</p>
                            <p><strong>Contact Phone:</strong> {{ $organization->contact_phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                    @if($organization->description)
                    <div class="mt-2">
                        <p><strong>Description:</strong></p>
                        <p class="text-muted">{{ $organization->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="bi bi-calendar-event text-primary" style="font-size: 2.5rem;"></i>
                <h3 class="mt-2">{{ $activitySummary['total_events'] }}</h3>
                <p class="text-muted mb-0">Total Events</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="bi bi-people text-success" style="font-size: 2.5rem;"></i>
                <h3 class="mt-2">{{ $activitySummary['total_attendance'] }}</h3>
                <p class="text-muted mb-0">Total Attendance</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="bi bi-cash-coin text-warning" style="font-size: 2.5rem;"></i>
                <h3 class="mt-2">₱{{ number_format($activitySummary['total_donations'], 2) }}</h3>
                <p class="text-muted mb-0">Total Donations</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="bi bi-person-check text-info" style="font-size: 2.5rem;"></i>
                <h3 class="mt-2">{{ $activitySummary['total_members'] }}</h3>
                <p class="text-muted mb-0">Total Members</p>
            </div>
        </div>
    </div>

    <!-- Engagement Rating -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-star"></i> Engagement Rating</h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-3">Overall Engagement Score: 
                        <span class="badge bg-{{ $engagementRating['score'] >= 80 ? 'success' : ($engagementRating['score'] >= 50 ? 'warning' : 'danger') }}">
                            {{ number_format($engagementRating['score'], 1) }}%
                        </span>
                    </h2>
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar bg-{{ $engagementRating['score'] >= 80 ? 'success' : ($engagementRating['score'] >= 50 ? 'warning' : 'danger') }}" 
                             role="progressbar" style="width: {{ $engagementRating['score'] }}%;">
                            {{ number_format($engagementRating['score'], 1) }}%
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <p><strong>Active Members:</strong> {{ $engagementRating['active_members_percentage'] }}%</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Avg Attendance Rate:</strong> {{ $engagementRating['avg_attendance_rate'] }}%</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Trend:</strong> 
                                @if($engagementRating['trend'] === 'growth')
                                    <span class="badge bg-success"><i class="bi bi-arrow-up"></i> Growth</span>
                                @elseif($engagementRating['trend'] === 'decline')
                                    <span class="badge bg-danger"><i class="bi bi-arrow-down"></i> Decline</span>
                                @else
                                    <span class="badge bg-secondary"><i class="bi bi-dash"></i> Stable</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <canvas id="engagementGaugeChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Breakdown Table -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Event Breakdown</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Event Title</th>
                            <th>Date</th>
                            <th>Registered Alumni</th>
                            <th>Actual Attendance</th>
                            <th>Donations Received</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                        <tr>
                            <td><strong>{{ $event->title }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</td>
                            <td><span class="badge bg-primary">{{ $event->participants_count }}</span></td>
                            <td><span class="badge bg-success">{{ $event->attended_count }}</span></td>
                            <td><strong>₱{{ number_format($event->total_donations, 2) }}</strong></td>
                            <td>
                                @if($event->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($event->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($event->status === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($event->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No events found for this organization</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Funding Summary -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="bi bi-cash-stack"></i> Funding Summary</h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="text-center p-3 border rounded">
                        <h4 class="text-info">₱{{ number_format($fundingSummary['total_qr'], 2) }}</h4>
                        <p class="text-muted mb-0">Total QR Donations</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-3 border rounded">
                        <h4 class="text-success">₱{{ number_format($fundingSummary['total_cash'], 2) }}</h4>
                        <p class="text-muted mb-0">Total Cash Donations</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-3 border rounded">
                        <h4 class="text-primary">₱{{ number_format($fundingSummary['total_qr'] + $fundingSummary['total_cash'], 2) }}</h4>
                        <p class="text-muted mb-0">Grand Total</p>
                    </div>
                </div>
            </div>

            <h6 class="mb-3"><i class="bi bi-list-ul"></i> Sponsor List</h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Sponsor Name</th>
                            <th>Event</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sponsorships as $sponsorship)
                        <tr>
                            <td>
                                @if($sponsorship->sponsor_name === 'Anonymous' || !$sponsorship->sponsor_name)
                                    <em class="text-muted">Anonymous</em>
                                @else
                                    {{ $sponsorship->sponsor_name }}
                                @endif
                            </td>
                            <td>{{ $sponsorship->event->title ?? 'N/A' }}</td>
                            <td>
                                @if($sponsorship->type === 'qr_code')
                                    <span class="badge bg-info">QR Code</span>
                                @else
                                    <span class="badge bg-secondary">Cash</span>
                                @endif
                            </td>
                            <td><strong>₱{{ number_format($sponsorship->amount, 2) }}</strong></td>
                            <td>{{ $sponsorship->donated_at ? $sponsorship->donated_at->format('M d, Y') : $sponsorship->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No sponsorships recorded</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Engagement Metrics -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-graph-up-arrow"></i> Engagement Metrics</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h6 class="mb-3"><i class="bi bi-pie-chart"></i> Member Activity Status</h6>
                    <canvas id="memberActivityChart" height="200"></canvas>
                    <div class="mt-3 text-center">
                        <p class="mb-1"><strong>Active Members:</strong> {{ $engagementMetrics['active_members'] }} ({{ $engagementMetrics['active_percentage'] }}%)</p>
                        <p class="mb-0"><strong>Inactive Members:</strong> {{ $engagementMetrics['inactive_members'] }} ({{ $engagementMetrics['inactive_percentage'] }}%)</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <h6 class="mb-3"><i class="bi bi-bar-chart"></i> Attendance Rate by Event</h6>
                    <canvas id="attendanceRateChart" height="200"></canvas>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <h6 class="mb-3"><i class="bi bi-graph-up"></i> Engagement Growth/Decline Trends (Last 6 Months)</h6>
                    <canvas id="engagementTrendChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <style>
        .stats-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .card-header {
            border-bottom: none;
            padding: 15px 20px;
        }
        
        @media print {
            .dashboard-header .d-flex,
            .nav-item,
            button {
                display: none !important;
            }
            
            .card {
                page-break-inside: avoid;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function exportDetailedReport(format) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('admin.organization_reports.detail.export', $organization->id) }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            const formatInput = document.createElement('input');
            formatInput.type = 'hidden';
            formatInput.name = 'format';
            formatInput.value = format;
            form.appendChild(formatInput);
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }

        // Engagement Gauge Chart (Doughnut)
        const engagementGaugeCtx = document.getElementById('engagementGaugeChart').getContext('2d');
        const score = {{ $engagementRating['score'] }};
        new Chart(engagementGaugeCtx, {
            type: 'doughnut',
            data: {
                labels: ['Engagement', 'Remaining'],
                datasets: [{
                    data: [score, 100 - score],
                    backgroundColor: [
                        score >= 80 ? 'rgba(25, 135, 84, 0.8)' : (score >= 50 ? 'rgba(255, 193, 7, 0.8)' : 'rgba(220, 53, 69, 0.8)'),
                        'rgba(200, 200, 200, 0.2)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                circumference: 180,
                rotation: 270,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: false
                    }
                }
            }
        });

        // Member Activity Chart
        const memberActivityCtx = document.getElementById('memberActivityChart').getContext('2d');
        new Chart(memberActivityCtx, {
            type: 'pie',
            data: {
                labels: ['Active Members', 'Inactive Members'],
                datasets: [{
                    data: [{{ $engagementMetrics['active_members'] }}, {{ $engagementMetrics['inactive_members'] }}],
                    backgroundColor: [
                        'rgba(25, 135, 84, 0.7)',
                        'rgba(220, 53, 69, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Attendance Rate Chart
        const attendanceRateCtx = document.getElementById('attendanceRateChart').getContext('2d');
        new Chart(attendanceRateCtx, {
            type: 'bar',
            data: {
                labels: @json($events->pluck('title')->take(10)),
                datasets: [{
                    label: 'Attendance Rate (%)',
                    data: @json($events->map(function($event) {
                        return $event->participants_count > 0 ? round(($event->attended_count / $event->participants_count) * 100, 1) : 0;
                    })->take(10)),
                    backgroundColor: 'rgba(13, 110, 253, 0.7)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Engagement Trend Chart
        const engagementTrendCtx = document.getElementById('engagementTrendChart').getContext('2d');
        new Chart(engagementTrendCtx, {
            type: 'line',
            data: {
                labels: @json($engagementTrend['months']),
                datasets: [{
                    label: 'Total Attendance',
                    data: @json($engagementTrend['attendance']),
                    borderColor: 'rgba(25, 135, 84, 1)',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    </script>
@endsection
