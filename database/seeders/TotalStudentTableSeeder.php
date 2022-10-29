<?php

namespace Database\Seeders;

use App\Models\Speech;
use App\Models\TotalStudent;
use Illuminate\Database\Seeder;

class TotalStudentTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TotalStudent::create([
            '10_mm' => '9',
            '10_tkj' => '9',
            '10_bdp' => '9',
            '10_akl' => '9',
            '10_otkp' => '9',
            '10_fkk' => '9',
            '11_mm' => '9',
            '11_tkj' => '9',
            '11_bdp' => '9',
            '11_akl' => '9',
            '11_otkp' => '9',
            '11_fkk' => '9',
            '12_mm' => '9',
            '12_tkj' => '9',
            '12_bdp' => '9',
            '12_akl' => '9',
            '12_otkp' => '9',
            '12_fkk' => '9',
        ]);
    }
}
