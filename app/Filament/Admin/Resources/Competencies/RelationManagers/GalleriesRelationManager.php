<?php

namespace App\Filament\Admin\Resources\Competencies\RelationManagers;

use App\Filament\Forms\Uploads;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

/** Galeri foto. Hapus memakai aksi Filament (POST Livewire), file ikut dihapus oleh CleansUpFiles. */
class GalleriesRelationManager extends RelationManager
{
    protected static string $relationship = 'galleries';

    protected static ?string $title = 'Galeri foto';

    protected static ?string $modelLabel = 'foto';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Uploads::image('photos', 'assets/competency')->label('Foto')->required()->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photos')->label('Foto')->disk('public')->imageHeight(120),
            ])
            ->headerActions([CreateAction::make()->label('Tambah foto')])
            ->recordActions([DeleteAction::make()]);
    }
}
