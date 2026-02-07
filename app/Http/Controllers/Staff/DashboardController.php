<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\PtoRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show staff dashboard with PTO balances.
     */
    public function index()
    {
        $user = Auth::user();
        $ptoBalances = $user->getAllPtoBalances();
        $currentManager = $user->getCurrentManager();

        $recentRequests = $user->ptoRequests()
            ->with('ptoType')
            ->latest()
            ->take(5)
            ->get();

        $pendingRequests = $user->ptoRequests()
            ->pending()
            ->count();

        $upcomingPto = $user->ptoRequests()
            ->approved()
            ->where('is_taken', false)
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(3)
            ->get();

        // Approved PTOs ready to be marked as taken (start date has passed)
        $readyToTake = $user->ptoRequests()
            ->approved()
            ->where('is_taken', false)
            ->where('start_date', '<=', now())
            ->orderBy('start_date', 'desc')
            ->take(5)
            ->get();

        return view('staff.dashboard', compact(
            'user',
            'ptoBalances',
            'currentManager',
            'recentRequests',
            'pendingRequests',
            'upcomingPto',
            'readyToTake'
        ));
    }
}
