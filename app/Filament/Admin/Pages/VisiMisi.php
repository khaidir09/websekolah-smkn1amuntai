<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Forms\Editors;
use App\Models\Vision;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Support\Icons\Heroicon;

class VisiMisi extends SingletonSettingsPage
{
    protected static string $modelClass = Vision::class;

    protected static ?string $slug = 'visi-misi';

    protected static ?string $title = 'Visi, Misi, Tujuan & Sasaran';

    protected static ?string $navigationLabel = 'Visi & Misi';

    protected static ?int $navigationSort = 11;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected function fields(): array
    {
        return [
            // Visi ditampilkan sebagai teks biasa di halaman publik.
            Textarea::make('visi')->label('Visi')->required()->rows(3)->columnSpanFull(),
            Editors::rich('misi')->label('Misi')->required(),
            Editors::rich('tujuan')->label('Tujuan')->required(),
            Editors::rich('sasaran')->label('Sasaran')->required(),
        ];
    }
}
