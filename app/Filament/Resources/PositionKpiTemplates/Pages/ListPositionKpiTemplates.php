<?php

namespace App\Filament\Resources\PositionKpiTemplates\Pages;

use App\Filament\Resources\PositionKpiTemplates\PositionKpiTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ListPositionKpiTemplates extends ManageRecords
{
    protected static string $resource = PositionKpiTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
