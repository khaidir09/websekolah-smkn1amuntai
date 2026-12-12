<?php

namespace App\Filament\Admin\Resources\Information\Pages;

use App\Filament\Admin\Resources\Information\InformationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInformation extends CreateRecord
{
    protected static string $resource = InformationResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
