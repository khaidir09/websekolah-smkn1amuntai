<?php

namespace App\Filament\Admin\Resources\Elearnings\Pages;

use App\Filament\Admin\Resources\Elearnings\ElearningResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditElearning extends EditRecord
{
    protected static string $resource = ElearningResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
