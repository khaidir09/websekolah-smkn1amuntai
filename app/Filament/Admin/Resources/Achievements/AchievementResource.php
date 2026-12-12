<?php

namespace App\Filament\Admin\Resources\Achievements;

use App\Filament\Admin\Resources\Achievements\Pages\ManageAchievements;
use App\Filament\Forms\Uploads;
use App\Models\Achievement;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    protected static ?string $slug = 'prestasi';

    protected static ?string $modelLabel = 'prestasi';

    protected static ?string $pluralModelLabel = 'prestasi';

    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama prestasi')->required()->maxLength(255)->columnSpanFull(),
            Select::make('tingkat')->label('Tingkat')->required()->options(['Kabupaten' => 'Kabupaten', 'Provinsi' => 'Provinsi', 'Nasional' => 'Nasional']),
            TextInput::make('year')->label('Tahun')->required()->maxLength(255),
            Uploads::image('photo', 'assets/prestasi')->label('Foto')->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                ImageColumn::make('photo')->label('Foto')->disk('public'),
                TextColumn::make('name')->label('Prestasi')->searchable()->limit(50),
                TextColumn::make('tingkat')->label('Tingkat')->badge(),
                TextColumn::make('year')->label('Tahun')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAchievements::route('/'),
        ];
    }
}
