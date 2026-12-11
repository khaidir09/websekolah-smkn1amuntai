<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RoleSeeder::class, RegionSeeder::class]);

        if (app()->isLocal()) {
            $this->seedDemoAccounts();
        }
    }

    /** Satu akun per peran untuk pengembangan lokal; semua berpassword "password". */
    private function seedDemoAccounts(): void
    {
        $factory = User::factory();

        $factory->admin()->create(['name' => 'Admin Demo', 'email' => 'admin@smkn1amuntai.test']);
        $factory->guru()->create(['name' => 'Guru Demo', 'email' => 'guru@smkn1amuntai.test']);
        $factory->siswa()->create(['name' => 'Siswa Demo', 'email' => 'siswa@smkn1amuntai.test']);
        $factory->tas()->create(['name' => 'TAS Demo', 'email' => 'tas@smkn1amuntai.test']);
        $factory->osis()->create(['name' => 'OSIS Demo', 'email' => 'osis@smkn1amuntai.test']);
    }
}
