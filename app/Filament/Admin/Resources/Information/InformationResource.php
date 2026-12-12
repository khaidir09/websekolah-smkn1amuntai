<?php

namespace App\Filament\Admin\Resources\Information;

use App\Filament\Admin\Resources\Information\Pages\CreateInformation;
use App\Filament\Admin\Resources\Information\Pages\EditInformation;
use App\Filament\Admin\Resources\Information\Pages\ListInformation;
use App\Filament\Forms\Editors;
use App\Filament\Forms\Uploads;
use App\Models\Information;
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

class InformationResource extends Resource
{
    protected static ?string $model = Information::class;

    protected static ?string $slug = 'informasi';

    protected static ?string $modelLabel = 'informasi';

    protected static ?string $pluralModelLabel = 'informasi';

    protected static string|UnitEnum|null $navigationGroup = 'Publikasi';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Judul')->required()->maxLength(255)->columnSpanFull(),
            Uploads::attachment('document', 'assets/informasi')->label('Lampiran'),
            Editors::rich('description')->label('Isi informasi')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->limit(60),
                TextColumn::make('created_at')->label('Dibuat')->dateTime('d M Y')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInformation::route('/'),
            'create' => CreateInformation::route('/create'),
            'edit' => EditInformation::route('/{record}/edit'),
        ];
    }
}
