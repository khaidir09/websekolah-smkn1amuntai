<?php

namespace App\Filament\Admin\Pages;

use App\Models\TotalStudent;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class StatistikSiswa extends SingletonSettingsPage
{
    protected static string $modelClass = TotalStudent::class;

    protected static ?string $slug = 'statistik-siswa';

    protected static ?string $title = 'Statistik Jumlah Siswa';

    protected static ?string $navigationLabel = 'Statistik Siswa';

    protected static ?int $navigationSort = 12;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    /** Kolom tabel `total_students`: {tingkat}_{jurusan}. */
    public const JURUSAN = ['mm' => 'MM', 'tkj' => 'TKJ', 'bdp' => 'BDP', 'akl' => 'AKL', 'otkp' => 'OTKP', 'fkk' => 'FKK'];

    protected function fields(): array
    {
        return collect(['x' => 'Kelas X', 'xi' => 'Kelas XI', 'xii' => 'Kelas XII'])
            ->map(fn (string $label, string $tingkat) => Section::make($label)->columns(6)->schema(
                collect(self::JURUSAN)->map(fn (string $jurusan, string $key) => TextInput::make("{$tingkat}_{$key}")
                    ->label($jurusan)->required()->integer()->minValue(0)->maxValue(9999)
                )->values()->all()
            ))
            ->values()->all();
    }
}
