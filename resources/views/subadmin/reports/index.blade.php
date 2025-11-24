@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Reports & Analytics')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header">
        <h1><i class="bi bi-graph-up"></i> Reports & Analytics</h1>
        <p class="text-muted mb-0">Comprehensive insights and analytics for {{ $organization->name }}</p>
    </div>

    <!-- Report Modules Grid -->
    <div class="row g-4">
        <!-- Event Attendance Reports -->
        <div class="col-md-4">
            <div class="card h-100 hover-shadow">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-clipboard-check text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="card-title mb-3">Event Attendance Reports</h4>
                    <p class="text-muted mb-4">
                        Track attendance rates, view detailed statistics, and analyze event participation patterns with comprehensive filters and charts.
                    </p>
                    <ul class="list-unstyled text-start mb-4">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Attendance summary cards</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Present/Absent/Late breakdown</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Visual charts & graphs</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Export to PDF/CSV</li>
                    </ul>
                    <a href="{{ route('subadmin.reports.attendance') }}" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>View Attendance Reports
                    </a>
                </div>
            </div>
        </div>

        <!-- Participation Analytics -->
        <div class="col-md-4">
            <div class="card h-100 hover-shadow">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-bar-chart-line text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="card-title mb-3">Participation Analytics</h4>
                    <p class="text-muted mb-4">
                        Analyze member engagement, compare event performance, and discover trends with auto-generated insights and visualizations.
                    </p>
                    <ul class="list-unstyled text-start mb-4">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Participation rate overview</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Event comparison charts</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Monthly trend analysis</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> AI-generated insights</li>
                    </ul>
                    <a href="{{ route('subadmin.reports.participation') }}" class="btn btn-success w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>View Participation Analytics
                    </a>
                </div>
            </div>
        </div>

        <!-- Sponsorship/Donation Reports -->
        <div class="col-md-4">
            <div class="card h-100 hover-shadow">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-cash-coin text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="card-title mb-3">Sponsorship & Donations</h4>
                    <p class="text-muted mb-4">
                        Monitor sponsorships, track donations, and analyze funding sources with detailed breakdowns and trend visualizations.
                    </p>
                    <ul class="list-unstyled text-start mb-4">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Total amount collected</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> QR vs Cash breakdown</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Sponsorship trends</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Export detailed reports</li>
                    </ul>
                    <a href="{{ route('subadmin.reports.sponsorships') }}" class="btn btn-warning w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>View Sponsorship Reports
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Overview -->
    <div class="card mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Quick Overview</h5>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="p-3">
                        <h3 class="text-primary mb-2">{{ $organization->events()->count() }}</h3>
                        <p class="text-muted mb-0">Total Events</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        <h3 class="text-success mb-2">{{ $organization->members()->where('role', 'alumni')->count() }}</h3>
                        <p class="text-muted mb-0">Total Members</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        @php
                            $totalParticipants = \App\Models\EventParticipant::whereHas('event', function($q) use ($organization) {
                                $q->where('organization_id', $organization->id);
                            })->count();
                        @endphp
                        <h3 class="text-info mb-2">{{ $totalParticipants }}</h3>
                        <p class="text-muted mb-0">Total Registrations</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        @php
                            $totalDonations = \App\Models\EventSponsorship::whereHas('event', function($q) use ($organization) {
                                $q->where('organization_id', $organization->id);
                            })->where('status', 'confirmed')->sum('amount');
                        @endphp
                        <h3 class="text-warning mb-2">₱{{ number_format($totalDonations, 2) }}</h3>
                        <p class="text-muted mb-0">Total Donations</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow {
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
        }
        
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .card-title {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .btn {
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 6px;
        }
        
        .list-unstyled li {
            font-size: 0.9rem;
        }
    </style>
@endsection
