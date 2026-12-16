<?php

namespace App\Filament\Resources\DailyPerformanceReports\Pages;

use App\Filament\Resources\DailyPerformanceReports\DailyPerformanceReportResource;
use App\Services\DailyPerformanceSubmissionService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateDailyPerformanceReport extends CreateRecord
{
    protected static string $resource = DailyPerformanceReportResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $employee = \App\Models\User::findOrFail($data['employee_id']);
        $items = $data['items_data'] ?? [];
        return DailyPerformanceSubmissionService::submit(
            $employee,
            $data['business_date'],
            $items,
            $data['employee_remarks'] ?? null
        );
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }
}
