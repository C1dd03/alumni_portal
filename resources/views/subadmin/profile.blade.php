@extends('layouts.dashboard', ['sidebarIcon' => 'bi-building', 'sidebarTitle' => 'ORGANIZATION ADMIN'])

@section('title', 'Organization Profile')

@section('sidebar')
    @include('subadmin.partials.sidebar')
@endsection

@section('content')
    <div class="dashboard-header">
        <h1><i class="bi bi-building"></i> Organization Profile</h1>
        <p class="text-muted mb-0">Manage your organization information and settings</p>
    </div>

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

                <h5 class="mt-4 mb-3"><i class="bi bi-link-45deg"></i> Social Media Links</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-globe"></i> Website</label>
                        <input type="url" class="form-control" name="website" value="{{ old('website', $organization->website) }}" placeholder="https://example.com">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-facebook"></i> Facebook</label>
                        <input type="text" class="form-control" name="facebook" value="{{ old('facebook', $organization->facebook) }}" placeholder="facebook.com/yourpage">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-twitter"></i> Twitter</label>
                        <input type="text" class="form-control" name="twitter" value="{{ old('twitter', $organization->twitter) }}" placeholder="@yourhandle">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-instagram"></i> Instagram</label>
                        <input type="text" class="form-control" name="instagram" value="{{ old('instagram', $organization->instagram) }}" placeholder="@yourhandle">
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
