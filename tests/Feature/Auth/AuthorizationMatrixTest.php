<?php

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
use App\Models\Rule;
use App\Models\Speech;
use App\Models\Suggestion;
use App\Models\TotalStudent;
use App\Models\User;
use App\Models\VideoCategory;
use App\Models\VideoItem;
use App\Models\Vision;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;

const ADMIN_ONLY_MODELS = [
    Achievement::class, Agenda::class, Banner::class, ClassRoom::class, Competency::class,
    CompetencyGallery::class, Course::class, Extracurricular::class, Facility::class,
    FacilityGallery::class, History::class, Organization::class, Rule::class, Speech::class,
    Suggestion::class, TotalStudent::class, VideoCategory::class, VideoItem::class, Vision::class,
];

/** Bangun aktor dan target; kelas A dan B untuk uji pembatasan wali kelas. */
function authWorld(): array
{
    $a = ClassRoom::factory()->create();
    $b = ClassRoom::factory()->create();
    $guruLain = User::factory()->guru()->create();
    $guru = User::factory()->guru()->create();

    return [
        'admin' => User::factory()->admin()->create(),
        'osis' => User::factory()->osis()->create(),
        'guru' => $guru,
        'guru_lain' => $guruLain,
        'wali' => User::factory()->waliKelas($a->id)->create(),
        'tas' => User::factory()->tas()->create(),
        'tas_lain' => User::factory()->tas()->create(),
        'siswa' => User::factory()->siswa($a->id)->create(),
        'siswa_a' => User::factory()->siswa($a->id)->create(),
        'siswa_b' => User::factory()->siswa($b->id)->create(),
        'guru_kelas_a' => User::factory()->guru($a->id)->create(),
        'tanpa_peran' => User::factory()->create(['status' => null]),
        'news' => new News,
        'information' => new Information,
        'agenda' => new Agenda,
        'elearning_guru' => (new Elearning)->forceFill(['users_id' => $guru->id]),
        'elearning_lain' => (new Elearning)->forceFill(['users_id' => $guruLain->id]),
        'download' => new Download,
    ];
}

it('has a policy for every managed model', function () {
    $missing = collect(File::files(app_path('Models')))
        ->map(fn ($f) => 'App\\Models\\'.$f->getFilenameWithoutExtension())
        ->reject(fn ($c) => in_array(class_basename($c), ['Province', 'Regency', 'District']))
        ->filter(fn ($c) => Gate::getPolicyFor($c) === null)->values()->all();
    expect($missing)->toBe([]);
});

// [aktor, ability, target (kunci world atau kelas), expected]
it('follows the authorization matrix', function (string $actor, string $ability, string $target, bool $expected) {
    $world = authWorld();
    $subject = $world[$target] ?? $target;
    $user = $world[$actor];

    expect(Gate::forUser($user)->allows($ability, $subject))->toBe($expected);
})->with([
    'admin create News' => ['admin', 'create', News::class, true],
    'admin create Agenda' => ['admin', 'create', Agenda::class, true],
    'admin create User' => ['admin', 'create', User::class, true],
    'admin create Elearning' => ['admin', 'create', Elearning::class, true],
    'admin delete diri sendiri' => ['admin', 'delete', 'admin', false],
    'admin delete user lain' => ['admin', 'delete', 'siswa_a', true],
    'admin manageRoles' => ['admin', 'manageRoles', 'siswa_a', true],
    'admin update Elearning guru' => ['admin', 'update', 'elearning_lain', true],

    'osis create News' => ['osis', 'create', News::class, true],
    'osis update News' => ['osis', 'update', 'news', true],
    'osis delete News' => ['osis', 'delete', 'news', true],
    'osis create Information' => ['osis', 'create', Information::class, true],
    'osis update Information' => ['osis', 'update', 'information', true],
    'osis delete Information' => ['osis', 'delete', 'information', true],
    'osis create Agenda' => ['osis', 'create', Agenda::class, false],
    'osis viewAny User' => ['osis', 'viewAny', User::class, false],
    'osis manageRoles' => ['osis', 'manageRoles', 'siswa_a', false],

    'guru create Elearning' => ['guru', 'create', Elearning::class, true],
    'guru update Elearning sendiri' => ['guru', 'update', 'elearning_guru', true],
    'guru delete Elearning sendiri' => ['guru', 'delete', 'elearning_guru', true],
    'guru update Elearning lain' => ['guru', 'update', 'elearning_lain', false],
    'guru delete Elearning lain' => ['guru', 'delete', 'elearning_lain', false],
    'guru create News' => ['guru', 'create', News::class, false],
    'guru viewAny User' => ['guru', 'viewAny', User::class, false],

    'wali viewAny User' => ['wali', 'viewAny', User::class, true],
    'wali view siswa kelas A' => ['wali', 'view', 'siswa_a', true],
    'wali view siswa kelas B' => ['wali', 'view', 'siswa_b', false],
    'wali view guru lain kelas A' => ['wali', 'view', 'guru_kelas_a', false],
    'wali update siswa kelas A' => ['wali', 'update', 'siswa_a', false],
    'wali manageRoles' => ['wali', 'manageRoles', 'siswa_a', false],

    'tas create Elearning' => ['tas', 'create', Elearning::class, false],
    'tas view diri sendiri' => ['tas', 'view', 'tas', true],
    'tas update diri sendiri' => ['tas', 'update', 'tas', true],
    'tas view user lain' => ['tas', 'view', 'tas_lain', false],

    'siswa view Elearning' => ['siswa', 'view', 'elearning_guru', true],
    'siswa view Download' => ['siswa', 'view', 'download', true],
    'siswa create Elearning' => ['siswa', 'create', Elearning::class, false],
    'siswa view siswa lain sekelas' => ['siswa', 'view', 'siswa_a', false],
    'siswa update Download' => ['siswa', 'update', 'download', false],

    'tanpa_peran view Elearning' => ['tanpa_peran', 'view', 'elearning_guru', true],
    'tanpa_peran create Elearning' => ['tanpa_peran', 'create', Elearning::class, false],
    'tanpa_peran create News' => ['tanpa_peran', 'create', News::class, false],
    'tanpa_peran create Agenda' => ['tanpa_peran', 'create', Agenda::class, false],
    'tanpa_peran create User' => ['tanpa_peran', 'create', User::class, false],
    'tanpa_peran create Download' => ['tanpa_peran', 'create', Download::class, false],
]);

it('limits admin-only models to admin', function (string $model) {
    $world = authWorld();

    expect(Gate::forUser($world['admin'])->allows('update', new $model))->toBeTrue()
        ->and(Gate::forUser($world['osis'])->allows('update', new $model))->toBeFalse();
})->with(ADMIN_ONLY_MODELS);
