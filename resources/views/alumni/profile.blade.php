@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'ALUMNI PORTAL'])

@section('title', 'My Profile')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-house-door"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item active">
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
    <a href="{{ route('alumni.announcements') }}" class="nav-item">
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
                <i class="bi bi-person-circle"></i>
                My Profile
            </h1>
            <p class="page-subtitle">Manage your personal information and keep your profile up to date</p>
        </div>
    </div>

    <!-- Profile Overview Card -->
    <div class="alumni-profile-overview">
        <div class="profile-avatar-section">
            <div class="profile-avatar-large">
                @if($user->profile_picture)
                    <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile Picture">
                @else
                    <i class="bi bi-person-fill"></i>
                @endif
            </div>
            <div class="profile-info">
                <h2 class="profile-name">{{ $user->full_name }}</h2>
                <p class="profile-meta">
                    <span class="profile-badge">Class of {{ $user->batch_year ?? 'N/A' }}</span>
                    <span class="profile-badge">{{ $user->course ?? 'N/A' }}</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Profile Form -->
    <div class="alumni-form-card">
        <form action="{{ route('alumni.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Personal Information Section -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="bi bi-person"></i>
                    Personal Information
                </h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name" class="form-label">First Name <span class="required">*</span></label>
                        <input type="text" class="form-input" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="middle_name" class="form-label">Middle Name</label>
                        <input type="text" class="form-input" id="middle_name" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}">
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="form-label">Last Name <span class="required">*</span></label>
                        <input type="text" class="form-input" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                    </div>
                </div>
            </div>

            <!-- Contact Information Section -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="bi bi-telephone"></i>
                    Contact Information
                </h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input type="tel" class="form-input" id="contact_number" name="contact_number" value="{{ old('contact_number', $user->contact_number) }}">
                    </div>
                    <div class="form-group">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-input" id="address" name="address" value="{{ old('address', $user->address) }}">
                    </div>
                </div>
            </div>

            <!-- Employment Information Section -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="bi bi-briefcase"></i>
                    Employment Information
                </h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="employer" class="form-label">Current Employer</label>
                        <input type="text" class="form-input" id="employer" name="employer" value="{{ old('employer', $user->employer) }}">
                    </div>
                    <div class="form-group">
                        <label for="position" class="form-label">Position</label>
                        <input type="text" class="form-input" id="position" name="position" value="{{ old('position', $user->position) }}">
                    </div>
                    <div class="form-group">
                        <label for="employment_status" class="form-label">Employment Status</label>
                        <select class="form-input" id="employment_status" name="employment_status">
                            <option value="">Select Status</option>
                            <option value="employed" {{ $user->employment_status === 'employed' ? 'selected' : '' }}>Employed</option>
                            <option value="unemployed" {{ $user->employment_status === 'unemployed' ? 'selected' : '' }}>Unemployed</option>
                            <option value="self-employed" {{ $user->employment_status === 'self-employed' ? 'selected' : '' }}>Self-Employed</option>
                            <option value="others" {{ $user->employment_status === 'others' ? 'selected' : '' }}>Others</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Profile Picture Section -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="bi bi-image"></i>
                    Profile Picture
                </h3>
                <div class="form-group">
                    <label for="profile_picture" class="form-label">Upload New Picture</label>
                    <input type="file" class="form-input" id="profile_picture" name="profile_picture" accept="image/*">
                    <small class="form-help">Recommended: Square image, at least 400x400px</small>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn-primary-action">
                    <i class="bi bi-check-circle"></i>
                    Save Changes
                </button>
                <a href="{{ route('alumni.dashboard') }}" class="btn-secondary-action">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
