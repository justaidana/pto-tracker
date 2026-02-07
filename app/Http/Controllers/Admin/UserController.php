<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmploymentType;
use App\Models\AuditLog;
use App\Notifications\UserInvitationNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::with('employmentType');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'pending') {
                $query->pendingInvitation();
            }
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->latest()->paginate(15);
        $employmentTypes = EmploymentType::active()->get();

        return view('admin.users.index', compact('users', 'employmentTypes'));
    }

    /**
     * Show the form for inviting a new user.
     */
    public function create()
    {
        $employmentTypes = EmploymentType::active()->get();
        return view('admin.users.create', compact('employmentTypes'));
    }

    /**
     * Send invitation to new user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', Rule::in(['staff', 'manager'])],
            'employment_type_id' => ['nullable', 'exists:employment_types,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'employment_type_id' => $validated['employment_type_id'] ?? null,
            'password' => '', // Will be set when invitation is accepted
        ]);

        $user->generateInvitationToken();

        // Send invitation email
        $user->notify(new UserInvitationNotification());

        AuditLog::log('user_invited', $user, null, [
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Invitation sent to {$user->email}");
    }

    /**
     * Show user details.
     */
    public function show(User $user)
    {
        $user->load(['employmentType', 'ptoRequests.ptoType', 'managerRelationships.manager']);
        $ptoBalances = $user->getAllPtoBalances();
        $auditLogs = AuditLog::where('auditable_type', User::class)
            ->where('auditable_id', $user->id)
            ->latest()
            ->take(20)
            ->get();

        return view('admin.users.show', compact('user', 'ptoBalances', 'auditLogs'));
    }

    /**
     * Show form for editing user.
     */
    public function edit(User $user)
    {
        $employmentTypes = EmploymentType::active()->get();
        return view('admin.users.edit', compact('user', 'employmentTypes'));
    }

    /**
     * Update user details.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'staff', 'manager'])],
            'employment_type_id' => ['nullable', 'exists:employment_types,id'],
        ]);

        $oldValues = $user->only(['name', 'email', 'role', 'employment_type_id']);

        $user->update($validated);

        AuditLog::log('user_updated', $user, $oldValues, $validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Resend invitation to user.
     */
    public function resendInvitation(User $user)
    {
        if ($user->invitation_accepted_at) {
            return back()->with('error', 'This user has already accepted their invitation.');
        }

        $user->generateInvitationToken();
        $user->notify(new UserInvitationNotification());

        AuditLog::log('invitation_resent', $user);

        return back()->with('success', "Invitation resent to {$user->email}");
    }
}
