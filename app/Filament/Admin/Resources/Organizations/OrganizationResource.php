<?php

namespace App\Filament\Admin\Resources\Organizations;

use App\Enums\Role;
use App\Filament\Admin\Resources\Organizations\Pages\ManageOrganizations;
use App\Models\Organization;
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

class OrganizationResource extends Resource
{
    protected static ?string $model = Organization::class;

    protected static ?string $slug = 'struktur-organisasi';

    protected static ?string $modelLabel = 'jabatan';

    protected static ?string $pluralModelLabel = 'struktur organisasi';

    protected static ?string $navigationLabel = 'Struktur Organisasi';

    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'jabatan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('jabatan')->label('Jabatan')->required()->maxLength(255),
            Select::make('users_id')->label('Pejabat')->required()->searchable()->preload()
                ->relationship('user', 'name', fn (Builder $query) => $query->scopes(['role' => [[Role::Guru->value, Role::Tas->value]]])),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('jabatan')->label('Jabatan')->searchable(),
                TextColumn::make('user.name')->label('Nama')->searchable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageOrganizations::route('/'),
        ];
    }
}
