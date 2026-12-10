<?php

use Illuminate\Support\Facades\Route;

/** Indeks API v1. Prefix `api/v1` dipasang di bootstrap/app.php. */
Route::get('/', fn () => ['name' => config('app.name'), 'version' => 'v1'])->name('api.v1.index');
