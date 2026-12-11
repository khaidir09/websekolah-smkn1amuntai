<?php

use App\Http\Controllers\Api\MeController;
use App\Http\Controllers\Api\Public\CompetencyController;
use App\Http\Controllers\Api\Public\ContentController;
use App\Http\Controllers\Api\Public\EmployeeController;
use App\Http\Controllers\Api\Public\HomeController;
use App\Http\Controllers\Api\Public\InformationController;
use App\Http\Controllers\Api\Public\NewsController;
use App\Http\Controllers\Api\Public\PageController;
use App\Http\Controllers\Api\Public\RegionController;
use App\Http\Controllers\Api\Public\SuggestionController;
use App\Http\Controllers\Api\Public\VideoController;
use Illuminate\Support\Facades\Route;

/** Indeks API v1. Prefix `api/v1` dipasang di bootstrap/app.php. */
Route::get('/', fn () => ['name' => config('app.name'), 'version' => 'v1'])->name('api.v1.index');

Route::get('/me', MeController::class)->middleware('auth:sanctum')->name('api.v1.me');

// API publik read-only untuk portal Nuxt.
Route::name('api.v1.')->group(function () {
    Route::get('home', HomeController::class)->name('home');

    Route::get('news', [NewsController::class, 'index'])->name('news.index');
    Route::get('news/{news}', [NewsController::class, 'show'])->whereNumber('news')->name('news.show');
    Route::get('informations', [InformationController::class, 'index'])->name('informations.index');
    Route::get('informations/{information}', [InformationController::class, 'show'])->whereNumber('information')->name('informations.show');

    Route::get('agendas', [ContentController::class, 'agendas'])->name('agendas.index');
    Route::get('achievements', [ContentController::class, 'achievements'])->name('achievements.index');
    Route::get('facilities', [ContentController::class, 'facilities'])->name('facilities.index');
    Route::get('extracurriculars', [ContentController::class, 'extracurriculars'])->name('extracurriculars.index');
    Route::get('courses', [ContentController::class, 'courses'])->name('courses.index');

    Route::get('competencies', [CompetencyController::class, 'index'])->name('competencies.index');
    Route::get('competencies/{competency}', [CompetencyController::class, 'show'])->whereNumber('competency')->name('competencies.show');

    Route::get('videos', [VideoController::class, 'index'])->name('videos.index');
    Route::get('videos/{category}', [VideoController::class, 'show'])->whereNumber('category')->name('videos.show');

    Route::get('teachers', [EmployeeController::class, 'teachers'])->name('teachers.index');
    Route::get('staff', [EmployeeController::class, 'staff'])->name('staff.index');

    Route::prefix('pages')->name('pages.')->controller(PageController::class)->group(function () {
        Route::get('sambutan', 'sambutan')->name('sambutan');
        Route::get('sejarah', 'sejarah')->name('sejarah');
        Route::get('visi-misi', 'visiMisi')->name('visi-misi');
        Route::get('tata-tertib', 'tataTertib')->name('tata-tertib');
        Route::get('struktur', 'struktur')->name('struktur');
    });

    Route::prefix('regions')->name('regions.')->controller(RegionController::class)->group(function () {
        Route::get('provinces', 'provinces')->name('provinces');
        Route::get('provinces/{province}/regencies', 'regencies')->where('province', '[0-9]{2}')->name('regencies');
        Route::get('regencies/{regency}/districts', 'districts')->where('regency', '[0-9]{4}')->name('districts');
    });

    Route::post('suggestions', [SuggestionController::class, 'store'])->middleware('throttle:suggestions')->name('suggestions.store');
});
