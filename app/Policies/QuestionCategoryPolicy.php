<?php

namespace App\Policies;

use App\Models\User;
use App\Models\QuestionCategory;
use Illuminate\Auth\Access\Response;

class QuestionCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    public function view(User $user, QuestionCategory $category): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    public function update(User $user, QuestionCategory $category): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }

    public function delete(User $user, QuestionCategory $category): bool
    {
        return $user->hasRole(['admin', 'teacher']);
    }
}
