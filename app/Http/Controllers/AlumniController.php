<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Announcement;
use App\Models\EventParticipant;
use App\Models\ActivityLog;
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
            ->where(function($query) use ($user) {
                $query->where('type', 'global')
                      ->orWhere('organization_id', $user->organization_id);
            })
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
    public function browseEvents()
    {
        $user = Auth::user();
        $events = Event::where('status', 'approved')
            ->where('event_date', '>', now())
            ->where(function($query) use ($user) {
                $query->where('type', 'university')
                      ->orWhere('organization_id', $user->organization_id);
            })
            ->latest()
            ->paginate(15);

        return view('alumni.browse_events', compact('events'));
    }

    public function registerForEvent($id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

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
        $user = Auth::user();
        $announcements = Announcement::where('status', 'active')
            ->where(function($query) use ($user) {
                $query->where('type', 'global')
                      ->orWhere('organization_id', $user->organization_id);
            })
            ->latest()
            ->paginate(15);

        return view('alumni.announcements', compact('announcements'));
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
