@extends('layouts.dashboard')

@section('title', 'Organization Profile')

@php
    $sidebarIcon = 'bi-building';
    $sidebarTitle = 'Organization Profile';
@endphp

@section('sidebar')
    <a href="{{ route('subadmin.dashboard') }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('subadmin.profile') }}" class="active">
        <i class="bi bi-building"></i>
        <span>Organization Profile</span>
    </a>
    <a href="{{ route('subadmin.members') }}">
        <i class="bi bi-people"></i>
        <span>Members</span>
    </a>
    <a href="{{ route('subadmin.events') }}">
        <i class="bi bi-calendar-event"></i>
        <span>Events</span>
    </a>
    <a href="{{ route('subadmin.university_events') }}">
        <i class="bi bi-calendar-plus"></i>
        <span>University Events</span>
    </a>
    <a href="{{ route('subadmin.attendance') }}">
        <i class="bi bi-clipboard-check"></i>
        <span>Attendance</span>
    </a>
    <a href="{{ route('subadmin.announcements') }}">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('subadmin.reports') }}">
        <i class="bi bi-graph-up"></i>
        <span>Reports</span>
    </a>
@endsection

@section('content')
    <div class="main-header">
        <h1><i class="bi bi-building"></i> Organization Profile</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('subadmin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-12 text-center mb-4">
                        @if($organization->logo)
                            <img src="{{ asset('storage/' . $organization->logo) }}" alt="Logo" class="rounded" style="max-width: 200px; max-height: 200px;">
                        @else
                            <div class="bg-light rounded d-inline-flex align-items-center justify-content-center" style="width: 200px; height: 200px;">
                                <i class="bi bi-building" style="font-size: 4rem; color: #ccc;"></i>
                            </div>
                        @endif
                        <div class="mt-3">
                            <label for="logo" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-upload"></i> Upload Logo
                            </label>
                            <input type="file" id="logo" name="logo" accept="image/*" style="display: none;">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Organization Name *</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $organization->name) }}" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <input type="text" class="form-control" value="{{ ucfirst($organization->status) }}" disabled>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="4">{{ old('description', $organization->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Email</label>
                        <input type="email" class="form-control" name="contact_email" value="{{ old('contact_email', $organization->contact_email) }}">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Phone</label>
                        <input type="text" class="form-control" name="contact_phone" value="{{ old('contact_phone', $organization->contact_phone) }}">
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Created:</strong> {{ $organization->created_at->format('F d, Y') }}</p>
                        <p><strong>Last Updated:</strong> {{ $organization->updated_at->format('F d, Y h:i A') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total Members:</strong> {{ $organization->members->count() }}</p>
                        <p><strong>Total Events:</strong> {{ $organization->events->count() }}</p>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
