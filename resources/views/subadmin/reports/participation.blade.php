@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Participation Analytics')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header mb-4">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div>
                <h1 class="mb-1"><i class="bi bi-cash-coin me-2"></i> Participation Analytics</h1>
                <p class="text-muted mb-0">Analyze member engagement and event performance</p>
            </div>
            <a href="{{ route('subadmin.reports') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Reports
            </a>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Date Range Filter</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('subadmin.reports.participation') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-success me-2">
                        <i class="bi bi-search me-2"></i>Apply Filter
                    </button>
                    <a href="{{ route('subadmin.reports.participation') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Reset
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
                            <p class="text-muted mb-1">Total Members</p>
                            <h3 class="mb-0">{{ $summary['total_members'] }}</h3>
                        </div>
                        <i class="bi bi-people text-primary" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Active Participants</p>
                            <h3 class="mb-0">{{ $summary['active_participants'] }}</h3>
                        </div>
                        <i class="bi bi-person-check text-success" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Participation Rate</p>
                            <h3 class="mb-0">{{ $summary['participation_rate'] }}%</h3>
                        </div>
                        <i class="bi bi-graph-up-arrow text-warning" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Events</p>
                            <h3 class="mb-0">{{ $summary['total_events'] }}</h3>
                        </div>
                        <i class="bi bi-calendar-event text-info" style="font-size: 2.5rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI-Generated Insights -->
    @if(!empty($insights))
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-gradient-primary text-white">
            <h5 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Auto-Generated Insights</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($insights as $insight)
                    <div class="col-md-6">
                        <div class="alert alert-{{ $insight['type'] }} mb-0 d-flex align-items-start">
                            <i class="bi bi-{{ $insight['type'] == 'success' ? 'check-circle' : ($insight['type'] == 'warning' ? 'exclamation-triangle' : 'info-circle') }} me-2 mt-1"></i>
                            <div>{{ $insight['message'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Event Comparison Chart -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Event Comparison</h5>
                </div>
                <div class="card-body">
                    <canvas id="eventComparisonChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Monthly Trends Chart -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Monthly Trends</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyTrendsChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Batch Participation Table -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Batch-Level Participation</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Batch Year</th>
                            <th class="text-center">Total Members</th>
                            <th class="text-center">Active Participants</th>
                            <th>Participation Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($batchParticipation as $batch)
                            <tr>
                                <td><strong>Batch {{ $batch['batch'] }}</strong></td>
                                <td class="text-center"><span class="badge bg-info">{{ $batch['total'] }}</span></td>
                                <td class="text-center"><span class="badge bg-success">{{ $batch['active'] }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 25px;">
                                            <div class="progress-bar {{ $batch['rate'] >= 75 ? 'bg-success' : ($batch['rate'] >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                                 style="width: {{ $batch['rate'] }}%">
                                                {{ $batch['rate'] }}%
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-2">No batch participation data available.</p>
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
        
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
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
        // Event Comparison Bar Chart
        const eventCtx = document.getElementById('eventComparisonChart').getContext('2d');
        const eventData = {!! json_encode($eventComparison) !!};
        
        new Chart(eventCtx, {
            type: 'bar',
            data: {
                labels: eventData.map(e => e.name.length > 20 ? e.name.substring(0, 20) + '...' : e.name),
                datasets: [
                    {
                        label: 'Registered',
                        data: eventData.map(e => e.registered),
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2
                    },
                    {
                        label: 'Attended',
                        data: eventData.map(e => e.attended),
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 2
                    }
                ]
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
                        position: 'bottom',
                        labels: {
                            padding: 15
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
                datasets: [
                    {
                        label: 'Events',
                        data: monthlyData.map(m => m.events),
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Participants',
                        data: monthlyData.map(m => m.participants),
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }
                ]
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
                        position: 'bottom',
                        labels: {
                            padding: 15
                        }
                    }
                }
            }
        });
    </script>
@endsection
