<?php

namespace App\Filament\Resources\DailyPerformanceReports\Pages;

use App\Filament\Resources\DailyPerformanceReports\DailyPerformanceReportResource;
use App\Services\DailyPerformanceSubmissionService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditDailyPerformanceReport extends EditRecord
{
    protected static string $resource = DailyPerformanceReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->visible(fn () => in_array($this->record->status, ['draft', 'rejected_by_supervisor', 'rejected_by_district'], true)),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ensure items are loaded; Filament repeater relationship handles this.
        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $employee = \App\Models\User::findOrFail($data['employee_id'] ?? $record->employee_id);
        $items = $data['items'] ?? [];
        return DailyPerformanceSubmissionService::submit(
            $employee,
            $data['business_date'] ?? $record->business_date,
            $items,
            $data['employee_remarks'] ?? null
        );
    }
}
