<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::withCount('users')->paginate(10);
        return view('admin.organizations.index', compact('organizations'));
    }

    public function create()
    {
        return view('admin.organizations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_email' => 'required|email|max:255',
            'contact_person' => 'nullable|string|max:255',
            'type' => 'required|in:academic,company,government,non-profit,other',
            'logo' => 'nullable|image|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('organization_logos', 'public');
        }

        Organization::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'contact_email' => $validated['contact_email'],
            'contact_person' => $validated['contact_person'],
            'type' => $validated['type'],
            'logo_path' => $logoPath,
            'is_approved' => true, // Admin-created organizations are auto-approved
        ]);

        return redirect()->route('admin.organizations.index')
            ->with('success', 'Organization created successfully.');
    }

    public function show(Organization $organization)
    {
        $organization->load(['users' => function ($query) {
            $query->with('alumniProfile');
        }]);
        
        return view('admin.organizations.show', compact('organization'));
    }

    public function edit(Organization $organization)
    {
        return view('admin.organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_email' => 'required|email|max:255',
            'contact_person' => 'nullable|string|max:255',
            'type' => 'required|in:academic,company,government,non-profit,other',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($organization->logo_path) {
                Storage::disk('public')->delete($organization->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('organization_logos', 'public');
        }

        $organization->update($validated);

        return redirect()->route('admin.organizations.index')
            ->with('success', 'Organization updated successfully.');
    }

    public function destroy(Organization $organization)
    {
        // Delete logo if exists
        if ($organization->logo_path) {
            Storage::disk('public')->delete($organization->logo_path);
        }

        $organization->delete();

        return redirect()->route('admin.organizations.index')
            ->with('success', 'Organization deleted successfully.');
    }

    public function approve(Organization $organization)
    {
        $organization->update(['is_approved' => true]);

        return redirect()->back()
            ->with('success', 'Organization approved successfully.');
    }

    public function reject(Organization $organization)
    {
        $organization->update(['is_approved' => false]);

        return redirect()->back()
            ->with('success', 'Organization rejected successfully.');
    }

    public function pending()
    {
        $organizations = Organization::where('is_approved', false)
            ->paginate(10);

        return view('admin.organizations.pending', compact('organizations'));
    }
}