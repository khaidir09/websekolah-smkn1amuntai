<?php

namespace App\Filament\Admin\Resources\Elearnings\Pages;

use App\Filament\Admin\Resources\Elearnings\ElearningResource;
use Filament\Resources\Pages\CreateRecord;

class CreateElearning extends CreateRecord
{
    protected static string $resource = ElearningResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
