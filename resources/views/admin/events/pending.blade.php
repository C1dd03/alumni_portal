@extends('layouts.admin')

@section('title', 'Pending Events')
@section('page-title', 'Pending Event Approvals')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Pending Event Approvals</h1>
                    <p class="text-muted">Review and approve events created by sub-admins</p>
                </div>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to All Events
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pending Events ({{ $events->total() }} total)</h6>
        </div>
        <div class="card-body">
            @if($events->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Organization</th>
                                <th>Start Date</th>
                                <th>Venue</th>
                                <th>Created By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                                <tr>
                                    <td>
                                        <strong>{{ $event->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($event->description, 50) }}</small>
                                    </td>
                                    <td>{{ $event->organization->name ?? 'N/A' }}</td>
                                    <td>{{ $event->start_date->format('M d, Y H:i') }}</td>
                                    <td>{{ $event->venue }}</td>
                                    <td>{{ $event->creator->full_name ?? 'N/A' }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('admin.events.approve', $event) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success" title="Approve" onclick="return confirm('Approve this event?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.events.reject', $event) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-danger" title="Reject" onclick="return confirm('Reject this event?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $events->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-check fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">No pending events found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

