<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Elearning;
use App\Models\User;

class ElearningPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Elearning $elearning): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Role::Admin) || $user->hasRole(Role::Guru);
    }

    public function update(User $user, Elearning $elearning): bool
    {
        return $this->owns($user, $elearning);
    }

    public function delete(User $user, Elearning $elearning): bool
    {
        return $this->owns($user, $elearning);
    }

    public function restore(User $user, Elearning $elearning): bool
    {
        return $this->owns($user, $elearning);
    }

    public function forceDelete(User $user, Elearning $elearning): bool
    {
        return $this->owns($user, $elearning);
    }

    /** Admin, atau guru pemilik materi. */
    private function owns(User $user, Elearning $elearning): bool
    {
        return $user->hasRole(Role::Admin)
            || ($user->hasRole(Role::Guru) && $elearning->users_id === $user->id);
    }
}
