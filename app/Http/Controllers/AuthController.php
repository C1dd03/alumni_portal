<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Show registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration
   public function register(Request $request)
{
    $request->validate([
        'first_name' => 'required|string|max:255',
        'middle_name' => 'nullable|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
        ],

        // Alumni profile fields
        'student_number' => 'nullable|string|max:255',
        'contact_number' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'email_alt' => 'nullable|email|max:255',
        'profile_picture' => 'nullable|image|max:2048',
        'course' => 'nullable|string|max:255',
        'batch_year' => 'nullable|string|max:255',
        'organization' => 'nullable|string|max:255',
        'employer' => 'nullable|string|max:255',
        'position' => 'nullable|string|max:255',
        'employment_status' => 'nullable|string|in:employed,unemployed,self-employed,others',
    ], [
        'password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
    ]);

    // Handle profile picture upload
    $profilePath = null;
    if ($request->hasFile('profile_picture')) {
        $profilePath = $request->file('profile_picture')->store('profile_pictures', 'public');
    }

    // Create user with Phase 2 requirements
    $user = User::create([
        'first_name' => $request->first_name,
        'middle_name' => $request->middle_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'alumni',
        'is_approved' => false,
        'organization_id' => null,
    ]);

    // Create alumni profile
    $user->alumniProfile()->create([
        'user_id' => $user->id,
        'student_number' => $request->student_number,
        'contact_number' => $request->contact_number,
        'address' => $request->address,
        'email_alt' => $request->email_alt,
        'profile_photo' => $profilePath,
        'course' => $request->course,
        'batch' => $request->batch_year,
        'employer' => $request->employer,
        'position' => $request->position,
        'employment_status' => $request->employment_status,
    ]);

    AuditLog::log('user_registration', "New alumni registration: {$user->email}", $user, $user->id);

    return redirect()->route('alumni.login')->with('success', 'Registration submitted — waiting for admin approval.');
}




    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check if approved
            if (!$user->is_approved) {
                Auth::logout();
                return back()->with('error', 'Your account is not yet approved by admin.');
            }

            AuditLog::log('user_login', "User logged in: {$user->email}", $user);

            // Redirect based on role
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'sub_admin':
                    return redirect()->route('subadmin.dashboard');
                default:
                    return redirect()->route('alumni.dashboard');
            }
        }

        return back()->with('error', 'Invalid credentials.');
    }

    // Handle logout
    public function logout()
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::log('user_logout', "User logged out: {$user->email}", $user);
        }
        Auth::logout();
        return redirect()->route('alumni.login')->with('success', 'You have been logged out.');
    }
}
