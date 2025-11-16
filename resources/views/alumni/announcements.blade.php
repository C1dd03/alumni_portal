@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'MY ALUMNI PROFILE'])

@section('title', 'Announcements')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person-circle"></i>
        <span>Update Profile</span>
    </a>
    <a href="{{ route('alumni.browse_events') }}" class="nav-item">
        <i class="bi bi-calendar-event"></i>
        <span>Browse Events</span>
    </a>
    <a href="{{ route('alumni.my_events') }}" class="nav-item">
        <i class="bi bi-calendar-check"></i>
        <span>My Events</span>
    </a>
    <a href="{{ route('alumni.event_history') }}" class="nav-item">
        <i class="bi bi-clock-history"></i>
        <span>Event History</span>
    </a>
    <a href="{{ route('alumni.announcements') }}" class="nav-item active">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <div class="dashboard-header">
        <h1>Announcements</h1>
        <p class="text-muted mb-0">View university and organization announcements</p>
    </div>

    <div class="announcement-list">
        @forelse($announcements as $announcement)
            <div class="announcement-item d-flex align-items-start">
                <i class="bi bi-megaphone me-3 mt-1"></i>
                <div class="flex-grow-1">
                    <strong>{{ $announcement->title }}</strong>
                    <p class="mb-2">{{ $announcement->content }}</p>
                    <small class="text-muted">
                        Posted on {{ $announcement->published_at->format('F j, Y') }}
                        @if($announcement->type === 'global')
                            • <span class="badge bg-primary">University-wide</span>
                        @else
                            • <span class="badge bg-info">{{ $announcement->organization->name ?? 'Organization' }}</span>
                        @endif
                    </small>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">No announcements at this time</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $announcements->links() }}
    </div>
@endsection
