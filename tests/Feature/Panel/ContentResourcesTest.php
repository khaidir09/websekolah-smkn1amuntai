<?php

use App\Filament\Admin\Resources\Competencies\Pages\EditCompetency;
use App\Filament\Admin\Resources\Competencies\RelationManagers\GalleriesRelationManager as CompetencyGalleries;
use App\Filament\Admin\Resources\Facilities\Pages\EditFacility;
use App\Filament\Admin\Resources\Facilities\RelationManagers\GalleriesRelationManager as FacilityGalleries;
use App\Filament\Admin\Resources\VideoItems\Pages\ManageVideoItems;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Banner;
use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\CompetencyGallery;
use App\Models\Course;
use App\Models\Download;
use App\Models\Elearning;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\FacilityGallery;
use App\Models\History;
use App\Models\Information;
use App\Models\News;
use App\Models\Organization;
use App\Models\Suggestion;
use App\Models\User;
use App\Models\VideoCategory;
use App\Models\VideoItem;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Storage::fake('public');
    Filament::setCurrentPanel('admin');
    $this->admin = User::factory()->admin()->create();
    $this->actingAs($this->admin);
});

it('renders every index and edit page with data', function () {
    $guru = User::factory()->guru()->create();
    $competency = Competency::factory()->create();
    $facility = Facility::create(['name' => 'Lab', 'description' => '<p>x</p>']);
    $category = VideoCategory::create(['name' => 'Kegiatan']);
    $course = Course::create(['name' => 'Jaringan Dasar', 'category' => 'Kompetensi Keahlian']);
    $records = [
        News::factory()->create(), Information::factory()->create(),
        Agenda::create(['name' => 'Rapat', 'date' => 'Senin', 'time' => '08.00', 'location' => 'Aula']),
        Banner::create(['title' => 'PPDB', 'photo' => 'assets/banner/a.jpg', 'url' => 'https://x.test']),
        $category, VideoItem::create(['name' => 'Video', 'videos' => 'https://www.youtube.com/embed/abcdefghijk', 'video_categories_id' => $category->id]),
        Achievement::create(['name' => 'Juara', 'tingkat' => 'Provinsi', 'year' => '2026', 'photo' => 'assets/prestasi/a.jpg']),
        History::create(['year' => '1965', 'description' => '<p>Berdiri</p>']),
        Extracurricular::create(['name' => 'Pramuka', 'mentor' => 'Pak A', 'photo' => 'assets/ekstrakurikuler/a.jpg', 'phone' => '08']),
        Organization::create(['jabatan' => 'Kepala Sekolah', 'users_id' => $guru->id]),
        $facility, $competency, $course,
        ClassRoom::create(['name' => 'X TKJ 1', 'users_id' => $guru->id, 'competencies_id' => $competency->id]),
        Download::create(['name' => 'Formulir', 'document' => 'assets/download/a.pdf']),
        Elearning::create(['judul_materi' => 'IP', 'courses_id' => $course->id, 'class' => '10', 'competencies_id' => $competency->id, 'users_id' => $guru->id, 'document' => 'assets/elearning/a.pdf']),
        Suggestion::create(['name' => 'Wali', 'phone_number' => '08', 'saran' => 'Bagus']),
        $guru,
    ];
    FacilityGallery::create(['photos' => 'assets/facility/a.jpg', 'facilities_id' => $facility->id]);

    foreach (Filament::getPanel('admin')->getResources() as $resource) {
        $this->get($resource::getUrl('index'))->assertOk();
        if ($resource::hasPage('edit')) {
            $record = collect($records)->first(fn ($r) => $r instanceof ($resource::getModel()));
            $this->get($resource::getUrl('edit', ['record' => $record]))->assertOk();
        }
    }
});

it('adds and deletes gallery photos through the relation manager', function (string $page, string $manager, Closure $owner, string $model, string $dir) {
    $record = $owner();

    livewire($manager, ['ownerRecord' => $record, 'pageClass' => $page])
        ->callAction(TestAction::make('create')->table(), ['photos' => [UploadedFile::fake()->image('ok.jpg')]])
        ->assertHasNoFormErrors();

    $gallery = $model::sole();
    expect($gallery->photos)->toStartWith($dir);
    Storage::disk('public')->assertExists($gallery->photos);

    livewire($manager, ['ownerRecord' => $record, 'pageClass' => $page])
        ->callAction(TestAction::make('delete')->table($gallery));

    expect($model::count())->toBe(0);
    Storage::disk('public')->assertMissing($gallery->photos);
})->with([
    'sarana' => [EditFacility::class, FacilityGalleries::class, fn () => Facility::create(['name' => 'Lab', 'description' => '-']), FacilityGallery::class, 'assets/facility/'],
    'program keahlian' => [EditCompetency::class, CompetencyGalleries::class, fn () => Competency::factory()->create(), CompetencyGallery::class, 'assets/competency/'],
]);

it('rejects php, svg and oversized gallery uploads', function (UploadedFile $file) {
    $facility = Facility::create(['name' => 'Lab', 'description' => '-']);

    livewire(FacilityGalleries::class, ['ownerRecord' => $facility, 'pageClass' => EditFacility::class])
        ->callAction(TestAction::make('create')->table(), ['photos' => [$file]])
        ->assertHasFormErrors(['photos']);

    expect(FacilityGallery::count())->toBe(0);
})->with([
    'php' => fn () => UploadedFile::fake()->createWithContent('x.php', '<?php echo 1;'),
    'svg' => fn () => UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
    'over 2 MB' => fn () => UploadedFile::fake()->image('big.jpg')->size(2049),
]);

it('only accepts youtube embed urls for videos', function (string $url, bool $ok) {
    $category = VideoCategory::create(['name' => 'Kegiatan']);

    $test = livewire(ManageVideoItems::class)
        ->callAction('create', ['name' => 'Video', 'video_categories_id' => $category->id, 'videos' => $url]);

    $ok ? $test->assertHasNoFormErrors() : $test->assertHasFormErrors(['videos']);
})->with([
    'embed' => ['https://www.youtube.com/embed/dQw4w9WgXcQ', true],
    'nocookie' => ['https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?start=10', true],
    'javascript' => ['javascript:alert(1)', false],
    'other site' => ['https://evil.test/embed/dQw4w9WgXcQ', false],
    'watch url' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', false],
]);
