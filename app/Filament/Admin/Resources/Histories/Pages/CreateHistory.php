<?php

namespace App\Filament\Admin\Resources\Histories\Pages;

use App\Filament\Admin\Resources\Histories\HistoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHistory extends CreateRecord
{
    protected static string $resource = HistoryResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
