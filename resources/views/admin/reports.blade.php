@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'System Reports')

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
            <h1>Data Analytics & System Reporting</h1>
            <p class="text-muted mb-0">Generate analytical reports and monitor system security</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ App\Models\User::where('role', 'alumni')->count() }}</h3>
                <p class="text-muted mb-0">Total Alumni</p>
                <small class="text-muted">All registered</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ App\Models\Organization::count() }}</h3>
                <p class="text-muted mb-0">Total Organizations</p>
                <small class="text-muted">Active & Pending</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ App\Models\Event::count() }}</h3>
                <p class="text-muted mb-0">Total Events</p>
                <small class="text-muted">All time</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ App\Models\ActivityLog::count() }}</h3>
                <p class="text-muted mb-0">Activity Logs</p>
                <small class="text-muted">System actions</small>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="report-card">
                <div>
                    <h5><i class="bi bi-people"></i> Alumni Analytics</h5>
                    <p class="text-muted mb-0">Total registered alumni by department, batch, and year</p>
                    <small class="text-muted">Generate comprehensive alumni reports</small>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <form action="{{ route('admin.reports.export') }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="type" value="alumni">
                        <input type="hidden" name="format" value="csv">
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                        <button type="submit" class="btn btn-outline-secondary">Download CSV</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="report-card">
                <div>
                    <h5><i class="bi bi-graph-up"></i> Engagement Analytics</h5>
                    <p class="text-muted mb-0">Engagement levels across events and activities</p>
                    <small class="text-muted">Track user participation trends</small>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary" onclick="alert('Engagement analytics are displayed in the main reports view')">View Analytics</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-6">
            <div class="report-card">
                <div>
                    <h5><i class="bi bi-building"></i> Organization Performance</h5>
                    <p class="text-muted mb-0">Activity performance across all organizations</p>
                    <small class="text-muted">Compare organization metrics</small>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary" onclick="alert('Organization performance reports are generated in the main reports view')">View Reports</button>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="report-card">
                <div>
                    <h5><i class="bi bi-calendar-check"></i> Event Attendance</h5>
                    <p class="text-muted mb-0">Event turnout and attendance rates</p>
                    <small class="text-muted">Analyze event success metrics</small>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <form action="{{ route('admin.reports.export') }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="type" value="events">
                        <input type="hidden" name="format" value="csv">
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                        <button type="submit" class="btn btn-outline-secondary">Download CSV</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-6">
            <div class="report-card">
                <div>
                    <h5><i class="bi bi-shield-check"></i> Security Audit</h5>
                    <p class="text-muted mb-0">System security logs and suspicious activities</p>
                    <small class="text-muted">Monitor security events</small>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('admin.activity_logs') }}" class="btn btn-primary">View Activity Logs</a>
                    <form action="{{ route('admin.reports.export') }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="type" value="activity_logs">
                        <input type="hidden" name="format" value="csv">
                        <button type="submit" class="btn btn-outline-secondary">Download CSV</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="report-card">
                <div>
                    <h5><i class="bi bi-gear"></i> System Health</h5>
                    <p class="text-muted mb-0">System performance, uptime, and maintenance logs</p>
                    <small class="text-muted">Overall system status</small>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary" onclick="alert('System health monitoring coming soon')">View Status</button>
                    <button class="btn btn-outline-secondary">Download PDF</button>
                </div>
            </div>
        </div>
    </div>
@endsection
