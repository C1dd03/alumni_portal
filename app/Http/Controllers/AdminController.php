<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'pending_users' => User::where('is_approved', false)->count(),
            'approved_users' => User::where('is_approved', true)->count(),
            'total_organizations' => Organization::count(),
            'pending_organizations' => Organization::where('is_approved', false)->count(),
            'approved_organizations' => Organization::where('is_approved', true)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Display users management page
     */
    public function users(Request $request)
    {
        $query = User::with('organization');

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by approval status (handle both 'status' and 'is_approved' parameters)
        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved');
        } elseif ($request->filled('is_approved')) {
            $query->where('is_approved', $request->is_approved === 'approved');
        }

        // Filter by organization (handle both 'organization' and 'organization_id' parameters)
        if ($request->filled('organization')) {
            $query->where('organization_id', $request->organization);
        } elseif ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        // Search by name (first/middle/last) or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20);
        $organizations = Organization::where('is_approved', true)->get();

        return view('admin.users', compact('users', 'organizations'));
    }

    /**
     * Show create sub-admin form
     */
    public function createSubAdmin()
    {
        $organizations = Organization::where('is_approved', true)->get();
        return view('admin.users-create-subadmin', compact('organizations'));
    }

    /**
     * Store new sub-admin
     */
    public function storeSubAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'organization_id' => 'nullable|exists:organizations,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'sub_admin',
            'is_approved' => true,
            'organization_id' => $request->organization_id,
        ]);

        return redirect()->route('admin.users', ['role' => 'sub_admin'])
                         ->with('success', 'Sub-admin created and approved successfully.');
    }

    /**
     * Approve a user
     */
    public function approveUser(User $user)
    {
        $user->update(['is_approved' => true]);
        
        return redirect()->back()->with('success', 'User approved successfully.');
    }

    /**
     * Deactivate a user
     */
    public function deactivateUser(User $user)
    {
        $user->update(['is_approved' => false]);
        
        return redirect()->back()->with('success', 'User deactivated successfully.');
    }

    /**
     * Delete a user
     */
    public function deleteUser(User $user)
    {
        $user->delete();
        
        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    /**
     * Display organizations management page
     */
    public function organizations(Request $request)
    {
        $query = Organization::query();

        // Filter by approval status (handle both 'status' and 'is_approved' parameters)
        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved');
        } elseif ($request->filled('is_approved')) {
            $query->where('is_approved', $request->is_approved === 'approved');
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $organizations = $query->latest()->paginate(20);

        return view('admin.organizations', compact('organizations'));
    }

    /**
     * Approve an organization
     */
    public function approveOrganization(Organization $organization)
    {
        $organization->update(['is_approved' => true]);
        
        return redirect()->back()->with('success', 'Organization approved successfully.');
    }

    /**
     * Deactivate an organization
     */
    public function deactivateOrganization(Organization $organization)
    {
        $organization->update(['is_approved' => false]);
        
        return redirect()->back()->with('success', 'Organization deactivated successfully.');
    }

    /**
     * Delete an organization
     */
    public function deleteOrganization(Organization $organization)
    {
        $organization->delete();
        
        return redirect()->back()->with('success', 'Organization deleted successfully.');
    }

    /**
     * Show create organization form
     */
    public function createOrganization()
    {
        return view('admin.organizations-create');
    }

    /**
     * Store new organization
     */
    public function storeOrganization(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email|max:255',
            'contact_person' => 'nullable|string|max:255',
            'type' => 'required|in:university,college,department,office,organization,other',
        ]);

        Organization::create([
            'name' => $request->name,
            'description' => $request->description,
            'contact_email' => $request->contact_email,
            'contact_person' => $request->contact_person,
            'type' => $request->type,
            'is_approved' => $request->has('is_approved'), // Respect the checkbox
        ]);

        return redirect()->route('admin.organizations')->with('success', 'Organization created successfully.');
    }

    /**
     * Show edit organization form
     */
    public function editOrganization(Organization $organization)
    {
        return view('admin.organizations-edit', compact('organization'));
    }

    /**
     * Update organization
     */
    public function updateOrganization(Request $request, Organization $organization)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email|max:255',
            'contact_person' => 'nullable|string|max:255',
            'type' => 'required|in:university,college,department,office,organization,other',
        ]);

        $organization->update([
            'name' => $request->name,
            'description' => $request->description,
            'contact_email' => $request->contact_email,
            'contact_person' => $request->contact_person,
            'type' => $request->type,
            'is_approved' => $request->has('is_approved'), // Respect the checkbox
        ]);

        return redirect()->route('admin.organizations')->with('success', 'Organization updated successfully.');
    }
}