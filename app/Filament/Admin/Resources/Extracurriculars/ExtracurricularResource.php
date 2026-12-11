<?php

namespace App\Filament\Admin\Resources\Extracurriculars;

use App\Filament\Admin\Resources\Extracurriculars\Pages\ManageExtracurriculars;
use App\Filament\Forms\Uploads;
use App\Models\Extracurricular;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ExtracurricularResource extends Resource
{
    protected static ?string $model = Extracurricular::class;

    protected static ?string $slug = 'ekstrakurikuler';

    protected static ?string $modelLabel = 'ekstrakurikuler';

    protected static ?string $pluralModelLabel = 'ekstrakurikuler';

    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama')->required()->maxLength(255),
            TextInput::make('mentor')->label('Pembina')->required()->maxLength(255),
            TextInput::make('phone')->label('Telepon')->tel()->required()->maxLength(255),
            Uploads::image('photo', 'assets/ekstrakurikuler')->label('Foto')->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')->label('Foto')->disk('public'),
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('mentor')->label('Pembina'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageExtracurriculars::route('/'),
        ];
    }
}
