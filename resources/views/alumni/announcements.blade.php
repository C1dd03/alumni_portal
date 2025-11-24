@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'ALUMNI PORTAL'])

@section('title', 'Announcements')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-house-door"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person"></i>
        <span>My Profile</span>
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
    <a href="{{ route('alumni.sponsorships') }}" class="nav-item">
        <i class="bi bi-gift"></i>
        <span>Sponsorships</span>
    </a>
    <a href="{{ route('alumni.announcements') }}" class="nav-item active">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <div class="nav-divider"></div>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="alumni-page-header">
        <div class="page-header-content">
            <h1 class="page-title">
                <i class="bi bi-megaphone"></i>
                Announcements
            </h1>
            <p class="page-subtitle">Stay updated with university and organization announcements</p>
        </div>
    </div>

    <!-- Announcements List -->
    <div class="alumni-announcements-list">
        @forelse($announcements as $announcement)
            <div class="alumni-announcement-card">
                <div class="announcement-card-header">
                    <div class="announcement-icon-box">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                    <div class="announcement-type-badge">
                        @if($announcement->type === 'global')
                            <span class="type-badge badge-university">
                                <i class="bi bi-globe"></i> University-wide
                            </span>
                        @else
                            <span class="type-badge badge-organization">
                                <i class="bi bi-building"></i> {{ $announcement->organization->name ?? 'Organization' }}
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="announcement-card-body">
                    <h3 class="announcement-card-title">{{ $announcement->title }}</h3>
                    <p class="announcement-card-content">{{ $announcement->content }}</p>
                    
                    <div class="announcement-card-footer">
                        <span class="announcement-date">
                            <i class="bi bi-calendar3"></i>
                            Posted on {{ $announcement->published_at->format('F j, Y') }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state-full">
                <i class="bi bi-megaphone"></i>
                <h3>No Announcements</h3>
                <p>There are no announcements at this time. Check back later!</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($announcements->hasPages())
        <div class="alumni-pagination">
            {{ $announcements->links() }}
        </div>
    @endif
@endsection
