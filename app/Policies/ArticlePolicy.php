<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'editor', 'author']);
    }

    public function update(User $user, Article $article): bool
    {
        return $user->hasAnyRole(['admin', 'editor'])
            || ($user->hasRole('author')
                && $article->user_id === $user->id
                && $article->status === 'draft');
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->hasAnyRole(['admin', 'editor']);
    }

    public function changeStatus(User $user, Article $article): bool
    {
        return $user->hasAnyRole(['admin', 'editor', 'status_manager']);
    }
}
