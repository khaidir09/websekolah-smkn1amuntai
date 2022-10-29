<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            [
                'name' => 'FATHURRAHMAN, S.Pd.I,  M.Pd.',
                'email' => 'fathurrahman31@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'KHAIRUN NISA, S.Pd',
                'email' => 'khairunspd55@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'M. RAMADHANI AUFA, S.Pd',
                'email' => 'muhammadaufa12@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'SAIDATUL HUSNA, S.Pd.I',
                'email' => 'saidatulhusna31@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'MAHMITA, S.Pd',
                'email' => 'mahmita86@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'PAULINA DEWI, S.Sos.',
                'email' => 'paulinassos26@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'ARIEF BUDI FIRMANSYAH, S.Pd',
                'email' => 'ariefspd06@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'RESTI PERDANA, S.Kom',
                'email' => 'restiskom46@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'IRWIN MAULIDA, S.Farm.,Apt.',
                'email' => 'irwinmaulida98@guru.smk.belajar.id',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'HAIRINALISA, S.Pd,I',
                'email' => 'hairinalisa@smkn1amt.com',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
            [
                'name' => 'MUHAMMAD KHAIDIR, S.Kom',
                'email' => 'khaedir3018@gmail.com',
                'email_verified_at' => date('Y-m-d H:i:s', time()),
                'password' => \bcrypt('gurusmkn1'),
                'is_admin' => false,
                'status' => 'Guru',
            ],
        ];

        foreach ($users as $key => $user) {
            User::create($user);
        }
    }
}
