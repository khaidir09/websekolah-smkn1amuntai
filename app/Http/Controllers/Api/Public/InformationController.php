<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Api\Public\Concerns\PaginatesRequests;
use App\Http\Resources\Public\InformationResource;
use App\Models\Information;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InformationController
{
    use PaginatesRequests;

    /** Daftar informasi terbaru. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 8)]
    public function index(Request $request): AnonymousResourceCollection
    {
        return InformationResource::collection(Information::query()->latest()->latest('id')->paginate($this->perPage($request, 8)));
    }

    /** Detail informasi, termasuk isi HTML yang sudah dibersihkan. */
    public function show(Information $information): InformationResource
    {
        return (new InformationResource($information))->asDetail();
    }
}
