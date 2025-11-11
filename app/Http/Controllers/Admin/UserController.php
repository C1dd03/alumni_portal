<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Organization;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['organization', 'alumniProfile']);

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by approval status
        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved');
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10);
        $organizations = Organization::where('is_approved', true)->get();

        return view('admin.users.index', compact('users', 'organizations'));
    }

    public function create()
    {
        $organizations = Organization::where('is_approved', true)->get();
        return view('admin.users.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,sub_admin,alumni',
            'organization_id' => 'nullable|exists:organizations,id',
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'organization_id' => $validated['organization_id'],
            'is_approved' => true, // Admin-created users are auto-approved
        ]);

        AuditLog::log('user_creation', "Created user: {$user->email} (Role: {$user->role})", $user);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load(['organization', 'alumniProfile']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $organizations = Organization::where('is_approved', true)->get();
        return view('admin.users.edit', compact('user', 'organizations'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,sub_admin,alumni',
            'organization_id' => 'nullable|exists:organizations,id',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $updateData = [
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'organization_id' => $validated['organization_id'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Delete user's alumni profile if exists
        if ($user->alumniProfile) {
            $user->alumniProfile->delete();
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function approve(User $user)
    {
        $user->update(['is_approved' => true]);

        AuditLog::log('user_approval', "Approved user: {$user->email}", $user);

        return redirect()->back()
            ->with('success', 'User approved successfully.');
    }

    public function reject(User $user)
    {
        $user->update(['is_approved' => false]);

        AuditLog::log('user_rejection', "Rejected user: {$user->email}", $user);

        return redirect()->back()
            ->with('success', 'User rejected successfully.');
    }

    public function pending()
    {
        $users = User::where('is_approved', false)
            ->with(['organization', 'alumniProfile'])
            ->paginate(10);

        return view('admin.users.pending', compact('users'));
    }

    public function assignToOrganization(Request $request, User $user)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
        ]);

        $user->update(['organization_id' => $validated['organization_id']]);

        return redirect()->back()
            ->with('success', 'User assigned to organization successfully.');
    }
}