@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Event Attendance Reports')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')

    <div class="dashboard-header mb-4">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div>
                <h1 class="mb-1"><i class="bi bi-cash-coin me-2"></i>Event Attendance Reports</h1>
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
            <form method="GET" action="{{ route('subadmin.reports.attendance') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="event_type" class="form-label">Event Type</label>
                    <select class="form-select" id="event_type" name="event_type">
                        <option value="">All Types</option>
                        <option value="organization" {{ request('event_type') == 'organization' ? 'selected' : '' }}>Organization</option>
                        <option value="university" {{ request('event_type') == 'university' ? 'selected' : '' }}>University</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="event_id" class="form-label">Specific Event</label>
                    <select class="form-select" id="event_id" name="event_id">
                        <option value="">All Events</option>
                        @foreach($allEvents as $evt)
                            <option value="{{ $evt->id }}" {{ request('event_id') == $evt->id ? 'selected' : '' }}>
                                {{ $evt->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('subadmin.reports.attendance') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Clear Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card summary-card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Events</p>
                            <h3 class="mb-0">{{ $summary['total_events'] }}</h3>
                        </div>
                        <i class="bi bi-calendar-event text-primary" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Registered</p>
                            <h3 class="mb-0">{{ $summary['total_registered'] }}</h3>
                        </div>
                        <i class="bi bi-people text-info" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Attended</p>
                            <h3 class="mb-0">{{ $summary['total_attended'] }}</h3>
                        </div>
                        <i class="bi bi-check-circle text-success" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Avg. Attendance Rate</p>
                            <h3 class="mb-0">{{ $summary['average_attendance_rate'] }}%</h3>
                        </div>
                        <i class="bi bi-graph-up text-warning" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Attendance Breakdown</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Summary Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Attended</span>
                            <strong class="text-success">{{ $summary['total_attended'] }}</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-success" style="width: {{ $summary['total_registered'] > 0 ? ($summary['total_attended'] / $summary['total_registered'] * 100) : 0 }}%">
                                {{ $summary['total_registered'] > 0 ? round($summary['total_attended'] / $summary['total_registered'] * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Absent</span>
                            <strong class="text-danger">{{ $summary['total_absent'] }}</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-danger" style="width: {{ $summary['total_registered'] > 0 ? ($summary['total_absent'] / $summary['total_registered'] * 100) : 0 }}%">
                                {{ $summary['total_registered'] > 0 ? round($summary['total_absent'] / $summary['total_registered'] * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Late</span>
                            <strong class="text-warning">{{ $summary['total_late'] }}</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-warning" style="width: {{ $summary['total_registered'] > 0 ? ($summary['total_late'] / $summary['total_registered'] * 100) : 0 }}%">
                                {{ $summary['total_registered'] > 0 ? round($summary['total_late'] / $summary['total_registered'] * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i>Detailed Attendance Records</h5>
            <div>
                <form method="POST" action="{{ route('subadmin.reports.export') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="type" value="attendance">
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                    <input type="hidden" name="event_type" value="{{ request('event_type') }}">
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
                            <th>Event Name</th>
                            <th>Date</th>
                            <th class="text-center">Registered</th>
                            <th class="text-center">Attended</th>
                            <th class="text-center">Absent</th>
                            <th class="text-center">Late</th>
                            <th>Attendance Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendanceData as $data)
                            <tr>
                                <td>
                                    <strong>{{ $data['event']->title }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <span class="badge bg-{{ $data['event']->type == 'university' ? 'primary' : 'secondary' }}">
                                            {{ ucfirst($data['event']->type) }}
                                        </span>
                                    </small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($data['event']->event_date)->format('M d, Y') }}</td>
                                <td class="text-center"><span class="badge bg-info">{{ $data['registered'] }}</span></td>
                                <td class="text-center"><span class="badge bg-success">{{ $data['attended'] }}</span></td>
                                <td class="text-center"><span class="badge bg-danger">{{ $data['absent'] }}</span></td>
                                <td class="text-center"><span class="badge bg-warning">{{ $data['late'] }}</span></td>
                                <td>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar {{ $data['rate'] >= 75 ? 'bg-success' : ($data['rate'] >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                             style="width: {{ $data['rate'] }}%">
                                            {{ $data['rate'] }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-2">No attendance data available for the selected filters.</p>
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
        
        .progress {
            border-radius: 4px;
        }
        
        .progress-bar {
            font-weight: 600;
            font-size: 0.85rem;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Attendance Pie Chart
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: {!! json_encode($chartData['labels']) !!},
                datasets: [{
                    data: {!! json_encode($chartData['data']) !!},
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)'
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(220, 53, 69, 1)',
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
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
