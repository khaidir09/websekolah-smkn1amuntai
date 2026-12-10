<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteAccessTest extends TestCase
{
    use RefreshDatabase;

    public function panelUris()
    {
        return [
            ['/admin'], ['/admin/berita'], ['/admin/user'], ['/admin/sarana'],
            ['/guru/elearning'], ['/guru/siswa-kelas'], ['/guru/akun-saya'],
            ['/TAS/akun-saya'], ['/siswa/dashboard'],
        ];
    }

    /** @dataProvider panelUris */
    public function test_guest_is_redirected_to_login($uri)
    {
        $this->get($uri)->assertRedirect('/login');
    }

    public function test_siswa_gets_403_on_admin_and_redirected_from_guru()
    {
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->get('/admin/user')->assertForbidden();
        $this->actingAs($siswa)->get('/guru/elearning')->assertRedirect('/');
        $this->actingAs($siswa)->get('/guru/siswa-kelas')->assertRedirect('/');
    }

    public function test_guru_and_admin_still_reach_their_pages()
    {
        $guru = User::factory()->guru()->create();
        $this->actingAs($guru)->get('/guru/elearning')->assertOk();
        $this->actingAs($guru)->get('/guru/akun-saya')->assertOk();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin/user')->assertOk();
    }
}
