@extends('layouts.admin')

@section('title', 'Announcements')
@section('page-title', 'Announcements')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Announcements</h1>
                <p class="text-muted">Manage system announcements</p>
            </div>
            @can('create', App\Models\Announcement::class)
                <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Announcement
                </a>
            @endcan
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            @if($announcements->count() > 0)
                <div class="list-group">
                    @foreach($announcements as $announcement)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        @if($announcement->is_pinned)
                                            <i class="fas fa-thumbtack text-warning me-2"></i>
                                        @endif
                                        <h5 class="mb-0">
                                            <a href="{{ route('admin.announcements.show', $announcement) }}" class="text-decoration-none">
                                                {{ $announcement->title }}
                                            </a>
                                        </h5>
                                    </div>
                                    <p class="text-muted mb-2">{{ \Illuminate\Support\Str::limit($announcement->content, 150) }}</p>
                                    <small class="text-muted">
                                        Posted by {{ $announcement->poster->full_name ?? 'System' }} on 
                                        {{ $announcement->created_at->format('M d, Y H:i') }}
                                        | Visibility: {{ ucfirst(str_replace('_', ' ', $announcement->role_visibility)) }}
                                    </small>
                                </div>
                                <div class="btn-group ms-3">
                                    <a href="{{ route('admin.announcements.show', $announcement) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('update', $announcement)
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $announcement)
                                        <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this announcement?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $announcements->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-bullhorn fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">No announcements found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

