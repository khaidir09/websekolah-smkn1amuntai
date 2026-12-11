<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Semua ability hanya untuk admin. */
class AdminOnlyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::Admin);
    }

    public function view(User $user, Model $model): bool
    {
        return $user->hasRole(Role::Admin);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Role::Admin);
    }

    public function update(User $user, Model $model): bool
    {
        return $user->hasRole(Role::Admin);
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->hasRole(Role::Admin);
    }

    public function restore(User $user, Model $model): bool
    {
        return $user->hasRole(Role::Admin);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $user->hasRole(Role::Admin);
    }
}
