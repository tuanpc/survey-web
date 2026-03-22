<?php

namespace App\Policies;

use App\Models\Survey;
use App\Models\User;

class SurveyPolicy
{
    /**
     * Determine whether the user can view any surveys.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    /**
     * Determine whether the user can view the survey.
     */
    public function view(User $user, Survey $survey): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            return $survey->user_id === $user->id;
        }

        if ($user->hasRole('participant')) {
            return $survey->is_published;
        }

        return false;
    }

    /**
     * Determine whether the user can create surveys.
     */
    public function create(User $user): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can update the survey.
     */
    public function update(User $user, Survey $survey): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            return $survey->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the survey.
     */
    public function delete(User $user, Survey $survey): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            return $survey->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the survey.
     */
    public function restore(User $user, Survey $survey): bool
    {
        // Same rule as delete; adjust if you support soft deletes differently
        return $this->delete($user, $survey);
    }

    /**
     * Determine whether the user can permanently delete the survey.
     */
    public function forceDelete(User $user, Survey $survey): bool
    {
        // Typically only admins can force delete
        return $user->hasRole('admin');
    }
}