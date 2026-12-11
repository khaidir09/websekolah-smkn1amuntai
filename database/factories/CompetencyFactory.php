<?php

namespace Database\Factories;

use App\Models\Competency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Competency>
 */
class CompetencyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Teknik Komputer dan Jaringan', 'Multimedia', 'Akuntansi', 'Bisnis Daring']),
            'muatan' => fake()->paragraph(),
            'prospek' => fake()->paragraph(),
        ];
    }
}
