<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Hanya admin yang boleh membuka manajemen pengguna.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $target): bool
    {
        return $user->isAdmin() || $user->is($target);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Admin boleh mengubah profil pengguna lain maupun dirinya sendiri.
     * Perubahan peran akun sendiri dicegah oleh UserRequest.
     */
    public function update(User $user, User $target): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, User $target): bool
    {
        return $user->isAdmin() && ! $user->is($target);
    }
}
