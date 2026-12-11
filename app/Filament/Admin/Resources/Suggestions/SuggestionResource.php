<?php

namespace App\Filament\Admin\Resources\Suggestions;

use App\Filament\Admin\Resources\Suggestions\Pages\ManageSuggestions;
use App\Models\Suggestion;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SuggestionResource extends Resource
{
    protected static ?string $model = Suggestion::class;

    protected static ?string $slug = 'saran';

    protected static ?string $modelLabel = 'saran';

    protected static ?string $pluralModelLabel = 'saran';

    protected static string|UnitEnum|null $navigationGroup = 'Lainnya';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama'),
            TextInput::make('phone_number')->label('Telepon'),
            Textarea::make('saran')->label('Saran')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('phone_number')->label('Telepon'),
                TextColumn::make('saran')->label('Saran')->limit(60)->wrap(),
                TextColumn::make('created_at')->label('Dibuat')->dateTime('d M Y')->sortable(),
            ])
            ->recordActions([DeleteAction::make(), ViewAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSuggestions::route('/'),
        ];
    }
}
