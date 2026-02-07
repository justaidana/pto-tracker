<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PtoRequest;
use Illuminate\Auth\Access\HandlesAuthorization;

class PtoRequestPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view their own requests
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PtoRequest $ptoRequest): bool
    {
        // User can view their own requests
        if ($user->id === $ptoRequest->user_id) {
            return true;
        }

        // Manager can view requests assigned to them
        if ($user->id === $ptoRequest->manager_id) {
            return true;
        }

        // Admin can view all
        if ($user->isAdmin()) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Staff and managers can create PTO requests
        return $user->canSubmitPto();
    }

    /**
     * Determine whether the user can approve/reject the model.
     */
    public function approve(User $user, PtoRequest $ptoRequest): bool
    {
        // Only the assigned manager can approve/reject
        return $user->id === $ptoRequest->manager_id && $ptoRequest->isPending();
    }

    /**
     * Determine whether the user can cancel the model.
     */
    public function cancel(User $user, PtoRequest $ptoRequest): bool
    {
        // Only the owner can cancel, and only if it's pending
        return $user->id === $ptoRequest->user_id && $ptoRequest->isPending();
    }

    /**
     * Determine whether the user can mark as taken.
     */
    public function markAsTaken(User $user, PtoRequest $ptoRequest): bool
    {
        // Only the owner can mark as taken, and only if it's approved
        return $user->id === $ptoRequest->user_id && $ptoRequest->isApproved() && !$ptoRequest->is_taken;
    }
}
