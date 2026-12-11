<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Berita dan informasi: admin atau osis untuk semua ability. */
class EditorialPolicy
{
    private function allowed(User $user): bool
    {
        return $user->hasRole(Role::Admin) || $user->hasRole(Role::Osis);
    }

    public function viewAny(User $user): bool
    {
        return $this->allowed($user);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->allowed($user);
    }

    public function create(User $user): bool
    {
        return $this->allowed($user);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->allowed($user);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->allowed($user);
    }

    public function restore(User $user, Model $model): bool
    {
        return $this->allowed($user);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $this->allowed($user);
    }
}
