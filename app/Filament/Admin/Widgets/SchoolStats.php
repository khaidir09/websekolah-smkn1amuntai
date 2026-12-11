<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\Role;
use App\Models\Information;
use App\Models\News;
use App\Models\Suggestion;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Ringkasan seperti dashboard admin lama. Hanya untuk admin. */
class SchoolStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasRole(Role::Admin);
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Guru', User::role(Role::Guru->value)->count()),
            Stat::make('Tenaga administrasi', User::role(Role::Tas->value)->count()),
            Stat::make('Akun siswa', User::role(Role::Siswa->value)->count()),
            Stat::make('Berita', News::count()),
            Stat::make('Informasi', Information::count()),
            Stat::make('Saran masuk', Suggestion::count()),
        ];
    }
}
