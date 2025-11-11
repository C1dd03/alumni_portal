<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::approved()
            ->upcoming()
            ->with(['organization', 'creator'])
            ->withCount('registrations')
            ->latest('start_date')
            ->paginate(12);

        $registeredEventIds = Auth::user()
            ->registeredEvents()
            ->wherePivot('status', 'registered')
            ->pluck('events.id')
            ->toArray();

        return view('alumni.events.index', compact('events', 'registeredEventIds'));
    }

    public function show(Event $event)
    {
        if (!$event->isApproved()) {
            abort(404);
        }

        $isRegistered = Auth::user()
            ->registeredEvents()
            ->where('events.id', $event->id)
            ->wherePivot('status', 'registered')
            ->exists();

        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->first();

        $event->load(['organization', 'creator', 'registrations.user']);

        return view('alumni.events.show', compact('event', 'isRegistered', 'registration'));
    }

    public function register(Event $event)
    {
        if (!$event->isApproved()) {
            return back()->with('error', 'This event is not available for registration.');
        }

        if ($event->isFull()) {
            return back()->with('error', 'This event is full.');
        }

        $user = Auth::user();

        // Check if already registered
        $existing = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing && $existing->status === 'registered') {
            return back()->with('error', 'You are already registered for this event.');
        }

        if ($existing) {
            $existing->update(['status' => 'registered']);
        } else {
            EventRegistration::create([
                'event_id' => $event->id,
                'user_id' => $user->id,
                'status' => 'registered',
            ]);
        }

        AuditLog::log('event_registration', "Registered for event: {$event->title}", $event);

        return back()->with('success', 'Successfully registered for the event!');
    }

    public function unregister(Event $event)
    {
        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($registration) {
            $registration->update(['status' => 'cancelled']);
            
            AuditLog::log('event_unregistration', "Cancelled registration for event: {$event->title}", $event);
            
            return back()->with('success', 'Registration cancelled successfully.');
        }

        return back()->with('error', 'You are not registered for this event.');
    }
}

