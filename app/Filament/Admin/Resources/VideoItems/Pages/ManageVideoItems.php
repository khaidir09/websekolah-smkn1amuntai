<?php

namespace App\Filament\Admin\Resources\VideoItems\Pages;

use App\Filament\Admin\Resources\VideoItems\VideoItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageVideoItems extends ManageRecords
{
    protected static string $resource = VideoItemResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
