@extends('layouts.admin')

@section('title', 'Pending Organizations')
@section('page-title', 'Pending Organizations')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pending Organizations</h5>
            <a href="{{ route('admin.organizations.index') }}" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-arrow-left"></i> Back to All
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Contact Email</th>
                        <th>Contact Person</th>
                        <th>Description</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($organizations as $organization)
                        <tr>
                            <td>{{ $organization->name }}</td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $organization->type)) }}</span>
                            </td>
                            <td>{{ $organization->contact_email ?? 'N/A' }}</td>
                            <td>{{ $organization->contact_person ?? 'N/A' }}</td>
                            <td>
                                <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $organization->description }}">
                                    {{ $organization->description ?? 'N/A' }}
                                </div>
                            </td>
                            <td>{{ $organization->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.organizations.show', $organization) }}" class="btn btn-outline-primary" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.organizations.approve', $organization) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-outline-success" title="Approve" onclick="return confirm('Are you sure you want to approve this organization?')">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.organizations.reject', $organization) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-outline-danger" title="Reject" onclick="return confirm('Are you sure you want to reject this organization?')">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No pending organizations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $organizations->links() }}
        </div>
    </div>
</div>
@endsection

