<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\Interview;
use App\Models\User;

class InterviewPolicy
{
    /**
     * Determine whether the user can view the interview.
     * 
     * Rule: The user must own the application that this interview belongs to.
     */
    public function view(User $user, Interview $interview): bool
    {
        return $user->id === $interview->application->user_id;
    }

    /**
     * Determine whether the user can create interviews.
     * 
     * We pass the Application model here to check if the user owns it
     * before they are allowed to add an interview to it.
     */
    public function create(User $user, Application $application): bool
    {
        return $user->id === $application->user_id;
    }

    /**
     * Determine whether the user can update the interview.
     */
    public function update(User $user, Interview $interview): bool
    {
        return $user->id === $interview->application->user_id;
    }

    /**
     * Determine whether the user can delete the interview.
     */
    public function delete(User $user, Interview $interview): bool
    {
        return $user->id === $interview->application->user_id;
    }
}
