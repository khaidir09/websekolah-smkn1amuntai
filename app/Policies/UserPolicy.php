<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::Admin) || $user->hasRole(Role::WaliKelas);
    }

    public function view(User $user, User $target): bool
    {
        if ($user->hasRole(Role::Admin) || $user->is($target)) {
            return true;
        }

        // Wali kelas hanya melihat siswa di kelasnya.
        return $user->hasRole(Role::WaliKelas)
            && $target->hasRole(Role::Siswa)
            && $user->class_rooms_id !== null
            && $user->class_rooms_id === $target->class_rooms_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Role::Admin);
    }

    public function update(User $user, User $target): bool
    {
        return $user->hasRole(Role::Admin) || $user->is($target);
    }

    public function delete(User $user, User $target): bool
    {
        return $user->hasRole(Role::Admin) && ! $user->is($target);
    }

    public function restore(User $user, User $target): bool
    {
        return $user->hasRole(Role::Admin);
    }

    public function forceDelete(User $user, User $target): bool
    {
        return $user->hasRole(Role::Admin) && ! $user->is($target);
    }

    public function manageRoles(User $actor, User $target): bool
    {
        return $actor->hasRole(Role::Admin);
    }
}
