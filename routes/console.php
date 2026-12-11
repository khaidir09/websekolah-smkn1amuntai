<?php

use Illuminate\Support\Facades\Schedule;

// Dijalankan oleh timer systemd `smkn1amuntai-scheduler` (php artisan schedule:run tiap menit).
Schedule::command('auth:clear-resets')->daily();
Schedule::command('queue:prune-failed --hours=336')->daily();
Schedule::command('cache:prune-stale-tags')->hourly()->when(fn () => config('cache.default') === 'redis');
