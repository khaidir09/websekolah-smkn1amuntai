<?php

namespace App\Filament\Admin\Resources\Users;

use App\Enums\Role;
use App\Filament\Admin\Resources\Users\Pages\CreateUser;
use App\Filament\Admin\Resources\Users\Pages\EditUser;
use App\Filament\Admin\Resources\Users\Pages\ListUsers;
use App\Models\ClassRoom;
use App\Models\User;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Password;
use UnitEnum;

/**
 * Akun pengguna. Data pribadi siswa/pegawai akan disinkron dari sistem lain, jadi di sini hanya
 * identitas akun, peran, dan kelas. `class_rooms_id` disimpan lewat forceFill di halaman Create/Edit.
 */
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'pengguna';

    protected static ?string $modelLabel = 'pengguna';

    protected static ?string $pluralModelLabel = 'pengguna';

    protected static string|UnitEnum|null $navigationGroup = 'Pengguna';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'name';

    public const ROLE_LABELS = [
        'admin' => 'Admin',
        'osis' => 'OSIS',
        'guru' => 'Guru',
        'wali_kelas' => 'Wali kelas',
        'tas' => 'Tenaga administrasi (TAS)',
        'siswa' => 'Siswa',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Akun')->columns(2)->schema([
                TextInput::make('name')->label('Nama')->required()->maxLength(255),
                TextInput::make('email')->label('Email')->email()->required()->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('nip')->label('NIP')->maxLength(255),
                TextInput::make('nisn')->label('NISN')->maxLength(255),
            ]),
            Section::make('Peran & kelas')->columns(2)->schema([
                CheckboxList::make('roles')->label('Peran')
                    ->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => self::ROLE_LABELS[$record->name] ?? $record->name)
                    ->live()
                    ->disabled(fn (?User $record) => ! auth()->user()->can('manageRoles', $record ?? new User))
                    ->rule(fn (?User $record) => function (string $attribute, mixed $value, Closure $fail) use ($record) {
                        // Admin tidak boleh mencabut peran admin dari dirinya sendiri (mencegah terkunci).
                        if ($record?->is(auth()->user()) && ! in_array(self::roleId(Role::Admin), array_map('intval', (array) $value), true)) {
                            $fail('Anda tidak bisa mencabut peran admin dari akun sendiri.');
                        }
                    }),
                Select::make('class_rooms_id')->label('Kelas')
                    ->helperText('Untuk siswa: kelasnya. Untuk wali kelas: kelas yang dibina.')
                    ->options(fn () => ClassRoom::query()->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->required(fn (Get $get) => in_array(self::roleId(Role::WaliKelas), array_map('intval', (array) $get('roles')), true)),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['roles', 'classroom']))
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('roles.name')->label('Peran')->badge()
                    ->formatStateUsing(fn (string $state) => self::ROLE_LABELS[$state] ?? $state),
                TextColumn::make('classroom.name')->label('Kelas'),
                TextColumn::make('nip')->label('NIP')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('nisn')->label('NISN')->searchable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('roles')->label('Peran')->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => self::ROLE_LABELS[$record->name] ?? $record->name),
            ])
            ->recordActions([self::sendActivationLinkAction(), EditAction::make(), DeleteAction::make()]);
    }

    /** Mengirim email reset password; dipakai juga sebagai aktivasi akun baru (keputusan Fase 2). */
    public static function sendActivationLinkAction(): Action
    {
        return Action::make('sendActivationLink')
            ->label('Kirim tautan aktivasi')
            ->icon(Heroicon::OutlinedEnvelope)
            ->requiresConfirmation()
            ->modalDescription(fn (User $record) => "Tautan untuk mengatur password akan dikirim ke {$record->email}.")
            ->authorize(fn (User $record) => auth()->user()->can('update', $record))
            ->action(function (User $record) {
                $status = Password::broker()->sendResetLink(['email' => $record->email]);

                $status === Password::RESET_LINK_SENT
                    ? Notification::make()->success()->title('Tautan aktivasi terkirim')->send()
                    : Notification::make()->danger()->title(__($status))->send();
            });
    }

    public static function roleId(Role $role): int
    {
        return (int) \Spatie\Permission\Models\Role::findByName($role->value, 'web')->getKey();
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
