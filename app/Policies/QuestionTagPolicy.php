<?php

namespace App\Policies;

use App\Models\User;
use App\Models\QuestionTag;
use Illuminate\Auth\Access\Response;

class QuestionTagPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    public function view(User $user, QuestionTag $tag): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    public function update(User $user, QuestionTag $tag): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    public function delete(User $user, QuestionTag $tag): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }
}
