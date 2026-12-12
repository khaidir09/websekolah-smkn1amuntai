<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Resources\Public\VideoCategoryResource;
use App\Models\VideoCategory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VideoController
{
    /** Kategori galeri video beserta jumlah videonya. */
    public function index(): AnonymousResourceCollection
    {
        return VideoCategoryResource::collection(VideoCategory::query()->withCount('videos')->orderBy('id')->get());
    }

    /** Satu kategori beserta semua videonya (terbaru lebih dulu). */
    public function show(VideoCategory $category): VideoCategoryResource
    {
        return new VideoCategoryResource($category->load(['videos' => fn ($q) => $q->latest('id')])->loadCount('videos'));
    }
}
