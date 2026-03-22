<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    /**
     * Determine whether the user can view any submissions.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('teacher');
    }

    /**
     * Determine whether the user can view the submission.
     */
    public function view(User $user, Submission $submission): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            return $submission->survey && $submission->survey->user_id === $user->id;
        }

        if ($user->hasRole('participant')) {
            return $submission->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the submission.
     */
    public function delete(User $user, Submission $submission): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            return $submission->survey && $submission->survey->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the submission.
     */
    public function restore(User $user, Submission $submission): bool
    {
        return $this->delete($user, $submission);
    }

    /**
     * Determine whether the user can permanently delete the submission.
     */
    public function forceDelete(User $user, Submission $submission): bool
    {
        return $user->hasRole('admin');
    }
}

