@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Member Management')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Member Management</h1>
            <p class="text-muted mb-0">View, track, and assist alumni members affiliated with your organization</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $members->total() }}</h3>
                <p class="text-muted mb-0">Total Members</p>
                <small class="text-muted">In organization</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $members->where('status', 'active')->count() }}</h3>
                <p class="text-muted mb-0">Active Members</p>
                <small class="text-muted">Currently active</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $organization->name }}</h3>
                <p class="text-muted mb-0">Organization</p>
                <small class="text-muted">{{ ucfirst($organization->status) }}</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $members->where('created_at', '>=', now()->subMonth())->count() }}</h3>
                <p class="text-muted mb-0">New This Month</p>
                <small class="text-muted">Recent members</small>
            </div>
        </div>
    </div>

    <div class="member-table">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>#{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $member->full_name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->course ?? 'N/A' }}</td>
                            <td>{{ $member->batch_year ?? 'N/A' }}</td>
                            <td>
                                @if($member->status === 'active')
                                    <span class="member-status active">Active</span>
                                @elseif($member->status === 'pending')
                                    <span class="member-status pending">Pending</span>
                                @else
                                    <span class="member-status inactive">{{ ucfirst($member->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No members found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $members->links() }}
        </div>
    </div>
@endsection
