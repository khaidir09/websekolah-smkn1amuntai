<?php

namespace Tests\Feature\Security;

use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactorySmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_states_persist()
    {
        $k = ClassRoom::create([
            'name' => 'X TKJ 1',
            'users_id' => User::factory()->create()->id,
            'competencies_id' => Competency::create(['name' => 'TKJ', 'muatan' => '-', 'prospek' => '-'])->id,
        ])->id;

        $admin = User::factory()->admin()->create()->fresh();
        $this->assertTrue((bool) $admin->is_admin);

        $this->assertSame('OSIS', User::factory()->osis()->create()->fresh()->status);
        $this->assertSame('TAS', User::factory()->tas()->create()->fresh()->status);

        $guru = User::factory()->guru($k)->create()->fresh();
        $this->assertSame('Guru', $guru->status);
        $this->assertEquals($k, $guru->class_rooms_id);
        $this->assertFalse((bool) $guru->is_admin);

        $siswa = User::factory()->siswa($k)->create()->fresh();
        $this->assertSame('Siswa', $siswa->status);
        $this->assertEquals($k, $siswa->class_rooms_id);
    }
}
