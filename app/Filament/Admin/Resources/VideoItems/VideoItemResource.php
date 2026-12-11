<?php

namespace App\Filament\Admin\Resources\VideoItems;

use App\Filament\Admin\Resources\VideoItems\Pages\ManageVideoItems;
use App\Models\VideoItem;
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
use UnitEnum;

/** `videos` dipakai sebagai src iframe di halaman publik, jadi hanya URL embed YouTube yang diterima. */
class VideoItemResource extends Resource
{
    protected static ?string $model = VideoItem::class;

    protected static ?string $slug = 'video';

    protected static ?string $modelLabel = 'video';

    protected static ?string $pluralModelLabel = 'video';

    protected static string|UnitEnum|null $navigationGroup = 'Galeri Video';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedVideoCamera;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Judul')->required()->maxLength(255)->columnSpanFull(),
            Select::make('video_categories_id')->label('Kategori')->relationship('videoCategory', 'name')->required()->preload()->searchable(),
            TextInput::make('videos')->label('URL embed YouTube')->required()->maxLength(255)
                ->placeholder('https://www.youtube.com/embed/xxxxxxxxxxx')
                ->regex('~^https://(www\.)?youtube(-nocookie)?\.com/embed/[A-Za-z0-9_-]{6,}([?][A-Za-z0-9_=&-]*)?$~')
                ->validationMessages(['regex' => 'Gunakan URL embed YouTube, misalnya https://www.youtube.com/embed/xxxxxxxxxxx.']),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Judul')->searchable()->limit(50),
                TextColumn::make('videoCategory.name')->label('Kategori'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageVideoItems::route('/'),
        ];
    }
}
