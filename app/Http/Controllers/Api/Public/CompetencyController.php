<?php

namespace App\Http\Controllers\Api\Public;

use App\Enums\Role;
use App\Http\Resources\Public\CompetencyResource;
use App\Models\Competency;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CompetencyController
{
    /** Program keahlian beserta galeri foto. */
    public function index(): AnonymousResourceCollection
    {
        return CompetencyResource::collection(Competency::query()->with('galleries')->orderBy('id')->get());
    }

    /** Detail program keahlian, galeri, dan guru produktifnya (nama dan foto saja). */
    public function show(Competency $competency): CompetencyResource
    {
        return new CompetencyResource($competency->load([
            'galleries',
            'teachers' => fn ($q) => $q->role(Role::Guru)->orderBy('name'),
        ]));
    }
}
