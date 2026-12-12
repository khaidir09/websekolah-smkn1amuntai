<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('stores a new avatar and deletes the old one', function (string $state) {
    Storage::disk('public')->put('assets/user/lama.png', 'x');
    $u = User::factory()->{$state}()->create(['avatar' => 'assets/user/lama.png']);

    $res = $this->actingAs($u)->postJson('/api/v1/me/avatar', ['photo' => UploadedFile::fake()->image('foto.jpg', 300, 300)])
        ->assertOk();

    $path = $u->fresh()->avatar;
    expect($path)->toStartWith('assets/user/')->not->toBe('assets/user/lama.png');
    Storage::disk('public')->assertExists($path);
    Storage::disk('public')->assertMissing('assets/user/lama.png');
    expect($res->json('data.avatar_url'))->toEndWith($path);
})->with(['siswa', 'tas', 'guru']);

it('rejects invalid avatar uploads', function (UploadedFile $file) {
    $u = User::factory()->siswa()->create();

    $this->actingAs($u)->postJson('/api/v1/me/avatar', ['photo' => $file])
        ->assertStatus(422)->assertJsonValidationErrors('photo');
    expect($u->fresh()->avatar)->toBeNull();
})->with([
    'php' => fn () => UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;'),
    // File asli (bukan fake) supaya MIME dibaca dari isi, bukan dari nama.
    'php disguised as jpg' => function () {
        $path = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($path, "<?php system('id');");

        return new UploadedFile($path, 'shell.jpg', 'image/jpeg', null, true);
    },
    'svg' => fn () => UploadedFile::fake()->createWithContent('a.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
    'too large' => fn () => UploadedFile::fake()->image('besar.jpg')->size(2049),
]);

it('requires a photo', function () {
    $this->actingAs(User::factory()->siswa()->create())->postJson('/api/v1/me/avatar', [])
        ->assertStatus(422)->assertJsonValidationErrors('photo');
});
