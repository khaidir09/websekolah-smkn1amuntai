<?php

namespace App\Filament\Admin\Resources\Agendas\Pages;

use App\Filament\Admin\Resources\Agendas\AgendaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAgendas extends ManageRecords
{
    protected static string $resource = AgendaResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
