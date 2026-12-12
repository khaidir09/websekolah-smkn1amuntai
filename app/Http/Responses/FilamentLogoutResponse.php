<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\LogoutResponse;
use Illuminate\Http\RedirectResponse;

/** Setelah keluar dari panel Filament (admin/guru), kembali ke beranda situs, bukan ke halaman login panel. */
class FilamentLogoutResponse implements LogoutResponse
{
    public function toResponse($request): RedirectResponse
    {
        return redirect()->away(config('app.frontend_url'));
    }
}
