<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AnnouncementController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $user = Auth::user();
        $announcements = Announcement::forRole($user->role)
            ->with('poster')
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->paginate(15);

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        $this->authorize('create', Announcement::class);
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Announcement::class);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'role_visibility' => 'required|in:all,admin,sub_admin,alumni',
            'is_pinned' => 'nullable|boolean',
        ]);

        $announcement = Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'posted_by' => Auth::id(),
            'role_visibility' => $request->role_visibility,
            'is_pinned' => $request->has('is_pinned'),
        ]);

        AuditLog::log('announcement_creation', "Created announcement: {$announcement->title}", $announcement);

        $redirectRoute = Auth::user()->role === 'admin' 
            ? 'admin.announcements.index' 
            : 'subadmin.announcements.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Announcement created successfully.');
    }

    public function show(Announcement $announcement)
    {
        $user = Auth::user();
        
        if (!$announcement->isVisibleTo($user->role)) {
            abort(403);
        }

        $announcement->load('poster');
        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        $this->authorize('update', $announcement);
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->authorize('update', $announcement);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'role_visibility' => 'required|in:all,admin,sub_admin,alumni',
            'is_pinned' => 'nullable|boolean',
        ]);

        $announcement->update([
            'title' => $request->title,
            'content' => $request->content,
            'role_visibility' => $request->role_visibility,
            'is_pinned' => $request->has('is_pinned'),
        ]);

        AuditLog::log('announcement_update', "Updated announcement: {$announcement->title}", $announcement);

        $redirectRoute = Auth::user()->role === 'admin' 
            ? 'admin.announcements.index' 
            : 'subadmin.announcements.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorize('delete', $announcement);

        AuditLog::log('announcement_deletion', "Deleted announcement: {$announcement->title}", $announcement);

        $announcement->delete();

        $redirectRoute = Auth::user()->role === 'admin' 
            ? 'admin.announcements.index' 
            : 'subadmin.announcements.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Announcement deleted successfully.');
    }
}

