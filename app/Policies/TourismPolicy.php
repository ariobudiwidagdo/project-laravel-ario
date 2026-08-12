<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Tourism;
use App\Models\User;

final class TourismPolicy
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

    public function view(User $user, Tourism $tourism): bool
    {
        return $user->isAdminOrEditor() || $tourism->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdminOrEditor();
    }

    public function update(User $user, Tourism $tourism): bool
    {
        return $user->isEditor() || $tourism->user_id === $user->id;
    }

    public function delete(User $user, Tourism $tourism): bool
    {
        return $user->isAdmin() || $tourism->user_id === $user->id;
    }

    public function feature(User $user): bool
    {
        return $user->isAdmin();
    }
}
