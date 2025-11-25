@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'User Activity Details')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users') }}" class="nav-item active">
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
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="{{ route('admin.trash.users') }}" class="nav-item">
        <i class="bi bi-trash"></i>
        <span>Trash Management</span>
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
            <h1>User Activity Details</h1>
            <p class="text-muted mb-0">Detailed activity log for {{ $user->full_name ?? $user->name }}</p>
        </div>
        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Users
        </a>
    </div>

    <!-- User Profile Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 text-center">
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}" 
                             class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" 
                             style="width: 100px; height: 100px; font-size: 2rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div class="col-md-10">
                    <h4>{{ $user->full_name ?? $user->name }}</h4>
                    <p class="text-muted mb-2">{{ $user->email }}</p>
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <strong>Role:</strong> 
                            <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                        </div>
                        <div class="col-md-3">
                            <strong>Status:</strong> 
                            @if($user->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($user->status === 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @else
                                <span class="badge bg-danger">{{ ucfirst($user->status) }}</span>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <strong>Course:</strong> {{ $user->course ?? 'N/A' }}
                        </div>
                        <div class="col-md-3">
                            <strong>Batch:</strong> {{ $user->batch_year ?? 'N/A' }}
                        </div>
                    </div>
                    @if($user->organization)
                    <div class="mt-2">
                        <strong>Organization:</strong> {{ $user->organization->name }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_actions'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Actions</p>
                <small class="text-muted">All time</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['logins'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Logins</p>
                <small class="text-muted">Login count</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['events_registered'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Events Registered</p>
                <small class="text-muted">Total events</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['last_login'] ? $stats['last_login']->diffForHumans() : 'Never' }}</h3>
                <p class="text-muted mb-0">Last Login</p>
                <small class="text-muted">
                    {{ $stats['last_login'] ? $stats['last_login']->format('M d, Y h:i A') : 'N/A' }}
                </small>
            </div>
        </div>
    </div>

    <!-- Activity Log Table -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-clock-history"></i> Activity Log</h5>
            
            @if($logs->count() > 0)
            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th>User Agent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td>
                                <strong>{{ $log->created_at->format('M d, Y') }}</strong><br>
                                <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                            </td>
                            <td>
                                @php
                                    $actionBadges = [
                                        'login' => 'bg-success',
                                        'logout' => 'bg-secondary',
                                        'approve_user' => 'bg-primary',
                                        'deactivate_user' => 'bg-warning',
                                        'delete_user' => 'bg-danger',
                                        'create_event' => 'bg-info',
                                        'register_event' => 'bg-success',
                                        'cancel_event' => 'bg-warning',
                                        'update_profile' => 'bg-info',
                                        'change_password' => 'bg-warning',
                                    ];
                                    $badgeClass = $actionBadges[$log->action] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', ucwords($log->action)) }}
                                </span>
                            </td>
                            <td>
                                {{ $log->description ?? '-' }}
                                @if($log->model_type && $log->model_id)
                                    <br><small class="text-muted">
                                        {{ class_basename($log->model_type) }} ID: {{ $log->model_id }}
                                    </small>
                                @endif
                            </td>
                            <td><code>{{ $log->ip_address }}</code></td>
                            <td>
                                <small class="text-muted" title="{{ $log->user_agent }}">
                                    {{ Str::limit($log->user_agent, 30) }}
                                </small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->links() }}
            </div>
            @else
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i> No activity logs found for this user.
            </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-lightning"></i> Quick Actions</h5>
            <div class="d-flex gap-2 mt-3">
                @if($user->status === 'active')
                <form action="{{ route('admin.users.deactivate', $user->id) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-warning" onclick="return confirm('Are you sure you want to deactivate this user?');">
                        <i class="bi bi-x-circle"></i> Deactivate User
                    </button>
                </form>
                @elseif($user->status === 'deactivated')
                <form action="{{ route('admin.users.activate', $user->id) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Activate User
                    </button>
                </form>
                @endif
                
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                    <i class="bi bi-key"></i> Reset Password
                </button>
                
                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#changeRoleModal">
                    <i class="bi bi-person-gear"></i> Change Role
                </button>
            </div>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.users.reset_password', $user->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="resetPasswordModalLabel">Reset Password for {{ $user->full_name ?? $user->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="8">
                            <div class="form-text">Minimum 8 characters</div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Role Modal -->
    <div class="modal fade" id="changeRoleModal" tabindex="-1" aria-labelledby="changeRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.users.update_role', $user->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="changeRoleModalLabel">Change Role for {{ $user->full_name ?? $user->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="alumni" {{ $user->role === 'alumni' ? 'selected' : '' }}>Alumni</option>
                                <option value="sub_admin" {{ $user->role === 'sub_admin' ? 'selected' : '' }}>Sub-Admin</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                        <div class="mb-3" id="organizationField" style="display: {{ $user->role === 'sub_admin' ? 'block' : 'none' }};">
                            <label for="organization_id" class="form-label">Organization</label>
                            <select class="form-select" id="organization_id" name="organization_id">
                                <option value="">Select Organization</option>
                                @foreach(App\Models\Organization::all() as $org)
                                    <option value="{{ $org->id }}" {{ $user->organization_id == $org->id ? 'selected' : '' }}>
                                        {{ $org->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Change Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const orgField = document.getElementById('organizationField');
            
            roleSelect.addEventListener('change', function() {
                if (this.value === 'sub_admin') {
                    orgField.style.display = 'block';
                } else {
                    orgField.style.display = 'none';
                }
            });
        });
    </script>
@endsection
