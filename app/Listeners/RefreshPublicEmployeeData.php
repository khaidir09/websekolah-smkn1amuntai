<?php

namespace App\Listeners;

use App\Events\ContentChanged;
use App\Models\User;
use App\Support\EmployeeStats;
use Spatie\Permission\Events\RoleAttachedEvent;
use Spatie\Permission\Events\RoleDetachedEvent;

/**
 * Peran guru/TAS menentukan siapa yang tampil di halaman tenaga pendidik/administrasi dan
 * statistik beranda, jadi perubahan peran user diperlakukan sebagai perubahan konten publik.
 */
class RefreshPublicEmployeeData
{
    public function handle(RoleAttachedEvent|RoleDetachedEvent $event): void
    {
        if (! $event->model instanceof User) {
            return;
        }

        EmployeeStats::forget();
        ContentChanged::dispatch($event->model->getTable(), (int) $event->model->getKey(), 'saved');
    }
}
