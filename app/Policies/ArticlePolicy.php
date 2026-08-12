<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

final class ArticlePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdminOrEditor();
    }

    public function view(User $user, Article $article): bool
    {
        return $user->isAdminOrEditor() || $article->author_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdminOrEditor();
    }

    public function update(User $user, Article $article): bool
    {
        return $user->isEditor() || $article->author_id === $user->id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->isAdmin() || $article->author_id === $user->id;
    }

    public function publish(User $user): bool
    {
        return $user->isAdminOrEditor();
    }

    public function feature(User $user): bool
    {
        return $user->isAdmin();
    }
}
