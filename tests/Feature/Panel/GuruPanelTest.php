<?php

use App\Filament\Guru\Resources\Elearnings\Pages\CreateElearning;
use App\Filament\Guru\Resources\Elearnings\Pages\EditElearning;
use App\Filament\Guru\Resources\Elearnings\Pages\ListElearnings;
use App\Filament\Guru\Resources\SiswaKelas\Pages\ListSiswaKelas;
use App\Filament\Pages\EditProfile;
use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\Course;
use App\Models\Elearning;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Storage::fake('public');
    Filament::setCurrentPanel('guru');
    $this->competency = Competency::factory()->create();
    $this->course = Course::create(['name' => 'Jaringan Dasar']);
});

function materiMilik(User $owner): Elearning
{
    return Elearning::create([
        'judul_materi' => 'Materi '.$owner->id, 'courses_id' => test()->course->id, 'class' => '10',
        'competencies_id' => test()->competency->id, 'users_id' => $owner->id,
        'document' => UploadedFile::fake()->create('m.pdf', 10, 'application/pdf')->store('assets/elearning', 'public'),
    ]);
}

it('lists only the logged in guru own materials', function () {
    $a = User::factory()->guru()->create();
    $b = User::factory()->guru()->create();
    $milikA = materiMilik($a);
    $milikB = materiMilik($b);

    $this->actingAs($a);
    livewire(ListElearnings::class)->assertCanSeeTableRecords([$milikA])->assertCanNotSeeTableRecords([$milikB]);
});

it('returns 404 when a guru opens another guru material', function () {
    $a = User::factory()->guru()->create();
    $milikB = materiMilik(User::factory()->guru()->create());

    $this->actingAs($a)->get("/guru/e-learning/{$milikB->id}/edit")->assertNotFound();
});

it('stores the owner from the session, not the request', function () {
    $a = User::factory()->guru()->create();
    $b = User::factory()->guru()->create();
    $this->actingAs($a);

    livewire(CreateElearning::class)
        ->fillForm([
            'judul_materi' => 'Subnetting', 'courses_id' => $this->course->id, 'class' => '11',
            'competencies_id' => $this->competency->id,
            'document' => UploadedFile::fake()->create('m.pdf', 10, 'application/pdf'),
        ])
        ->set('data.users_id', $b->id)
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Elearning::sole()->users_id)->toBe($a->id);
});

it('keeps the owner on update', function () {
    $a = User::factory()->guru()->create();
    $b = User::factory()->guru()->create();
    $milikA = materiMilik($a);
    $this->actingAs($a);

    livewire(EditElearning::class, ['record' => $milikA->getRouteKey()])
        ->fillForm(['judul_materi' => 'Diubah'])
        ->set('data.users_id', $b->id)
        ->call('save')
        ->assertHasNoFormErrors();

    expect($milikA->fresh())->judul_materi->toBe('Diubah')->users_id->toBe($a->id);
});

it('deletes own material together with its file', function () {
    $a = User::factory()->guru()->create();
    $milikA = materiMilik($a);
    $this->actingAs($a);

    livewire(ListElearnings::class)->callAction(TestAction::make('delete')->table($milikA));

    expect(Elearning::find($milikA->id))->toBeNull();
    Storage::disk('public')->assertMissing($milikA->document);
});

it('rejects executables as material documents', function () {
    $this->actingAs(User::factory()->guru()->create());

    livewire(CreateElearning::class)
        ->fillForm([
            'judul_materi' => 'X', 'courses_id' => $this->course->id, 'class' => '10', 'competencies_id' => $this->competency->id,
            'document' => UploadedFile::fake()->createWithContent('m.php', '<?php echo 1;'),
        ])
        ->call('create')
        ->assertHasFormErrors(['document']);
});

it('shows a wali kelas only the students of their class', function () {
    $k1 = ClassRoom::factory()->create();
    $k2 = ClassRoom::factory()->create();
    $wali = User::factory()->waliKelas($k1->id)->create();
    $siswaSendiri = User::factory()->siswa($k1->id)->create();
    $siswaLain = User::factory()->siswa($k2->id)->create();
    $guruSekelas = User::factory()->guru($k1->id)->create();

    $this->actingAs($wali);
    livewire(ListSiswaKelas::class)
        ->assertCanSeeTableRecords([$siswaSendiri])
        ->assertCanNotSeeTableRecords([$siswaLain, $guruSekelas]);

    $this->get("/guru/siswa-kelas/{$siswaSendiri->id}")->assertOk()->assertSee($siswaSendiri->name);
    $this->get("/guru/siswa-kelas/{$siswaLain->id}")->assertNotFound();
});

it('forbids class students for a guru without a class', function () {
    $siswa = User::factory()->siswa()->create();
    $this->actingAs(User::factory()->guru()->create());

    $this->get('/guru/siswa-kelas')->assertForbidden();
    // Binding record (query kosong) terjadi sebelum cek akses, jadi 404; data tetap tidak bocor.
    $this->get("/guru/siswa-kelas/{$siswa->id}")->assertNotFound();
});

it('exposes no write routes for class students', function () {
    $routes = collect(app('router')->getRoutes()->getRoutesByName())->keys();

    expect($routes->filter(fn ($n) => str_starts_with($n, 'filament.guru.resources.siswa-kelas.'))->values()->all())
        ->toEqualCanonicalizing(['filament.guru.resources.siswa-kelas.index', 'filament.guru.resources.siswa-kelas.view']);
});

it('rejects a profile photo over 2 MB with a clear message', function () {
    $guru = User::factory()->guru()->create();
    $this->actingAs($guru);

    livewire(EditProfile::class)
        ->fillForm(['avatar' => [UploadedFile::fake()->image('besar.jpg')->size(4000)]])
        ->call('save')
        ->assertHasFormErrors(['avatar'])
        ->assertSee('Foto profil maksimal 2 MB.');
});

it('updates name, photo and password from the profile page', function () {
    $guru = User::factory()->guru()->create(['password' => 'lama12345']);
    $this->actingAs($guru);

    livewire(EditProfile::class)
        ->fillForm([
            'name' => 'Nama Baru', 'avatar' => [UploadedFile::fake()->image('ok.jpg')],
            'password' => 'baru12345', 'passwordConfirmation' => 'baru12345', 'currentPassword' => 'lama12345',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $guru->refresh();
    expect($guru->name)->toBe('Nama Baru')
        ->and($guru->avatar)->toStartWith('assets/user/')
        ->and(Hash::check('baru12345', $guru->password))->toBeTrue();
});
