<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\AlumniProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $user->load('alumniProfile');
        
        return view('alumni.profile.show', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        $user->load('alumniProfile');
        
        return view('alumni.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        // Validate user data
        $userData = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        // Validate alumni profile data
        $profileData = $request->validate([
            'student_number' => 'nullable|string|max:50',
            'course' => 'nullable|string|max:255',
            'batch' => 'nullable|string|max:50',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'email_alt' => 'nullable|email|max:255',
            'employer' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'employment_status' => 'nullable|in:employed,unemployed,self-employed,others',
            'bio' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // Update user data
        $user->update($userData);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->alumniProfile && $user->alumniProfile->profile_photo) {
                Storage::disk('public')->delete($user->alumniProfile->profile_photo);
            }
            
            $profileData['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Update or create alumni profile
        if ($user->alumniProfile) {
            $user->alumniProfile->update($profileData);
        } else {
            $profileData['user_id'] = $user->id;
            AlumniProfile::create($profileData);
        }

        return redirect()->route('alumni.profile.show')
            ->with('success', 'Profile updated successfully.');
    }

    public function create()
    {
        $user = auth()->user();
        
        if ($user->alumniProfile) {
            return redirect()->route('alumni.profile.edit');
        }
        
        return view('alumni.profile.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Check if profile already exists
        if ($user->alumniProfile) {
            return redirect()->route('alumni.profile.show')
                ->with('error', 'Profile already exists.');
        }

        $validated = $request->validate([
            'student_number' => 'nullable|string|max:50',
            'course' => 'nullable|string|max:255',
            'batch' => 'nullable|string|max:50',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'email_alt' => 'nullable|email|max:255',
            'employer' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'employment_status' => 'nullable|in:employed,unemployed,self-employed,others',
            'bio' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $validated['user_id'] = $user->id;
        AlumniProfile::create($validated);

        return redirect()->route('alumni.profile.show')
            ->with('success', 'Profile created successfully.');
    }

    public function destroyPhoto()
    {
        $user = auth()->user();
        
        if ($user->alumniProfile && $user->alumniProfile->profile_photo) {
            Storage::disk('public')->delete($user->alumniProfile->profile_photo);
            $user->alumniProfile->update(['profile_photo' => null]);
            
            return redirect()->back()
                ->with('success', 'Profile photo removed successfully.');
        }

        return redirect()->back()
            ->with('error', 'No profile photo to remove.');
    }
}