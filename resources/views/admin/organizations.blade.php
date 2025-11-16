@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Organization Management')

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
    <a href="{{ route('admin.organizations') }}" class="nav-item active">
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
            <h1>Organization Management</h1>
            <p class="text-muted mb-0">Approve, edit, suspend organizations and monitor their activities</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Organizations</p>
                <small class="text-muted">Active & Verified</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['pending'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Pending Approval</p>
                <small class="text-muted">Requires review</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['suspended'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Suspended</p>
                <small class="text-muted">Policy violations</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $organizations->where('created_at', '>=', now()->subMonth())->count() }}</h3>
                <p class="text-muted mb-0">New This Month</p>
                <small class="text-muted">Recent registrations</small>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($organizations as $org)
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h3>{{ $org->name }}</h3>
                            <p class="text-muted mb-0">Members: {{ $org->members()->count() }}</p>
                            <small class="text-muted">
                                Status: 
                                @if($org->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($org->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($org->status === 'suspended')
                                    <span class="badge bg-danger">Suspended</span>
                                @endif
                            </small>
                        </div>
                        <div class="table-actions">
                            @if($org->status === 'pending')
                                <form action="{{ route('admin.organizations.approve', $org->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn-action btn-edit" title="Approve">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                            @endif
                            
                            @if($org->status === 'active')
                                <form action="{{ route('admin.organizations.suspend', $org->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn-action btn-delete" title="Suspend">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <p class="mt-2 mb-0 small">{{ $org->description }}</p>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">No organizations found</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $organizations->links() }}
    </div>
@endsection
