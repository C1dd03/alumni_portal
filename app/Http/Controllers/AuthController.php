<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route($this->getRedirectRoute());
        }
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Check if user is approved
            if ($user->status !== 'active') {
                Auth::logout();
                return back()->with('error', 'Your account is pending approval or has been deactivated.');
            }

            // Update last login
            $user->update(['last_login_at' => now()]);
            
            // Log activity
            ActivityLog::log('login', 'User logged in');

            return redirect()->intended(route($this->getRedirectRoute()));
        }

        return back()->with('error', 'Invalid credentials.')->onlyInput('email');
    }

    // Show registration form
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'student_number' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'email_alt' => 'nullable|email|max:255',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'course' => 'required|string|max:255',
            'batch_year' => 'required|string|max:4',
            'organization' => 'nullable|string|max:255',
            'employer' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'employment_status' => 'nullable|string|in:employed,unemployed,self-employed,others',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        // Create full name
        $validated['name'] = trim("{$validated['first_name']} {$validated['middle_name']} {$validated['last_name']}");
        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'alumni';
        $validated['status'] = 'pending'; // Requires admin approval

        User::create($validated);

        return redirect()->route('alumni.login')->with('success', 'Registration successful! Please wait for admin approval.');
    }

    // Handle logout
    public function logout(Request $request)
    {
        ActivityLog::log('logout', 'User logged out');
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('alumni.login')->with('success', 'You have been logged out successfully.');
    }

    // Helper to get redirect route based on role
    private function getRedirectRoute()
    {
        $user = Auth::user();
        
        return match($user->role) {
            'admin' => 'admin.dashboard',
            'sub_admin' => 'subadmin.dashboard',
            'alumni' => 'alumni.dashboard',
            default => '/',
        };
    }
}
