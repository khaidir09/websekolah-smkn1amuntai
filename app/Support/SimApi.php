<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Klien GET untuk endpoint statistik publik SIM sekolah. Kegagalan dicatat dan dikembalikan sebagai null. */
class SimApi
{
    /** @return array<string, mixed>|null */
    public static function get(?string $url, string $what): ?array
    {
        if (blank($url)) {
            return null;
        }

        try {
            $json = Http::timeout(5)->connectTimeout(3)->acceptJson()->get($url)->throw()->json();
        } catch (Throwable $e) {
            Log::warning("Statistik {$what} SIM gagal diambil: ".$e->getMessage());

            return null;
        }

        if (! is_array($json)) {
            Log::warning("Statistik {$what} SIM: respons bukan JSON.");

            return null;
        }

        return $json;
    }
}
