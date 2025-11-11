@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center">
                <a href="{{ route('admin.organizations.index') }}" class="btn btn-secondary mr-3">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Edit Organization</h1>
                    <p class="text-muted">Update organization information</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Organization Details</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.organizations.update', $organization) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="name">Organization Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $organization->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="type">Organization Type *</label>
                            <select class="form-control @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="university" {{ old('type', $organization->type) == 'university' ? 'selected' : '' }}>University</option>
                                <option value="college" {{ old('type', $organization->type) == 'college' ? 'selected' : '' }}>College</option>
                                <option value="department" {{ old('type', $organization->type) == 'department' ? 'selected' : '' }}>Department</option>
                                <option value="office" {{ old('type', $organization->type) == 'office' ? 'selected' : '' }}>Office</option>
                                <option value="organization" {{ old('type', $organization->type) == 'organization' ? 'selected' : '' }}>Organization</option>
                                <option value="other" {{ old('type', $organization->type) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4">{{ old('description', $organization->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="contact_person">Contact Person</label>
                            <input type="text" class="form-control @error('contact_person') is-invalid @enderror" 
                                   id="contact_person" name="contact_person" value="{{ old('contact_person', $organization->contact_person) }}">
                            @error('contact_person')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="contact_email">Contact Email</label>
                            <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                                   id="contact_email" name="contact_email" value="{{ old('contact_email', $organization->contact_email) }}">
                            @error('contact_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="contact_phone">Contact Phone</label>
                            <input type="tel" class="form-control @error('contact_phone') is-invalid @enderror" 
                                   id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $organization->contact_phone) }}">
                            @error('contact_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="3">{{ old('address', $organization->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_approved" 
                                       name="is_approved" value="1" {{ old('is_approved', $organization->is_approved) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_approved">
                                    Organization is approved
                                </label>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Organization
                            </button>
                            <a href="{{ route('admin.organizations.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Organization Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="text-center">
                                <h4 class="font-weight-bold text-primary">{{ $organization->users()->count() }}</h4>
                                <p class="text-muted">Total Users</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h4 class="font-weight-bold text-success">{{ $organization->users()->where('is_approved', true)->count() }}</h4>
                                <p class="text-muted small">Approved</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h4 class="font-weight-bold text-warning">{{ $organization->users()->where('is_approved', false)->count() }}</h4>
                                <p class="text-muted small">Pending</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mt-3">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Organization Info</h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-2">
                        <strong>Created:</strong> {{ $organization->created_at->format('M d, Y') }}
                    </p>
                    <p class="small text-muted mb-2">
                        <strong>Last Updated:</strong> {{ $organization->updated_at->format('M d, Y') }}
                    </p>
                    <p class="small text-muted mb-0">
                        <strong>Status:</strong> 
                        @if($organization->is_approved)
                            <span class="badge badge-success">Approved</span>
                        @else
                            <span class="badge badge-warning">Pending</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection