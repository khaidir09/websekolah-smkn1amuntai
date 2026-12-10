<?php

namespace Database\Factories;

use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassRoom>
 */
class ClassRoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['X', 'XI', 'XII']).' '.fake()->lexify('???').' '.fake()->numberBetween(1, 3),
            'users_id' => User::factory()->guru(),
            'competencies_id' => Competency::factory(),
        ];
    }
}
