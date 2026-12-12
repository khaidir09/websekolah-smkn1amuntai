<?php

namespace App\Filament\Admin\Resources\ClassRooms\Pages;

use App\Filament\Admin\Resources\ClassRooms\ClassRoomResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageClassRooms extends ManageRecords
{
    protected static string $resource = ClassRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
