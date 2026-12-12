<?php

use App\Filament\Admin\Pages\SambutanKepalaSekolah;
use App\Filament\Admin\Pages\StatistikSiswa;
use App\Filament\Admin\Pages\TataTertib;
use App\Filament\Admin\Pages\VisiMisi;
use App\Models\Rule;
use App\Models\Speech;
use App\Models\TotalStudent;
use App\Models\User;
use App\Models\Vision;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Storage::fake('public');
    Filament::setCurrentPanel('admin');
});

dataset('settingsPages', ['sambutan-kepala-sekolah', 'visi-misi', 'statistik-siswa', 'tata-tertib']);

it('renders each settings page for admin', function (string $slug) {
    $this->actingAs(User::factory()->admin()->create())->get("/admin/{$slug}")->assertOk();
})->with('settingsPages');

it('forbids settings pages for osis', function (string $slug) {
    $this->actingAs(User::factory()->osis()->create())->get("/admin/{$slug}")->assertForbidden();
})->with('settingsPages');

it('updates the existing first row instead of creating another', function () {
    $this->actingAs(User::factory()->admin()->create());
    $speech = Speech::create(['sambutan' => '<p>Lama</p>']);

    livewire(SambutanKepalaSekolah::class)
        ->assertSchemaStateSet(['sambutan' => '<p>Lama</p>'])
        ->fillForm(['sambutan' => '<p>Baru</p><script>x</script>', 'photo' => [UploadedFile::fake()->image('kepsek.jpg')]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Speech::count())->toBe(1)
        ->and($speech->fresh()->sambutan)->toBe('<p>Baru</p>')
        ->and($speech->fresh()->photo)->toStartWith('assets/about/');
});

it('creates the row when the table is empty', function () {
    $this->actingAs(User::factory()->admin()->create());

    livewire(VisiMisi::class)
        ->fillForm(['visi' => 'Unggul', 'misi' => '<p>m</p>', 'tujuan' => '<p>t</p>', 'sasaran' => '<p>s</p>'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Vision::sole()->visi)->toBe('Unggul');
});

it('validates student statistics as non-negative integers', function () {
    $this->actingAs(User::factory()->admin()->create());
    $values = collect(['x', 'xi', 'xii'])->crossJoin(array_keys(StatistikSiswa::JURUSAN))
        ->mapWithKeys(fn ($p) => ["{$p[0]}_{$p[1]}" => '30'])->all();

    livewire(StatistikSiswa::class)->fillForm([...$values, 'x_tkj' => '-1'])->call('save')->assertHasFormErrors(['x_tkj']);
    livewire(StatistikSiswa::class)->fillForm($values)->call('save')->assertHasNoFormErrors();

    expect(TotalStudent::sole()->xii_fkk)->toBe('30');
});

it('rejects a php file as tata tertib', function () {
    $this->actingAs(User::factory()->admin()->create());

    livewire(TataTertib::class)
        ->fillForm(['document' => [UploadedFile::fake()->createWithContent('x.php', '<?php echo 1;')]])
        ->call('save')
        ->assertHasFormErrors(['document']);

    expect(Rule::count())->toBe(0);
});
