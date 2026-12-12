<?php

namespace App\Filament\Admin\Resources\ClassRooms;

use App\Enums\Role;
use App\Filament\Admin\Resources\ClassRooms\Pages\ManageClassRooms;
use App\Models\ClassRoom;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ClassRoomResource extends Resource
{
    protected static ?string $model = ClassRoom::class;

    protected static ?string $slug = 'kelas';

    protected static ?string $modelLabel = 'kelas';

    protected static ?string $pluralModelLabel = 'kelas';

    protected static string|UnitEnum|null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama kelas')->required()->maxLength(255),
            Select::make('competencies_id')->label('Program keahlian')->relationship('competency', 'name')->required()->preload(),
            Select::make('users_id')->label('Wali kelas')->required()->searchable()->preload()
                ->relationship('user', 'name', fn (Builder $query) => $query->scopes(['role' => [Role::Guru->value]])),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Kelas')->searchable()->sortable(),
                TextColumn::make('competency.name')->label('Program keahlian'),
                TextColumn::make('user.name')->label('Wali kelas'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageClassRooms::route('/'),
        ];
    }
}
