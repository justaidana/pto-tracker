<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // User can view themselves
        if ($user->id === $model->id) {
            return true;
        }

        // Admin can view all
        if ($user->isAdmin()) {
            return true;
        }

        // Manager can view their supervisees
        if ($user->isManager()) {
            return $model->managerRelationships()
                ->where('manager_id', $user->id)
                ->where('is_current', true)
                ->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can invite new users.
     */
    public function invite(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // User can update themselves
        if ($user->id === $model->id) {
            return true;
        }

        // Admin can update anyone
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can assign employment type.
     */
    public function assignEmploymentType(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view supervisees.
     */
    public function viewSupervisees(User $user): bool
    {
        return $user->isManager() || $user->isAdmin();
    }
}
