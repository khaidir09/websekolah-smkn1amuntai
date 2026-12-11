<?php

namespace App\Filament\Admin\Resources\VideoCategories;

use App\Filament\Admin\Resources\VideoCategories\Pages\ManageVideoCategories;
use App\Models\VideoCategory;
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

class VideoCategoryResource extends Resource
{
    protected static ?string $model = VideoCategory::class;

    protected static ?string $slug = 'kategori-video';

    protected static ?string $modelLabel = 'kategori video';

    protected static ?string $pluralModelLabel = 'kategori video';

    protected static string|UnitEnum|null $navigationGroup = 'Galeri Video';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama kategori')->required()->maxLength(255)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Kategori')->searchable(),
                TextColumn::make('videos_count')->label('Jumlah video')->counts('videos'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageVideoCategories::route('/'),
        ];
    }
}
