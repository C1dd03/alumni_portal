@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Announcements')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Organization Announcements</h1>
            <p class="text-muted mb-0">Publish organization-only announcements, news, and meeting invitations</p>
        </div>
        <button class="btn btn-cta" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
            <i class="bi bi-plus-circle"></i> New Announcement
        </button>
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
            <small class="text-muted">Organization: <strong>{{ $organization->name }}</strong></small>
        </div>
    @empty
        <p class="text-center text-muted">No announcements created yet</p>
    @endforelse

    <div class="d-flex justify-content-center mt-4">
        {{ $announcements->links() }}
    </div>

    <!-- Create Announcement Modal -->
    <div class="modal fade" id="createAnnouncementModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-megaphone"></i> Create Organization Announcement</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('subadmin.announcements.create') }}" method="POST">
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
                        <div class="mb-3">
                            <label for="target_audience" class="form-label">Target Audience</label>
                            <select class="form-select" id="target_audience" name="target_audience">
                                <option value="all_members">All Organization Members</option>
                                <option value="event_participants">Event Participants Only</option>
                                <option value="registered_only">Registered Members Only</option>
                            </select>
                            <small class="text-muted">Choose who should receive this announcement</small>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="send_notification" name="send_notification" value="1" checked>
                            <label class="form-check-label" for="send_notification">
                                <i class="bi bi-bell"></i> Send notification to selected audience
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
