<?php

namespace App\Filament\Guru\Resources\SiswaKelas;

use App\Enums\Role;
use App\Filament\Guru\Resources\SiswaKelas\Pages\ListSiswaKelas;
use App\Filament\Guru\Resources\SiswaKelas\Pages\ViewSiswaKelas;
use App\Models\User;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Siswa di kelas binaan wali kelas (read-only). Data pribadi berasal dari sinkronisasi sistem lain.
 * Query di-scope ke kelas wali kelas yang login, jadi siswa kelas lain menghasilkan 404.
 */
class SiswaKelasResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'siswa-kelas';

    protected static ?string $modelLabel = 'siswa';

    protected static ?string $pluralModelLabel = 'siswa kelas saya';

    protected static ?string $navigationLabel = 'Siswa Kelas';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->hasRole(Role::WaliKelas) && $user->class_rooms_id !== null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $classRoomId = auth()->user()?->class_rooms_id;

        return parent::getEloquentQuery()
            ->scopes(['role' => [Role::Siswa->value]])
            ->when($classRoomId === null, fn (Builder $q) => $q->whereRaw('1 = 0'))
            ->where('class_rooms_id', $classRoomId);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('nisn')->label('NISN')->searchable(),
                TextColumn::make('genders')->label('Jenis kelamin'),
                TextColumn::make('phone_number')->label('Telepon'),
            ])
            ->recordActions([ViewAction::make()]);
    }

    public static function infolist(Schema $schema): Schema
    {
        $entries = fn (array $fields) => collect($fields)
            ->map(fn (string $label, string $field) => TextEntry::make($field)->label($label)->placeholder('-'))
            ->values()->all();

        return $schema->components([
            Section::make('Data siswa')->columns(2)->schema($entries([
                'name' => 'Nama', 'email' => 'Email', 'nisn' => 'NISN', 'nik' => 'NIK', 'genders' => 'Jenis kelamin',
                'religion' => 'Agama', 'birth_place' => 'Tempat lahir', 'birth_date' => 'Tanggal lahir',
                'phone_number' => 'Telepon', 'address' => 'Alamat', 'kip_owner' => 'Pemilik KIP',
            ])),
            Section::make('Ayah')->columns(2)->collapsed()->schema($entries([
                'father_name' => 'Nama', 'father_job' => 'Pekerjaan', 'father_phone_number' => 'Telepon',
            ])),
            Section::make('Ibu')->columns(2)->collapsed()->schema($entries([
                'mother_name' => 'Nama', 'mother_job' => 'Pekerjaan', 'mother_phone_number' => 'Telepon',
            ])),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSiswaKelas::route('/'),
            'view' => ViewSiswaKelas::route('/{record}'),
        ];
    }
}
