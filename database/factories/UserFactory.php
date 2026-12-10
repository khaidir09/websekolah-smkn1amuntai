<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
            'status' => 'Siswa',
            'is_admin' => false,
        ];
    }

    public function admin()
    {
        return $this->state(['is_admin' => true, 'status' => 'Guru']);
    }

    public function osis()
    {
        return $this->state(['status' => 'OSIS']);
    }

    public function guru(?int $classRoomId = null)
    {
        return $this->state(['status' => 'Guru', 'class_rooms_id' => $classRoomId]);
    }

    public function tas()
    {
        return $this->state(['status' => 'TAS']);
    }

    public function siswa(?int $classRoomId = null)
    {
        return $this->state(['status' => 'Siswa', 'class_rooms_id' => $classRoomId]);
    }
}
