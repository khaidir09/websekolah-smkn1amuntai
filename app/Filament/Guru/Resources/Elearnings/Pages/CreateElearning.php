<?php

namespace App\Filament\Guru\Resources\Elearnings\Pages;

use App\Filament\Guru\Resources\Elearnings\ElearningResource;
use Filament\Resources\Pages\CreateRecord;

class CreateElearning extends CreateRecord
{
    protected static string $resource = ElearningResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ['users_id' => auth()->id()] + $data;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
