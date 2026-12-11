<?php

namespace App\Http\Controllers\Api\Account;

use App\Http\Controllers\Api\Public\Concerns\PaginatesRequests;
use App\Http\Resources\Account\DownloadResource;
use App\Http\Resources\Account\ElearningResource;
use App\Http\Resources\Public\CourseResource;
use App\Models\Course;
use App\Models\Download;
use App\Models\Elearning;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Materi e-learning dan unduhan. Untuk semua akun login dengan email terverifikasi. */
class LearningController
{
    use PaginatesRequests;

    /** Materi e-learning satu mata pelajaran, terbaru lebih dulu. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 20)]
    public function elearnings(Request $request, Course $course): AnonymousResourceCollection
    {
        return ElearningResource::collection(
            $course->elearnings()->with('user:id,name', 'competency:id,name')->latest()->latest('id')
                ->paginate($this->perPage($request, 20)),
        )->additional(['course' => new CourseResource($course)]);
    }

    /** Daftar unduhan, terbaru lebih dulu. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 20)]
    public function downloads(Request $request): AnonymousResourceCollection
    {
        return DownloadResource::collection(Download::query()->latest('id')->paginate($this->perPage($request, 20)));
    }

    /** Unduh file materi. */
    public function elearningFile(Elearning $elearning): StreamedResponse
    {
        return $this->stream($elearning->document, $elearning->judul_materi);
    }

    /** Unduh file dari daftar unduhan. */
    public function downloadFile(Download $download): StreamedResponse
    {
        return $this->stream($download->document, $download->name);
    }

    private function stream(?string $path, string $title): StreamedResponse
    {
        $disk = Storage::disk('public');
        abort_unless(
            is_string($path) && str_starts_with($path, 'assets/') && ! str_contains($path, '..') && $disk->exists($path),
            404,
            'File tidak ditemukan.',
        );

        $name = Str::limit(trim(preg_replace('/[^\pL\pN ._-]+/u', ' ', $title)), 120, '') ?: 'file';

        return $disk->download($path, $name.'.'.pathinfo($path, PATHINFO_EXTENSION));
    }
}
