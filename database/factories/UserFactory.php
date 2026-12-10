<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => 'password', // di-hash oleh cast `hashed`
            'remember_token' => Str::random(10),
            'status' => 'Siswa',
            'is_admin' => false,
        ];
    }

    public function admin(): static
    {
        return $this->state(['is_admin' => true, 'status' => 'Guru']);
    }

    public function osis(): static
    {
        return $this->state(['status' => 'OSIS']);
    }

    public function guru(?int $classRoomId = null): static
    {
        return $this->state(['status' => 'Guru', 'class_rooms_id' => $classRoomId]);
    }

    public function tas(): static
    {
        return $this->state(['status' => 'TAS']);
    }

    public function siswa(?int $classRoomId = null): static
    {
        return $this->state(['status' => 'Siswa', 'class_rooms_id' => $classRoomId]);
    }

    public function unverified(): static
    {
        return $this->state(['email_verified_at' => null]);
    }
}
