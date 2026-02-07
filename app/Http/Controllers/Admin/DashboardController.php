<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PtoRequest;
use App\Models\EmploymentType;
use App\Models\PtoType;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::active()->count(),
            'pending_invitations' => User::pendingInvitation()->count(),
            'managers' => User::managers()->count(),
            'staff' => User::staff()->count(),
            'employment_types' => EmploymentType::active()->count(),
            'pto_types' => PtoType::active()->count(),
            'pending_requests' => PtoRequest::pending()->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentRequests = PtoRequest::with(['user', 'ptoType'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentRequests'));
    }
}
