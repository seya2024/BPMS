<?php

namespace App\Filament\Resources\PerformanceRatingScales\Pages;

use App\Filament\Resources\PerformanceRatingScales\PerformanceRatingScaleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePerformanceRatingScales extends ManageRecords
{
    protected static string $resource = PerformanceRatingScaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modalWidth('2xl'),
        ];
    }
}
