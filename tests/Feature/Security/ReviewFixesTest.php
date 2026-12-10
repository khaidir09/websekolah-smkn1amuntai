<?php

namespace Tests\Feature\Security;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReviewFixesTest extends TestCase
{
    use RefreshDatabase;

    public function rolePhotoPages()
    {
        return [
            ['siswa', '/siswa/foto-profil', 'siswa-foto-profil-update', 'siswa-foto-profil'],
            ['guru', '/guru/foto-profil', 'dashboard-foto-profil-update', 'dashboard-foto-profil'],
            ['tas', '/TAS/foto-profil', 'tas-foto-profil-update', 'tas-foto-profil'],
        ];
    }

    /** @dataProvider rolePhotoPages */
    public function test_rejected_profile_photo_shows_message($state, $page, $updateRoute, $redirect)
    {
        Storage::fake('public');
        $user = User::factory()->{$state}()->create();

        $this->actingAs($user)->from($page)->followingRedirects()
            ->post(route($updateRoute, $redirect), ['photo' => UploadedFile::fake()->image('besar.jpg')->size(4000)])
            ->assertOk()
            ->assertSee('Foto profil maksimal 2 MB.');

        $this->actingAs($user)->get($page)
            ->assertSee('accept="image/jpeg,image/png,image/webp"', false);
    }

    public function test_osis_cannot_upload_svg_as_berita_photo()
    {
        Storage::fake('public');
        $osis = User::factory()->osis()->create();
        $svg = UploadedFile::fake()->createWithContent(
            'x.svg',
            '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
        );

        $this->actingAs($osis)->post(route('berita.store'), [
            'title' => 'Berita SVG',
            'description' => 'isi',
            'photo' => $svg,
        ])->assertSessionHasErrors('photo');

        $news = News::create(['title' => 'Lama', 'slug' => 'lama', 'description' => 'isi', 'photo' => 'assets/berita/lama.jpg', 'link_facebook' => '-']);
        $this->actingAs($osis)->put(route('berita.update', $news->id), [
            'title' => 'Lama',
            'description' => 'isi',
            'photo' => $svg,
        ])->assertSessionHasErrors('photo');

        $this->assertSame(1, News::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_osis_can_still_upload_jpg_berita_photo()
    {
        Storage::fake('public');
        $osis = User::factory()->osis()->create();

        $this->actingAs($osis)->post(route('berita.store'), [
            'title' => 'Berita JPG',
            'description' => 'isi',
            'link_facebook' => 'https://facebook.com/x',
            'photo' => UploadedFile::fake()->image('ok.jpg'),
        ])->assertRedirect(route('berita.index'));

        Storage::disk('public')->assertExists(News::first()->photo);
    }

    public function test_berita_store_without_photo_is_a_validation_error_not_500()
    {
        $osis = User::factory()->osis()->create();

        $this->actingAs($osis)->post(route('berita.store'), [
            'title' => 'Tanpa Foto',
            'description' => 'isi',
            'link_facebook' => '-',
        ])->assertSessionHasErrors('photo');

        $this->assertSame(0, News::count());
    }
}
