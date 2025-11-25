@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Organization Performance Reports')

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
            <h1><i class="bi bi-building"></i> Organization Performance Reports</h1>
            <p class="text-muted mb-0">Comprehensive analytics and performance metrics for all organizations</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="exportReport('csv')" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-spreadsheet"></i> Download CSV
            </button>
            <button onclick="exportReport('pdf')" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </button>
            <button onclick="window.print()" class="btn btn-outline-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-funnel"></i> Filters</h5>
        </div>
        <div class="card-body">
            <form id="filterForm" method="GET" action="{{ route('admin.organization_reports') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Organization Status</label>
                        <select name="status" class="form-select" onchange="applyFilters()">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="disabled" {{ request('status') == 'disabled' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date Range</label>
                        <select name="date_range" class="form-select" onchange="applyFilters()">
                            <option value="">All Time</option>
                            <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today</option>
                            <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>This Week</option>
                            <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>This Month</option>
                            <option value="year" {{ request('date_range') == 'year' ? 'selected' : '' }}>This Year</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Event Category</label>
                        <select name="event_category" class="form-select" onchange="applyFilters()">
                            <option value="">All Categories</option>
                            <option value="seminar" {{ request('event_category') == 'seminar' ? 'selected' : '' }}>Seminar</option>
                            <option value="workshop" {{ request('event_category') == 'workshop' ? 'selected' : '' }}>Workshop</option>
                            <option value="social" {{ request('event_category') == 'social' ? 'selected' : '' }}>Social</option>
                            <option value="fundraising" {{ request('event_category') == 'fundraising' ? 'selected' : '' }}>Fundraising</option>
                            <option value="university" {{ request('event_category') == 'university' ? 'selected' : '' }}>University</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Funding Type</label>
                        <select name="funding_type" class="form-select" onchange="applyFilters()">
                            <option value="">All Types</option>
                            <option value="qr_code" {{ request('funding_type') == 'qr_code' ? 'selected' : '' }}>QR Code</option>
                            <option value="cash" {{ request('funding_type') == 'cash' ? 'selected' : '' }}>Cash</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mt-2">
                    <div class="col-md-3">
                        <label class="form-label">Attendance Level</label>
                        <select name="attendance_level" class="form-select" onchange="applyFilters()">
                            <option value="">All Levels</option>
                            <option value="high" {{ request('attendance_level') == 'high' ? 'selected' : '' }}>High (>50)</option>
                            <option value="medium" {{ request('attendance_level') == 'medium' ? 'selected' : '' }}>Medium (20-50)</option>
                            <option value="low" {{ request('attendance_level') == 'low' ? 'selected' : '' }}>Low (<20)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" onclick="resetFilters()" class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-clockwise"></i> Reset Filters
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Organization Overview Table -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-table"></i> Organization Overview</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="organizationsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Organization Name</th>
                            <th>Status</th>
                            <th>Total Members</th>
                            <th>Total Events</th>
                            <th>Total Attendance</th>
                            <th>Funds Received</th>
                            <th>Performance Score</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($organizations as $index => $org)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($org->logo)
                                        <img src="{{ asset('storage/' . $org->logo) }}" alt="{{ $org->name }}" 
                                             class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" 
                                             style="width: 30px; height: 30px; font-size: 12px;">
                                            {{ strtoupper(substr($org->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <strong>{{ $org->name }}</strong>
                                </div>
                            </td>
                            <td>
                                @if($org->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($org->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-secondary">Disabled</span>
                                @endif
                            </td>
                            <td><span class="badge bg-info">{{ $org->members_count }}</span></td>
                            <td><span class="badge bg-primary">{{ $org->events_count }}</span></td>
                            <td><span class="badge bg-success">{{ $org->total_attendance }}</span></td>
                            <td>
                                <strong>₱{{ number_format($org->total_funds, 2) }}</strong>
                                <br>
                                <small class="text-muted">
                                    QR: ₱{{ number_format($org->qr_funds, 2) }}<br>
                                    Cash: ₱{{ number_format($org->cash_funds, 2) }}
                                </small>
                            </td>
                            <td>
                                @php
                                    $score = $org->performance_score;
                                    $color = $score >= 80 ? 'success' : ($score >= 50 ? 'warning' : 'danger');
                                @endphp
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-{{ $color }}" role="progressbar" 
                                         style="width: {{ $score }}%;" 
                                         aria-valuenow="{{ $score }}" aria-valuemin="0" aria-valuemax="100">
                                        {{ number_format($score, 1) }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.organization_reports.detail', $org->id) }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> View Report
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">No organizations found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Organization Comparison Charts -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-bar-chart-line"></i> Organization Comparison Charts</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h6 class="mb-3"><i class="bi bi-bar-chart"></i> Number of Events per Organization</h6>
                    <canvas id="eventsPerOrgChart" height="250"></canvas>
                </div>
                <div class="col-md-6 mb-4">
                    <h6 class="mb-3"><i class="bi bi-pie-chart"></i> Member Distribution Across Organizations</h6>
                    <canvas id="memberDistributionChart" height="250"></canvas>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <h6 class="mb-3"><i class="bi bi-graph-up"></i> Attendance Trend per Organization</h6>
                    <canvas id="attendanceTrendChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row">
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="bi bi-building text-primary" style="font-size: 2.5rem;"></i>
                <h3 class="mt-2">{{ $totalOrganizations }}</h3>
                <p class="text-muted mb-0">Total Organizations</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="bi bi-calendar-event text-success" style="font-size: 2.5rem;"></i>
                <h3 class="mt-2">{{ $totalEvents }}</h3>
                <p class="text-muted mb-0">Total Events</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="bi bi-people text-info" style="font-size: 2.5rem;"></i>
                <h3 class="mt-2">{{ $totalAttendance }}</h3>
                <p class="text-muted mb-0">Total Attendance</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="bi bi-cash-coin text-warning" style="font-size: 2.5rem;"></i>
                <h3 class="mt-2">₱{{ number_format($totalFunds, 2) }}</h3>
                <p class="text-muted mb-0">Total Funds</p>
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
            margin-bottom: 20px;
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
            button,
            .card-header .btn {
                display: none !important;
            }
            
            .card {
                page-break-inside: avoid;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Filter functions
        function applyFilters() {
            document.getElementById('filterForm').submit();
        }

        function resetFilters() {
            window.location.href = '{{ route('admin.organization_reports') }}';
        }

        function exportReport(format) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('admin.organization_reports.export') }}';
            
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
            
            // Add current filters
            const filters = ['status', 'date_range', 'event_category', 'funding_type', 'attendance_level'];
            filters.forEach(filter => {
                const value = document.querySelector(`[name="${filter}"]`)?.value;
                if (value) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = filter;
                    input.value = value;
                    form.appendChild(input);
                }
            });
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }

        // Events Per Organization Chart
        const eventsPerOrgCtx = document.getElementById('eventsPerOrgChart').getContext('2d');
        new Chart(eventsPerOrgCtx, {
            type: 'bar',
            data: {
                labels: @json($organizations->pluck('name')),
                datasets: [{
                    label: 'Number of Events',
                    data: @json($organizations->pluck('events_count')),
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
                        ticks: {
                            stepSize: 1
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

        // Member Distribution Chart
        const memberDistributionCtx = document.getElementById('memberDistributionChart').getContext('2d');
        new Chart(memberDistributionCtx, {
            type: 'pie',
            data: {
                labels: @json($organizations->pluck('name')),
                datasets: [{
                    data: @json($organizations->pluck('members_count')),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)',
                        'rgba(199, 199, 199, 0.7)',
                        'rgba(83, 102, 255, 0.7)',
                        'rgba(255, 99, 255, 0.7)',
                        'rgba(99, 255, 132, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });

        // Attendance Trend Chart
        const attendanceTrendCtx = document.getElementById('attendanceTrendChart').getContext('2d');
        new Chart(attendanceTrendCtx, {
            type: 'line',
            data: {
                labels: @json($organizations->pluck('name')),
                datasets: [{
                    label: 'Total Attendance',
                    data: @json($organizations->pluck('total_attendance')),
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
