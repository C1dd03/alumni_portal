@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0 text-gray-800">Reports & Analytics</h1>
            <p class="text-muted">Generate and view system reports</p>
        </div>
    </div>

    <div class="row">
        <!-- Alumni by Course Report -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title mb-0">Alumni by Course</h5>
                            <p class="text-muted mb-0 small">View alumni distribution by course</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.alumni-by-course') }}" class="btn btn-primary w-100">
                        <i class="fas fa-chart-bar me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Alumni by Batch Report -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-calendar-alt fa-2x text-info"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title mb-0">Alumni by Batch</h5>
                            <p class="text-muted mb-0 small">View alumni distribution by batch year</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.alumni-by-batch') }}" class="btn btn-info w-100">
                        <i class="fas fa-chart-line me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Event Participation Report -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-calendar-check fa-2x text-success"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title mb-0">Event Participation</h5>
                            <p class="text-muted mb-0 small">View event registration statistics</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.event-participation') }}" class="btn btn-success w-100">
                        <i class="fas fa-chart-pie me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

