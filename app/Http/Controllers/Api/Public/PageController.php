<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Resources\Public\HistoryResource;
use App\Http\Resources\Public\OrganizationResource;
use App\Models\History;
use App\Models\Organization;
use App\Models\Rule;
use App\Models\Speech;
use App\Models\Vision;
use App\Support\PublicFile;
use App\Support\PublicHtml;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Halaman profil sekolah. Konten tunggal (sambutan, visi misi, tata tertib) memakai baris pertama,
 * sama seperti halaman pengaturan di panel. Kalau belum diisi, `data` bernilai null.
 */
class PageController
{
    /** Sambutan kepala sekolah. */
    public function sambutan(): JsonResponse
    {
        $speech = Speech::query()->orderBy('id')->first();

        return response()->json(['data' => $speech ? [
            'sambutan' => PublicHtml::clean($speech->sambutan),
            'photo_url' => PublicFile::url($speech->photo),
            'updated_at' => $speech->updated_at,
        ] : null]);
    }

    /** Visi, misi, tujuan, dan sasaran sekolah. */
    public function visiMisi(): JsonResponse
    {
        $vision = Vision::query()->orderBy('id')->first();

        return response()->json(['data' => $vision ? [
            'visi' => PublicHtml::clean($vision->visi),
            'misi' => PublicHtml::clean($vision->misi),
            'tujuan' => PublicHtml::clean($vision->tujuan),
            'sasaran' => PublicHtml::clean($vision->sasaran),
            'updated_at' => $vision->updated_at,
        ] : null]);
    }

    /** Dokumen tata tertib sekolah. */
    public function tataTertib(): JsonResponse
    {
        $rule = Rule::query()->orderBy('id')->first();

        return response()->json(['data' => $rule ? [
            'document_url' => PublicFile::url($rule->document),
            'updated_at' => $rule->updated_at,
        ] : null]);
    }

    /** Sejarah sekolah, urut tahun. */
    public function sejarah(): AnonymousResourceCollection
    {
        return HistoryResource::collection(History::query()->orderBy('year')->orderBy('id')->get());
    }

    /** Struktur organisasi sekolah. */
    public function struktur(): AnonymousResourceCollection
    {
        return OrganizationResource::collection(Organization::query()->with('user')->orderBy('id')->get());
    }
}
