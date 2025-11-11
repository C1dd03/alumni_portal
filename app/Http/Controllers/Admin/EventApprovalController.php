<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class EventApprovalController extends Controller
{
    public function index()
    {
        $events = Event::with(['organization', 'creator'])
            ->where('status', 'pending')
            ->paginate(10);

        return view('admin.events.pending', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load(['organization', 'creator']);
        return view('admin.events.show', compact('event'));
    }

    public function approve(Event $event)
    {
        $event->update(['status' => 'approved']);

        AuditLog::log('event_approval', "Approved event: {$event->title}", $event);

        return redirect()->route('admin.events.pending')
            ->with('success', 'Event approved successfully.');
    }

    public function reject(Request $request, Event $event)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $event->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        AuditLog::log('event_rejection', "Rejected event: {$event->title}", $event);

        return redirect()->route('admin.events.pending')
            ->with('success', 'Event rejected successfully.');
    }

    public function allEvents()
    {
        $events = Event::with(['organization', 'creator'])
            ->latest()
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function approvedEvents()
    {
        $events = Event::with(['organization', 'creator'])
            ->where('status', 'approved')
            ->latest()
            ->paginate(10);

        return view('admin.events.approved', compact('events'));
    }

    public function rejectedEvents()
    {
        $events = Event::with(['organization', 'creator'])
            ->where('status', 'rejected')
            ->latest()
            ->paginate(10);

        return view('admin.events.rejected', compact('events'));
    }

    public function edit(Event $event)
    {
        $event->load(['organization', 'creator']);
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'venue' => 'required|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'organizer_name' => 'required|string|max:255',
            'organizer_contact' => 'required|string|max:255',
        ]);

        $event->update($validated);

        return redirect()->route('admin.events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        // Delete banner image if exists
        if ($event->banner_image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($event->banner_image);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
    }
}