<?php

namespace App\Filament\Admin\Resources\Information\Pages;

use App\Filament\Admin\Resources\Information\InformationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInformation extends ListRecords
{
    protected static string $resource = InformationResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
