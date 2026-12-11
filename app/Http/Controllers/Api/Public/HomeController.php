<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Resources\Public\AchievementResource;
use App\Http\Resources\Public\BannerResource;
use App\Http\Resources\Public\ExtracurricularResource;
use App\Http\Resources\Public\InformationResource;
use App\Http\Resources\Public\NewsResource;
use App\Models\Achievement;
use App\Models\Banner;
use App\Models\Competency;
use App\Models\CompetencyGallery;
use App\Models\Extracurricular;
use App\Models\Information;
use App\Models\News;
use App\Models\TotalStudent;
use App\Support\EmployeeStats;
use App\Support\PublicFile;
use App\Support\PublicHtml;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

/** Semua data beranda dalam satu respons (maksimal 8 query). */
class HomeController
{
    public function __invoke(): JsonResponse
    {
        $competencies = Competency::query()
            ->select(['id', 'name', 'muatan', 'prospek'])
            ->addSelect(['cover_photo' => CompetencyGallery::query()->select('photos')
                ->whereColumn('competencies_id', 'competencies.id')->orderBy('id')->limit(1)])
            ->orderBy('id')->get()
            ->map(fn (Competency $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => Str::slug($c->name),
                'muatan' => PublicHtml::clean($c->muatan),
                'prospek' => PublicHtml::clean($c->prospek),
                'cover_photo_url' => PublicFile::url($c->getAttribute('cover_photo')),
            ]);

        $students = TotalStudent::query()->orderBy('id')->first();
        $byClass = $students ? collect($students->only($students->getFillable()))->map(fn ($v) => (int) $v)->all() : null;

        return response()->json(['data' => [
            'banners' => BannerResource::collection(Banner::query()->orderBy('id')->get()),
            'competencies' => $competencies,
            'extracurriculars' => ExtracurricularResource::collection(Extracurricular::query()->orderBy('id')->get()),
            'informations' => InformationResource::collection(Information::query()->latest()->latest('id')->limit(7)->get()),
            'news' => NewsResource::collection(News::query()->latest()->latest('id')->limit(3)->get()),
            'achievements' => AchievementResource::collection(Achievement::query()->latest()->latest('id')->limit(5)->get()),
            'students' => $byClass === null ? null : ['total' => array_sum($byClass), 'by_class' => $byClass],
            'employees' => EmployeeStats::get(),
        ]]);
    }
}
