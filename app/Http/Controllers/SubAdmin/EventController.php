<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $organization = $user->organization;

        $stats = [
            'total_events' => Event::where('created_by', $user->id)->count(),
            'pending_events' => Event::where('created_by', $user->id)->where('status', 'pending')->count(),
            'approved_events' => Event::where('created_by', $user->id)->where('status', 'approved')->count(),
            'rejected_events' => Event::where('created_by', $user->id)->where('status', 'rejected')->count(),
        ];

        $recentEvents = Event::where('created_by', $user->id)
            ->with('registrations')
            ->latest()
            ->take(5)
            ->get();

        return view('subadmin.dashboard', compact('stats', 'recentEvents', 'organization'));
    }

    public function index()
    {
        $events = Event::where('created_by', Auth::id())
            ->with(['organization', 'registrations'])
            ->withCount('registrations')
            ->latest()
            ->paginate(15);

        return view('subadmin.events.index', compact('events'));
    }

    public function create()
    {
        $organization = Auth::user()->organization;
        return view('subadmin.events.create', compact('organization'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'venue' => 'required|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'organizer_name' => 'required|string|max:255',
            'organizer_contact' => 'required|string|max:255',
            'banner_image' => 'nullable|image|max:5120', // 5MB max
        ]);

        $bannerPath = null;
        if ($request->hasFile('banner_image')) {
            $bannerPath = $request->file('banner_image')->store('event_banners', 'public');
        }

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'venue' => $request->venue,
            'capacity' => $request->capacity,
            'organizer_name' => $request->organizer_name,
            'organizer_contact' => $request->organizer_contact,
            'organization_id' => Auth::user()->organization_id,
            'created_by' => Auth::id(),
            'status' => 'pending',
            'banner_image' => $bannerPath,
        ]);

        AuditLog::log('event_creation', "Created event: {$event->title}", $event);

        return redirect()->route('subadmin.events.index')
            ->with('success', 'Event created successfully. Waiting for admin approval.');
    }

    public function show(Event $event)
    {
        if ($event->created_by !== Auth::id()) {
            abort(403);
        }

        $event->load(['organization', 'registrations.user', 'creator']);
        
        return view('subadmin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        if ($event->created_by !== Auth::id()) {
            abort(403);
        }

        if ($event->status === 'approved') {
            return back()->with('error', 'Approved events cannot be edited. Contact admin for changes.');
        }

        $organization = Auth::user()->organization;
        return view('subadmin.events.edit', compact('event', 'organization'));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->created_by !== Auth::id()) {
            abort(403);
        }

        if ($event->status === 'approved') {
            return back()->with('error', 'Approved events cannot be edited.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'venue' => 'required|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'organizer_name' => 'required|string|max:255',
            'organizer_contact' => 'required|string|max:255',
            'banner_image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('banner_image')) {
            if ($event->banner_image) {
                Storage::disk('public')->delete($event->banner_image);
            }
            $bannerPath = $request->file('banner_image')->store('event_banners', 'public');
            $event->banner_image = $bannerPath;
        }

        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'venue' => $request->venue,
            'capacity' => $request->capacity,
            'organizer_name' => $request->organizer_name,
            'organizer_contact' => $request->organizer_contact,
            'status' => 'pending', // Reset to pending after edit
        ]);

        AuditLog::log('event_update', "Updated event: {$event->title}", $event);

        return redirect()->route('subadmin.events.index')
            ->with('success', 'Event updated successfully. Waiting for admin approval.');
    }

    public function destroy(Event $event)
    {
        if ($event->created_by !== Auth::id()) {
            abort(403);
        }

        if ($event->registrations()->count() > 0) {
            return back()->with('error', 'Cannot delete event with existing registrations.');
        }

        if ($event->banner_image) {
            Storage::disk('public')->delete($event->banner_image);
        }

        AuditLog::log('event_deletion', "Deleted event: {$event->title}", $event);

        $event->delete();

        return redirect()->route('subadmin.events.index')
            ->with('success', 'Event deleted successfully.');
    }
}

