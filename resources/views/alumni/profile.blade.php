@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'MY ALUMNI PROFILE'])

@section('title', 'Update Profile')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item active">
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
    <a href="{{ route('alumni.announcements') }}" class="nav-item">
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
        <h1>Update Profile</h1>
        <p class="text-muted mb-0">Manage your personal information</p>
    </div>

    <div class="profile-card">
        <div class="profile-avatar">
            <i class="bi bi-person-fill"></i>
        </div>
        <h3>{{ $user->full_name }}</h3>
        <p class="text-muted">Class of {{ $user->batch_year ?? 'N/A' }}</p>
        <p class="text-muted">{{ $user->course ?? 'N/A' }}</p>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="stats-card">
                <h4>Personal Information</h4>
                <form action="{{ route('alumni.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="middle_name" class="form-label">Middle Name</label>
                            <input type="text" class="form-control" id="middle_name" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="contact_number" class="form-label">Contact Number</label>
                            <input type="tel" class="form-control" id="contact_number" name="contact_number" value="{{ old('contact_number', $user->contact_number) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $user->address) }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="employer" class="form-label">Current Employer</label>
                            <input type="text" class="form-control" id="employer" name="employer" value="{{ old('employer', $user->employer) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="position" class="form-label">Position</label>
                            <input type="text" class="form-control" id="position" name="position" value="{{ old('position', $user->position) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="employment_status" class="form-label">Employment Status</label>
                        <select class="form-select" id="employment_status" name="employment_status">
                            <option value="">Select Status</option>
                            <option value="employed" {{ $user->employment_status === 'employed' ? 'selected' : '' }}>Employed</option>
                            <option value="unemployed" {{ $user->employment_status === 'unemployed' ? 'selected' : '' }}>Unemployed</option>
                            <option value="self-employed" {{ $user->employment_status === 'self-employed' ? 'selected' : '' }}>Self-Employed</option>
                            <option value="others" {{ $user->employment_status === 'others' ? 'selected' : '' }}>Others</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="profile_picture" class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="bi bi-check-circle"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
