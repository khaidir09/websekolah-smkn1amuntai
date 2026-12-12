<?php

namespace App\Filament\Admin\Resources\Agendas;

use App\Filament\Admin\Resources\Agendas\Pages\ManageAgendas;
use App\Models\Agenda;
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

class AgendaResource extends Resource
{
    protected static ?string $model = Agenda::class;

    protected static ?string $slug = 'agenda';

    protected static ?string $modelLabel = 'agenda';

    protected static ?string $pluralModelLabel = 'agenda';

    protected static string|UnitEnum|null $navigationGroup = 'Publikasi';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama kegiatan')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('date')->label('Tanggal')->required()->maxLength(255)->placeholder('mis. Senin, 12 Januari 2027'),
            TextInput::make('time')->label('Waktu')->required()->maxLength(255)->placeholder('mis. 08.00–12.00 WITA'),
            TextInput::make('location')->label('Tempat')->required()->maxLength(255)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Kegiatan')->searchable()->limit(50),
                TextColumn::make('date')->label('Tanggal'),
                TextColumn::make('location')->label('Tempat'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAgendas::route('/'),
        ];
    }
}
