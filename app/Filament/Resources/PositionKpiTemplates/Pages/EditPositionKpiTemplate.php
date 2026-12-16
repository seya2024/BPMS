<?php

namespace App\Filament\Resources\PositionKpiTemplates\Pages;

use App\Filament\Resources\PositionKpiTemplates\PositionKpiTemplateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPositionKpiTemplate extends EditRecord
{
    protected static string $resource = PositionKpiTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
