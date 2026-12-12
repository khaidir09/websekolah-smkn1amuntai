<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Api\Public\Concerns\PaginatesRequests;
use App\Http\Resources\Public\NewsResource;
use App\Models\News;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NewsController
{
    use PaginatesRequests;

    /** Daftar berita terbaru. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 6)]
    public function index(Request $request): AnonymousResourceCollection
    {
        return NewsResource::collection(News::query()->latest()->latest('id')->paginate($this->perPage($request, 6)));
    }

    /** Detail berita, termasuk isi HTML yang sudah dibersihkan. */
    public function show(News $news): NewsResource
    {
        return (new NewsResource($news))->asDetail();
    }
}
