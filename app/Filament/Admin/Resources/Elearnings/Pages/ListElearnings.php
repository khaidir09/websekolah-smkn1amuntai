<?php

namespace App\Filament\Admin\Resources\Elearnings\Pages;

use App\Filament\Admin\Resources\Elearnings\ElearningResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListElearnings extends ListRecords
{
    protected static string $resource = ElearningResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
