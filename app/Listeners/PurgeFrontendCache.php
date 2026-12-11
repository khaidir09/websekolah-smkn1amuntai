<?php

namespace App\Listeners;

use App\Events\ContentChanged;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Mengosongkan cache SSR portal Nuxt (`POST /api/_purge`) setiap kali konten publik berubah.
 *
 * Dijalankan setelah respons terkirim (`defer`) dan hanya sekali per request walaupun banyak
 * model disimpan (misalnya galeri). Kegagalan hanya dicatat: penyimpanan di panel tidak boleh
 * gagal karena Nuxt mati. SWR 60 detik tetap jadi batas atas konten basi.
 */
class PurgeFrontendCache
{
    public function handle(ContentChanged $event): void
    {
        $url = config('services.frontend.purge_url');
        $token = config('services.frontend.purge_token');

        if (blank($url) || blank($token)) {
            return;
        }

        defer(function () use ($url, $token, $event) {
            try {
                $response = Http::timeout(2)->connectTimeout(1)->acceptJson()
                    ->withHeaders(['X-Purge-Token' => $token])
                    ->post($url, ['type' => $event->type, 'id' => $event->id, 'action' => $event->action]);

                if ($response->failed()) {
                    Log::warning('Purge cache frontend gagal.', ['status' => $response->status(), 'type' => $event->type]);
                }
            } catch (Throwable $e) {
                Log::warning('Purge cache frontend gagal.', ['error' => $e->getMessage(), 'type' => $event->type]);
            }
        }, 'purge-frontend-cache');
    }
}
