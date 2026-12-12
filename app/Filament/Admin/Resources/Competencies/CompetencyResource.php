<?php

namespace App\Filament\Admin\Resources\Competencies;

use App\Filament\Admin\Resources\Competencies\Pages\CreateCompetency;
use App\Filament\Admin\Resources\Competencies\Pages\EditCompetency;
use App\Filament\Admin\Resources\Competencies\Pages\ListCompetencies;
use App\Filament\Admin\Resources\Competencies\RelationManagers\GalleriesRelationManager;
use App\Filament\Forms\Editors;
use App\Models\Competency;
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

class CompetencyResource extends Resource
{
    protected static ?string $model = Competency::class;

    protected static ?string $slug = 'program-keahlian';

    protected static ?string $modelLabel = 'program keahlian';

    protected static ?string $pluralModelLabel = 'program keahlian';

    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    protected static ?int $navigationSort = 6;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama')->required()->maxLength(255)->columnSpanFull(),
            Editors::rich('description')->label('Deskripsi'),
            Editors::rich('muatan')->label('Muatan pembelajaran')->required(),
            Editors::rich('prospek')->label('Prospek kerja')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('galleries_count')->label('Foto')->counts('galleries'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [GalleriesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCompetencies::route('/'),
            'create' => CreateCompetency::route('/create'),
            'edit' => EditCompetency::route('/{record}/edit'),
        ];
    }
}
