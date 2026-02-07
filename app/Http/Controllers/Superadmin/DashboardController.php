<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use App\Models\PtoRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_organizations' => Organization::count(),
            'active_organizations' => Organization::where('status', 'active')->count(),
            'pending_organizations' => Organization::where('status', 'pending')->count(),
            'total_users' => User::whereNotNull('organization_id')->count(),
            'total_pto_requests' => PtoRequest::count(),
            'pending_pto_requests' => PtoRequest::where('status', 'pending')->count(),
        ];

        $recentOrganizations = Organization::latest()->take(5)->get();
        $recentUsers = User::whereNotNull('organization_id')
            ->with('organization')
            ->latest()
            ->take(5)
            ->get();

        return view('superadmin.dashboard', compact('stats', 'recentOrganizations', 'recentUsers'));
    }

    /**
     * Switch to view a specific organization (for superadmin).
     */
    public function switchOrganization(Organization $organization)
    {
        session(['superadmin_viewing_org' => $organization->id]);
        
        return redirect()->route('admin.dashboard')
            ->with('success', "Now viewing: {$organization->name}");
    }

    /**
     * Exit organization view mode.
     */
    public function exitOrganizationView()
    {
        session()->forget('superadmin_viewing_org');
        
        return redirect()->route('superadmin.dashboard')
            ->with('success', 'Exited organization view mode.');
    }
}
