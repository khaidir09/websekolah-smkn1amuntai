<?php

namespace App\Filament\Admin\Resources\Competencies\Pages;

use App\Filament\Admin\Resources\Competencies\CompetencyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCompetency extends CreateRecord
{
    protected static string $resource = CompetencyResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
