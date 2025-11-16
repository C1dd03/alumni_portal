@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Announcement Management')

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
    <a href="{{ route('admin.announcements') }}" class="nav-item active">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Announcement & Communication Control</h1>
            <p class="text-muted mb-0">Publish system-wide announcements and send targeted notifications</p>
        </div>
        <button class="btn btn-add-admin" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
            <i class="bi bi-plus-circle"></i> New Announcement
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <h3>{{ $announcements->where('status', 'active')->count() }}</h3>
                <p class="text-muted mb-0">Active Announcements</p>
                <small class="text-muted">Currently displayed</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3>{{ App\Models\User::where('role', 'alumni')->count() }}</h3>
                <p class="text-muted mb-0">Total Reach</p>
                <small class="text-muted">All alumni</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3>{{ $announcements->total() }}</h3>
                <p class="text-muted mb-0">Total Announcements</p>
                <small class="text-muted">All time</small>
            </div>
        </div>
    </div>

    @forelse($announcements as $announcement)
        <div class="announcement-card">
            <div class="announcement-header">
                <div>
                    <h5 class="announcement-title">{{ $announcement->title }}</h5>
                    <span class="announcement-status {{ $announcement->status === 'active' ? 'active' : 'inactive' }}">
                        {{ ucfirst($announcement->status) }}
                    </span>
                </div>
                <span class="announcement-date">{{ $announcement->published_at?->format('F j, Y') ?? 'Draft' }}</span>
            </div>
            <p>{{ $announcement->content }}</p>
            <small class="text-muted">Type: <strong>{{ ucfirst($announcement->type) }}</strong></small>
        </div>
    @empty
        <p class="text-center text-muted">No announcements found</p>
    @endforelse

    <div class="d-flex justify-content-center mt-4">
        {{ $announcements->links() }}
    </div>

    <!-- Create Announcement Modal -->
    <div class="modal fade" id="createAnnouncementModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-megaphone"></i> Create Global Announcement</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.announcements.create') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control" id="content" name="content" rows="4" required></textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="send_notification" name="send_notification" value="1">
                            <label class="form-check-label" for="send_notification">
                                Send notification to all users
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Publish Announcement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
