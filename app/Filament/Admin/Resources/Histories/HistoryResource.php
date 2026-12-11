<?php

namespace App\Filament\Admin\Resources\Histories;

use App\Filament\Admin\Resources\Histories\Pages\CreateHistory;
use App\Filament\Admin\Resources\Histories\Pages\EditHistory;
use App\Filament\Admin\Resources\Histories\Pages\ListHistories;
use App\Filament\Forms\Editors;
use App\Models\History;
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

class HistoryResource extends Resource
{
    protected static ?string $model = History::class;

    protected static ?string $slug = 'sejarah';

    protected static ?string $modelLabel = 'sejarah';

    protected static ?string $pluralModelLabel = 'sejarah';

    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $recordTitleAttribute = 'year';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('year')->label('Tahun')->required()->maxLength(255),
            Editors::rich('description')->label('Uraian')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('year')->label('Tahun')->sortable(),
                TextColumn::make('description')->label('Uraian')->html()->limit(80),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHistories::route('/'),
            'create' => CreateHistory::route('/create'),
            'edit' => EditHistory::route('/{record}/edit'),
        ];
    }
}
