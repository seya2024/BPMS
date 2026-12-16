<?php

namespace App\Filament\Resources\DailyPerformanceReports\Pages;

use App\Filament\Resources\DailyPerformanceReports\DailyPerformanceReportResource;
use App\Services\DailyPerformanceSubmissionService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Model;

class ListDailyPerformanceReports extends ListRecords
{
    protected static string $resource = DailyPerformanceReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->using(function (array $data): Model {
                    $employee = \App\Models\User::findOrFail($data['employee_id']);
                    $items = $data['items_data'] ?? $data['items'] ?? [];
                    return DailyPerformanceSubmissionService::submit(
                        $employee,
                        $data['business_date'],
                        $items,
                        $data['employee_remarks'] ?? null
                    );
                }),
        ];
    }
}
