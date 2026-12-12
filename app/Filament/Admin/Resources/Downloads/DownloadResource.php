<?php

namespace App\Filament\Admin\Resources\Downloads;

use App\Enums\Role;
use App\Filament\Admin\Resources\Downloads\Pages\ManageDownloads;
use App\Filament\Forms\Uploads;
use App\Models\Download;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DownloadResource extends Resource
{
    protected static ?string $model = Download::class;

    protected static ?string $slug = 'unduhan';

    protected static ?string $modelLabel = 'unduhan';

    protected static ?string $pluralModelLabel = 'unduhan';

    protected static string|UnitEnum|null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowDownTray;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama berkas')->required()->maxLength(255),
            Uploads::attachment('document', 'assets/download')->label('Berkas')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('created_at')->label('Dibuat')->dateTime('d M Y')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    /** Policy model ini mengizinkan semua user login melihat daftar (untuk portal); panel admin hanya untuk admin. */
    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasRole(Role::Admin);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDownloads::route('/'),
        ];
    }
}
