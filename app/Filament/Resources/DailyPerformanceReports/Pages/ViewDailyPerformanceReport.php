<?php

namespace App\Filament\Resources\DailyPerformanceReports\Pages;

use App\Filament\Actions\DistrictApproveDailyPerformanceAction;
use App\Filament\Actions\DistrictRejectDailyPerformanceAction;
use App\Filament\Actions\HqApproveDailyPerformanceAction;
use App\Filament\Actions\SupervisorApproveDailyPerformanceAction;
use App\Filament\Actions\SupervisorRejectDailyPerformanceAction;
use App\Filament\Resources\DailyPerformanceReports\DailyPerformanceReportResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDailyPerformanceReport extends ViewRecord
{
    protected static string $resource = DailyPerformanceReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn () => in_array($this->record->status, ['draft', 'rejected_by_supervisor', 'rejected_by_district'], true)),
            SupervisorApproveDailyPerformanceAction::make(),
            SupervisorRejectDailyPerformanceAction::make(),
            DistrictApproveDailyPerformanceAction::make(),
            DistrictRejectDailyPerformanceAction::make(),
            HqApproveDailyPerformanceAction::make(),
        ];
    }
}
