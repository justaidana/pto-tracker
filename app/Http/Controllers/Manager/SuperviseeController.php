<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PtoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperviseeController extends Controller
{
    /**
     * Display a listing of supervisees.
     */
    public function index()
    {
        $user = Auth::user();

        $supervisees = $user->currentSupervisees()
            ->with('employmentType')
            ->orderBy('name')
            ->paginate(15);

        return view('manager.supervisees.index', compact('supervisees'));
    }

    /**
     * Display supervisee details and PTO balances.
     */
    public function show(User $supervisee)
    {
        $user = Auth::user();

        // Verify this is actually a supervisee of the current manager
        $isSupervising = $supervisee->managerRelationships()
            ->where('manager_id', $user->id)
            ->where('is_current', true)
            ->exists();

        if (!$isSupervising) {
            abort(403, 'This user is not your supervisee.');
        }

        $ptoBalances = $supervisee->getAllPtoBalances();

        $recentRequests = $supervisee->ptoRequests()
            ->with('ptoType')
            ->latest()
            ->take(10)
            ->get();

        return view('manager.supervisees.show', compact('supervisee', 'ptoBalances', 'recentRequests'));
    }

    /**
     * Display supervisee PTO history.
     */
    public function ptoHistory(Request $request, User $supervisee)
    {
        $user = Auth::user();

        // Verify this is actually a supervisee of the current manager
        $isSupervising = $supervisee->managerRelationships()
            ->where('manager_id', $user->id)
            ->where('is_current', true)
            ->exists();

        if (!$isSupervising) {
            abort(403, 'This user is not your supervisee.');
        }

        $query = $supervisee->ptoRequests()->with('ptoType');

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('year')) {
            $query->forYear($request->year);
        }

        $requests = $query->latest()->paginate(15);

        return view('manager.supervisees.pto-history', compact('supervisee', 'requests'));
    }
}
