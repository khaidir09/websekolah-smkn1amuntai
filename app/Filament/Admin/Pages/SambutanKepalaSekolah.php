<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Forms\Editors;
use App\Filament\Forms\Uploads;
use App\Models\Speech;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class SambutanKepalaSekolah extends SingletonSettingsPage
{
    protected static string $modelClass = Speech::class;

    protected static ?string $slug = 'sambutan-kepala-sekolah';

    protected static ?string $title = 'Sambutan Kepala Sekolah';

    protected static ?int $navigationSort = 10;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected function fields(): array
    {
        return [
            Uploads::image('photo', 'assets/about')->label('Foto kepala sekolah'),
            Editors::rich('sambutan')->label('Sambutan')->required(),
        ];
    }
}
