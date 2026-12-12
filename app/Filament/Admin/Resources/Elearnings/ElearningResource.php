<?php

namespace App\Filament\Admin\Resources\Elearnings;

use App\Enums\Role;
use App\Filament\Admin\Resources\Elearnings\Pages\CreateElearning;
use App\Filament\Admin\Resources\Elearnings\Pages\EditElearning;
use App\Filament\Admin\Resources\Elearnings\Pages\ListElearnings;
use App\Filament\Forms\Uploads;
use App\Models\Elearning;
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

/** E-learning semua guru (admin). Guru mengelola miliknya sendiri di panel guru. */
class ElearningResource extends Resource
{
    protected static ?string $model = Elearning::class;

    protected static ?string $slug = 'e-learning';

    protected static ?string $modelLabel = 'materi e-learning';

    protected static ?string $pluralModelLabel = 'materi e-learning';

    protected static string|UnitEnum|null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedComputerDesktop;

    protected static ?string $recordTitleAttribute = 'judul_materi';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul_materi')->label('Judul materi')->required()->columnSpanFull(),
            Select::make('users_id')->label('Guru')->required()->searchable()->preload()
                ->relationship('user', 'name', fn (Builder $query) => $query->scopes(['role' => [Role::Guru->value]])),
            Select::make('courses_id')->label('Mata pelajaran')->relationship('course', 'name')->required()->searchable()->preload(),
            Select::make('class')->label('Kelas')->required()->options(['10' => 'X', '11' => 'XI', '12' => 'XII']),
            Select::make('competencies_id')->label('Program keahlian')->relationship('competency', 'name')->required()->preload(),
            Uploads::document('document', 'assets/elearning')->label('Dokumen')->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('judul_materi')->label('Judul')->searchable()->limit(50),
                TextColumn::make('user.name')->label('Guru')->searchable(),
                TextColumn::make('course.name')->label('Mapel'),
                TextColumn::make('class')->label('Kelas'),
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
            'index' => ListElearnings::route('/'),
            'create' => CreateElearning::route('/create'),
            'edit' => EditElearning::route('/{record}/edit'),
        ];
    }
}
