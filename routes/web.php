<?php

use Illuminate\Support\Facades\Route;

// Halaman publik dilayani Nuxt di www; root backend hanya penunjuk ke dokumentasi API di luar produksi.
Route::get('/', fn () => app()->isProduction() ? abort(404) : redirect('/docs/api'));
