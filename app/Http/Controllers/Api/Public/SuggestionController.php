<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Requests\Api\StoreSuggestionRequest;
use App\Models\Suggestion;
use Illuminate\Http\JsonResponse;

class SuggestionController
{
    /**
     * Kirim saran dari pengunjung. Dibatasi 3 per menit dan 20 per hari per IP, dan diverifikasi Cloudflare Turnstile.
     */
    public function store(StoreSuggestionRequest $request): JsonResponse
    {
        Suggestion::create($request->safe()->only(['name', 'phone_number', 'saran']));

        return response()->json(['message' => 'Terima kasih, saran Anda sudah kami terima.'], 201);
    }
}
