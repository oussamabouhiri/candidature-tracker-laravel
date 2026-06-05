<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * Determine whether the user can view the model.
     * 
     * Rule: A user can only view an application if they created it.
     */
    public function view(User $user, Application $application): bool
    {
        return $user->id === $application->user_id;
    }

    /**
     * Determine whether the user can update the model.
     * 
     * Rule: A user can only edit an application if they created it.
     */
    public function update(User $user, Application $application): bool
    {
        return $user->id === $application->user_id;
    }

    /**
     * Determine whether the user can delete (archive) the model.
     */
    public function delete(User $user, Application $application): bool
    {
        return $user->id === $application->user_id;
    }

    /**
     * Determine whether the user can restore the soft-deleted model.
     */
    public function restore(User $user, Application $application): bool
    {
        return $user->id === $application->user_id;
    }
}
