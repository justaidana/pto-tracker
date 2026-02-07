<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::withCount('users')
            ->latest()
            ->paginate(15);

        return view('superadmin.organizations.index', compact('organizations'));
    }

    public function create()
    {
        return view('superadmin.organizations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'domain' => 'nullable|string|max:255|unique:organizations,domain|alpha_dash',
            'status' => 'required|in:active,pending,suspended',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
        ]);

        $organization = Organization::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'domain' => $validated['domain'] ?? Str::slug($validated['name']),
            'status' => $validated['status'],
        ]);

        // Create admin user for this organization
        User::create([
            'name' => $validated['admin_name'],
            'email' => $validated['admin_email'],
            'password' => Hash::make(Str::random(16)), // Temporary password
            'role' => 'admin',
            'organization_id' => $organization->id,
        ]);

        return redirect()->route('superadmin.organizations.index')
            ->with('success', "Organization '{$organization->name}' created successfully.");
    }

    public function show(Organization $organization)
    {
        $organization->load(['users' => function ($query) {
            $query->latest()->take(10);
        }]);

        $stats = [
            'total_users' => $organization->users()->count(),
            'admins' => $organization->users()->where('role', 'admin')->count(),
            'managers' => $organization->users()->where('role', 'manager')->count(),
            'staff' => $organization->users()->where('role', 'staff')->count(),
            'pto_requests' => $organization->ptoRequests()->count(),
            'pending_requests' => $organization->ptoRequests()->where('status', 'pending')->count(),
        ];

        return view('superadmin.organizations.show', compact('organization', 'stats'));
    }

    public function edit(Organization $organization)
    {
        return view('superadmin.organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'domain' => 'nullable|string|max:255|alpha_dash|unique:organizations,domain,' . $organization->id,
            'status' => 'required|in:active,pending,suspended',
        ]);

        $organization->update($validated);

        return redirect()->route('superadmin.organizations.index')
            ->with('success', "Organization '{$organization->name}' updated successfully.");
    }

    public function destroy(Organization $organization)
    {
        // Check if organization has users
        if ($organization->users()->count() > 0) {
            return back()->with('error', 'Cannot delete organization with existing users.');
        }

        $name = $organization->name;
        $organization->delete();

        return redirect()->route('superadmin.organizations.index')
            ->with('success', "Organization '{$name}' deleted successfully.");
    }
}
