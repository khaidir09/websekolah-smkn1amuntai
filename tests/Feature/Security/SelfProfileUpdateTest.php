<?php

namespace Tests\Feature\Security;

use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SelfProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    private function kelas(): int
    {
        return ClassRoom::create([
            'name' => 'Kelas ' . uniqid(),
            'users_id' => User::factory()->create()->id,
            'competencies_id' => Competency::create(['name' => 'TKJ', 'muatan' => '-', 'prospek' => '-'])->id,
        ])->id;
    }

    public function test_siswa_cannot_escalate_status_via_personal_info()
    {
        $k = $this->kelas();
        $siswa = User::factory()->siswa($k)->create();

        $this->actingAs($siswa)->post(route('siswa-informasi-pribadi-update', $siswa->id), [
            'status' => 'OSIS',
            'class_rooms_id' => 999,
            'is_admin' => 1,
            'religion' => 'Islam',
        ])->assertRedirect();

        $fresh = $siswa->fresh();
        $this->assertSame('Siswa', $fresh->status);
        $this->assertEquals($k, $fresh->class_rooms_id);
        $this->assertFalse((bool) $fresh->is_admin);
        $this->assertSame('Islam', $fresh->religion);
    }

    public function test_siswa_cannot_escalate_via_akun_saya()
    {
        $siswa = User::factory()->siswa()->create(['nisn' => '0012345678']);

        $this->actingAs($siswa)->post(route('siswa-akun-saya-update', $siswa->id), [
            'status' => 'OSIS',
            'nisn' => '0087654321',
        ])->assertRedirect();

        $this->assertSame('Siswa', $siswa->fresh()->status);
        $this->assertSame('0087654321', $siswa->fresh()->nisn);
    }

    public function test_tas_cannot_escalate_via_akun_saya()
    {
        $tas = User::factory()->tas()->create();

        $this->actingAs($tas)->post(route('tas-akun-saya-update', $tas->id), [
            'status' => 'OSIS',
            'name' => 'Nama Baru',
        ])->assertRedirect();

        $this->assertSame('TAS', $tas->fresh()->status);
        $this->assertSame('Nama Baru', $tas->fresh()->name);
    }

    public function test_guru_cannot_change_own_class_room()
    {
        $k1 = $this->kelas();
        $k2 = $this->kelas();
        $guru = User::factory()->guru($k1)->create();

        $this->actingAs($guru)->post(route('dashboard-akun-saya-update', $guru->id), [
            'class_rooms_id' => $k2,
            'status' => 'OSIS',
            'name' => 'Guru A',
        ])->assertRedirect();

        $this->assertEquals($k1, $guru->fresh()->class_rooms_id);
        $this->assertSame('Guru', $guru->fresh()->status);
    }

    public function test_guru_password_change_is_hashed_and_blank_keeps_old()
    {
        $guru = User::factory()->guru()->create();
        $old = $guru->password;

        $this->actingAs($guru)->post(route('dashboard-akun-saya-update', $guru->id), ['name' => 'X', 'password' => ''])
            ->assertRedirect();
        $this->assertSame($old, $guru->fresh()->password);

        $this->actingAs($guru)->post(route('dashboard-akun-saya-update', $guru->id), ['name' => 'X', 'password' => 'rahasia123'])
            ->assertRedirect();
        $this->assertTrue(\Hash::check('rahasia123', $guru->fresh()->password));
    }

    public function test_photo_update_rejects_redirect_to_arbitrary_route()
    {
        Storage::fake('public');
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->post('/siswa/foto-profil/admin-dashboard', [
            'photo' => UploadedFile::fake()->image('a.jpg'),
        ])->assertNotFound();
    }

    public function test_photo_update_rejects_non_image_and_keeps_status()
    {
        Storage::fake('public');
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->post(route('siswa-foto-profil-update', 'siswa-foto-profil'), [
            'photo' => UploadedFile::fake()->create('shell.php', 1, 'application/x-php'),
            'status' => 'OSIS',
        ])->assertSessionHasErrors('photo');

        $this->actingAs($siswa)->post(route('siswa-foto-profil-update', 'siswa-foto-profil'), [
            'photo' => UploadedFile::fake()->image('a.jpg'),
            'status' => 'OSIS',
        ])->assertRedirect(route('siswa-foto-profil'));

        $this->assertSame('Siswa', $siswa->fresh()->status);
        Storage::disk('public')->assertExists($siswa->fresh()->avatar);
    }

    public function test_osis_escalated_siswa_cannot_open_admin_berita()
    {
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->post(route('siswa-informasi-pribadi-update', $siswa->id), ['status' => 'OSIS']);

        $this->actingAs($siswa->fresh())->get('/admin/berita')->assertForbidden();
    }
}
