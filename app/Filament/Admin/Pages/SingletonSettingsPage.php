<?php

namespace App\Filament\Admin\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use UnitEnum;

/**
 * Halaman edit untuk tabel konten tunggal (sambutan, visi misi, statistik siswa, tata tertib).
 * Yang diedit adalah baris dengan id terkecil; kalau tabel kosong, baris baru dibuat saat disimpan.
 *
 * @property-read Schema $form
 */
abstract class SingletonSettingsPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    /** @var class-string<Model> */
    protected static string $modelClass;

    public ?array $data = [];

    public Model $record;

    /** @return array<Component|Field> */
    abstract protected function fields(): array;

    public static function canAccess(): bool
    {
        return Gate::allows('update', new static::$modelClass);
    }

    public function mount(): void
    {
        $this->record = static::$modelClass::query()->orderBy('id')->first() ?? new static::$modelClass;
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components($this->fields())->statePath('data')->model($this->record);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Simpan')->submit('save')->keyBindings(['mod+s'])])]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->record->fill($this->form->getState())->save();
        $this->form->model($this->record)->saveRelationships();

        Notification::make()->success()->title('Tersimpan')->send();
    }
}
