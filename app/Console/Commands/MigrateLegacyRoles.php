<?php

namespace App\Console\Commands;

use App\Auth\LegacyRoleMapper;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('roles:migrate-legacy {--dry-run : Hitung saja tanpa menulis}')]
#[Description('Menurunkan peran spatie dari kolom lama is_admin/status (aditif, idempoten)')]
class MigrateLegacyRoles extends Command
{
    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        if (! $dryRun) {
            Role::ensureExist();
        }

        $counts = [];
        $without = [];

        foreach (User::withTrashed()->lazyById() as $user) {
            $roles = LegacyRoleMapper::rolesFor($user);

            if ($roles === []) {
                $without[] = [$user->id, $user->email, $user->status ?? '-'];

                continue;
            }

            foreach ($roles as $role) {
                $counts[$role->value] = ($counts[$role->value] ?? 0) + 1;
            }

            if (! $dryRun) {
                // Aditif: hanya menambah peran yang belum dimiliki, tidak pernah sync.
                $missing = array_filter($roles, fn (Role $r) => ! $user->hasRole($r));
                if ($missing !== []) {
                    $user->assignRole($missing);
                }
            }
        }

        ksort($counts);
        $this->table(['Peran', 'Jumlah akun'], array_map(fn ($k, $v) => [$k, $v], array_keys($counts), $counts));
        $this->line('Tanpa peran: '.count($without));

        if ($without !== []) {
            $this->table(['id', 'email', 'status'], $without);
        }

        if ($dryRun) {
            $this->info('Dry run: tidak ada perubahan ditulis.');
        }

        return self::SUCCESS;
    }
}
