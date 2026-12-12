<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Api\Public\Concerns\PaginatesRequests;
use App\Http\Resources\Public\AchievementResource;
use App\Http\Resources\Public\AgendaResource;
use App\Http\Resources\Public\CourseResource;
use App\Http\Resources\Public\ExtracurricularResource;
use App\Http\Resources\Public\FacilityResource;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Course;
use App\Models\Extracurricular;
use App\Models\Facility;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Konten list sederhana untuk halaman publik. */
class ContentController
{
    use PaginatesRequests;

    /** Agenda sekolah, terbaru lebih dulu. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 20)]
    public function agendas(Request $request): AnonymousResourceCollection
    {
        return AgendaResource::collection(Agenda::query()->latest('id')->paginate($this->perPage($request, 20)));
    }

    /** Prestasi sekolah, terbaru lebih dulu. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 9)]
    public function achievements(Request $request): AnonymousResourceCollection
    {
        return AchievementResource::collection(Achievement::query()->latest()->latest('id')->paginate($this->perPage($request, 9)));
    }

    /** Sarana dan prasarana beserta galeri foto. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 20)]
    public function facilities(Request $request): AnonymousResourceCollection
    {
        return FacilityResource::collection(Facility::query()->with('galleries')->orderBy('id')->paginate($this->perPage($request, 20)));
    }

    /** Ekstrakurikuler. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 20)]
    public function extracurriculars(Request $request): AnonymousResourceCollection
    {
        return ExtracurricularResource::collection(Extracurricular::query()->orderBy('id')->paginate($this->perPage($request, 20)));
    }

    /**
     * Mata pelajaran untuk halaman e-learning publik. Filter `?category=` memakai kategori lama,
     * misalnya `Muatan Nasional`, `Muatan Kewilayahan`, `Muatan Peminatan Kejuruan`, `Kompetensi Keahlian`.
     */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 50)]
    public function courses(Request $request): AnonymousResourceCollection
    {
        $request->validate(['category' => ['sometimes', 'string', 'max:100']]);

        return CourseResource::collection(
            Course::query()
                ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
                ->orderBy('category')->orderBy('name')
                ->paginate($this->perPage($request, 50)),
        );
    }
}
