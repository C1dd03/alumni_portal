<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Announcement;
use App\Models\EventParticipant;
use App\Models\ActivityLog;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AlumniController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $stats = [
            'total_events' => $user->eventParticipations()->count(),
            'organizations_following' => 1, // Based on organization membership
            'profile_completion' => $this->calculateProfileCompletion($user),
            'unread_announcements' => 3, // Implement notification tracking
        ];

        $upcomingEvents = Event::where('status', 'approved')
            ->where('event_date', '>', now())
            ->latest()
            ->take(5)
            ->get();

        $announcements = Announcement::where('status', 'active')
            ->whereIn('type', ['global', 'organization'])
            ->latest()
            ->take(5)
            ->get();

        return view('alumni.dashboard', compact('stats', 'upcomingEvents', 'announcements'));
    }

    // Profile Management
    public function profile()
    {
        $user = Auth::user();
        
        return view('alumni.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'employer' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'employment_status' => 'nullable|string',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        // Update full name
        $validated['name'] = trim("{$validated['first_name']} {$validated['middle_name']} {$validated['last_name']}");

        $user->update($validated);
        
        ActivityLog::log('update_profile', "Updated personal profile");
        
        return back()->with('success', 'Profile updated successfully.');
    }

    // My Events
    public function myEvents()
    {
        $user = Auth::user();
        $registeredEvents = $user->eventParticipations()
            ->with('event')
            ->where('status', 'registered')
            ->latest()
            ->paginate(15);

        return view('alumni.my_events', compact('registeredEvents'));
    }

    // Event History
    public function eventHistory()
    {
        $user = Auth::user();
        $pastEvents = $user->eventParticipations()
            ->with('event')
            ->whereIn('status', ['attended', 'absent'])
            ->latest()
            ->paginate(15);

        return view('alumni.event_history', compact('pastEvents'));
    }

    // Browse and Register for Events
    public function browseEvents(Request $request)
    {
        $query = Event::where('status', 'approved')
            ->where('event_date', '>', now())
            ->whereIn('type', ['university', 'organization'])
            ->with('organization');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('event_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('event_date', '<=', $request->end_date);
        }

        $events = $query->latest()->paginate(15)->withQueryString();

        $organizations = Organization::orderBy('name')->get();

        return view('alumni.browse_events', compact('events', 'organizations'));
    }

    public function registerForEvent($id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        // Only allow registration for approved upcoming events
        if ($event->status !== 'approved' || $event->event_date <= now()) {
            return back()->with('error', 'This event is not available for registration.');
        }

        // Check if already registered
        if ($user->eventParticipations()->where('event_id', $id)->exists()) {
            return back()->with('error', 'You are already registered for this event.');
        }

        EventParticipant::create([
            'event_id' => $id,
            'user_id' => $user->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        ActivityLog::log('register_event', "Registered for event: {$event->title}", 'Event', $event->id);

        return back()->with('success', 'Successfully registered for the event.');
    }

    public function cancelRegistration($id)
    {
        $participant = EventParticipant::where('event_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $participant->update(['status' => 'cancelled']);

        ActivityLog::log('cancel_event', "Cancelled event registration", 'EventParticipant', $participant->id);

        return back()->with('success', 'Event registration cancelled.');
    }

    // Announcements
    public function announcements()
    {
        $announcements = Announcement::where('status', 'active')
            ->whereIn('type', ['global', 'organization'])
            ->latest()
            ->paginate(15);

        return view('alumni.announcements', compact('announcements'));
    }

    // Sponsorships
    public function sponsorships(Request $request)
    {
        // Get events available for sponsorship
        $query = Event::where('status', 'approved')
            ->where('event_date', '>', now())
            ->whereIn('type', ['university', 'organization'])
            ->with('organization');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('event_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('event_date', '<=', $request->end_date);
        }

        $events = $query->latest()->get();

        // Get user's donations (assuming we'll create this model)
        // For now, return empty collection
        $donations = collect([]);

        $organizations = Organization::orderBy('name')->get();

        return view('alumni.sponsorships', compact('events', 'donations', 'organizations'));
    }

    public function storeSponsorship(Request $request, $eventId)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'message' => 'nullable|string|max:1000',
            'proof_of_payment' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $event = Event::findOrFail($eventId);
        $user = Auth::user();

        // Only allow sponsorship for approved upcoming events
        if ($event->status !== 'approved' || $event->event_date <= now()) {
            return back()->with('error', 'This event is not available for sponsorship.');
        }

        // Handle proof of payment upload
        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('sponsorship_proofs', 'public');
            $validated['proof_of_payment'] = $path;
        }

        // For now, we'll log this as an activity
        // In production, you would create a Sponsorship model and save to database
        ActivityLog::log(
            'event_sponsorship', 
            "Sponsored event '{$event->title}' with amount: ₱" . number_format($validated['amount'], 2),
            'Event',
            $event->id
        );

        return back()->with('success', 'Thank you for your sponsorship! Your donation has been submitted for confirmation.');
    }

    // Helper: Calculate profile completion
    private function calculateProfileCompletion($user)
    {
        $fields = [
            'first_name', 'last_name', 'email', 'contact_number',
            'address', 'course', 'batch_year', 'employer', 'position'
        ];

        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($user->$field)) {
                $filled++;
            }
        }

        return round(($filled / count($fields)) * 100);
    }

    // Change Password
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->update(['password' => Hash::make($validated['password'])]);
        
        ActivityLog::log('change_password', 'Changed own password');
        
        return back()->with('success', 'Password changed successfully.');
    }
}
