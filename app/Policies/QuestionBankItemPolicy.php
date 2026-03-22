<?php

namespace App\Policies;

use App\Models\QuestionBankItem;
use App\Models\User;

class QuestionBankItemPolicy
{
    /**
     * Determine whether the user can view any question bank items.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('teacher');
    }

    /**
     * Determine whether the user can view the question bank item.
     */
    public function view(User $user, QuestionBankItem $item): bool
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
     * Determine whether the user can create question bank items.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('teacher');
    }

    /**
     * Determine whether the user can update the question bank item.
     */
    public function update(User $user, QuestionBankItem $item): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            return $item->created_by === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the question bank item.
     */
    public function delete(User $user, QuestionBankItem $item): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            return $item->created_by === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the question bank item.
     */
    public function restore(User $user, QuestionBankItem $item): bool
    {
        return $this->delete($user, $item);
    }

    /**
     * Determine whether the user can permanently delete the question bank item.
     */
    public function forceDelete(User $user, QuestionBankItem $item): bool
    {
        return $user->hasRole('admin');
    }
}

