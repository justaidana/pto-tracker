<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerSelectionController extends Controller
{
    /**
     * Show available managers.
     */
    public function index()
    {
        $user = Auth::user();
        $managers = User::managers()
            ->active()
            ->where('id', '!=', $user->id) // Can't select self
            ->orderBy('name')
            ->get();

        $currentManager = $user->getCurrentManager();
        $managerHistory = $user->managerRelationships()
            ->with('manager')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('staff.manager-selection', compact('managers', 'currentManager', 'managerHistory'));
    }

    /**
     * Select or change manager.
     */
    public function store(Request $request)
    {
        $request->validate([
            'manager_id' => ['required', 'exists:users,id'],
        ]);

        $user = Auth::user();
        $manager = User::findOrFail($request->manager_id);

        // Validate the selected user is actually a manager
        if (!$manager->isManager()) {
            return back()->with('error', 'The selected user is not a manager.');
        }

        // Can't select self
        if ($manager->id === $user->id) {
            return back()->with('error', 'You cannot select yourself as your manager.');
        }

        $oldManager = $user->getCurrentManager();

        $user->selectManager($manager);

        $message = $oldManager
            ? "Your manager has been changed from {$oldManager->name} to {$manager->name}."
            : "You have selected {$manager->name} as your manager.";

        return redirect()->route('staff.dashboard')
            ->with('success', $message);
    }
}
