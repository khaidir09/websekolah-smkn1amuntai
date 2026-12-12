<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Forms\Uploads;
use App\Models\Rule;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class TataTertib extends SingletonSettingsPage
{
    protected static string $modelClass = Rule::class;

    protected static ?string $slug = 'tata-tertib';

    protected static ?string $title = 'Tata Tertib Sekolah';

    protected static ?int $navigationSort = 13;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected function fields(): array
    {
        return [
            // Direktori lama untuk tata tertib memang assets/informasi.
            Uploads::document('document', 'assets/informasi')->label('Dokumen tata tertib')->required(),
        ];
    }
}
