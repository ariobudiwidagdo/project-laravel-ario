<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Umkm;
use App\Models\User;

final class UmkmPolicy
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

    public function view(User $user, Umkm $umkm): bool
    {
        return $user->isAdminOrEditor() || $umkm->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Umkm $umkm): bool
    {
        return $user->isEditor() || $umkm->user_id === $user->id;
    }

    public function delete(User $user, Umkm $umkm): bool
    {
        return $user->isAdmin() || $umkm->user_id === $user->id;
    }

    public function restore(User $user, Umkm $umkm): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Umkm $umkm): bool
    {
        return $user->isAdmin();
    }

    public function verify(User $user): bool
    {
        return $user->isAdminOrEditor();
    }

    public function feature(User $user): bool
    {
        return $user->isAdmin();
    }
}
