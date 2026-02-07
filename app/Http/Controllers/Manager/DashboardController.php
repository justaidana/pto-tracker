<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\PtoRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show manager dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $ptoBalances = $user->getAllPtoBalances();

        // Manager's own pending requests
        $ownPendingRequests = $user->ptoRequests()
            ->pending()
            ->count();

        // Requests pending manager's approval
        $pendingApprovals = PtoRequest::where('manager_id', $user->id)
            ->pending()
            ->with(['user', 'ptoType'])
            ->latest()
            ->take(5)
            ->get();

        $pendingApprovalsCount = PtoRequest::where('manager_id', $user->id)
            ->pending()
            ->count();

        // Supervisees
        $supervisees = $user->currentSupervisees()->with('employmentType')->get();
        $superviseesCount = $supervisees->count();

        // Recent approvals/rejections
        $recentActions = PtoRequest::where('approved_by', $user->id)
            ->whereIn('status', ['approved', 'rejected'])
            ->with(['user', 'ptoType'])
            ->latest('approved_at')
            ->take(5)
            ->get();

        return view('manager.dashboard', compact(
            'user',
            'ptoBalances',
            'ownPendingRequests',
            'pendingApprovals',
            'pendingApprovalsCount',
            'supervisees',
            'superviseesCount',
            'recentActions'
        ));
    }
}
