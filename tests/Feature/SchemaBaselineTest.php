<?php

use Illuminate\Support\Facades\Schema;

it('loads the production schema and framework tables', function () {
    foreach (['users', 'news', 'information', 'class_rooms', 'provinces', 'password_resets', 'failed_jobs',
        'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches'] as $t) {
        expect(Schema::hasTable($t))->toBeTrue("tabel {$t} tidak ada");
    }
});

it('framework tables migration is a no-op when tables already exist', function () {
    $m = require database_path('migrations/2026_12_12_000000_create_framework_tables.php');
    $m->up();
    expect(Schema::hasTable('sessions'))->toBeTrue();
});
