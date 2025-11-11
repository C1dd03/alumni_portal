<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $upcomingEvents = Event::approved()
            ->upcoming()
            ->with(['organization', 'creator'])
            ->withCount('registrations')
            ->latest('start_date')
            ->take(6)
            ->get();

        $announcements = Announcement::forRole('alumni')
            ->with('poster')
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->take(5)
            ->get();

        $myRegistrations = $user->registeredEvents()
            ->wherePivot('status', 'registered')
            ->approved()
            ->upcoming()
            ->with('organization')
            ->latest('start_date')
            ->take(5)
            ->get();

        $stats = [
            'registered_events' => $user->eventRegistrations()->where('status', 'registered')->count(),
            'upcoming_events' => Event::approved()->upcoming()->count(),
            'announcements' => Announcement::forRole('alumni')->count(),
        ];

        return view('alumni.dashboard', compact('upcomingEvents', 'announcements', 'myRegistrations', 'stats'));
    }
}

