<?php

namespace App\Filament\Resources\EmployeeKpiAssignments\Pages;

use App\Filament\Resources\EmployeeKpiAssignments\EmployeeKpiAssignmentResource;
use App\Models\EmployeeKpiAssignment;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditEmployeeKpiAssignment extends EditRecord
{
    protected static string $resource = EmployeeKpiAssignmentResource::class;
    protected function getHeaderActions(): array { return [DeleteAction::make()]; }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            $allocationId = $data['kpi_allocation_id'] ?? $record->kpi_allocation_id;
            $allocation = \App\Models\KpiAllocation::query()->lockForUpdate()->findOrFail($allocationId);
            $assigned = (float) EmployeeKpiAssignment::query()
                ->where('kpi_allocation_id', $allocationId)
                ->where('id', '!=', $record->id)
                ->sum('target_value');
            $target = (float) ($data['target_value'] ?? 0);
            if (($assigned + $target) > (float) $allocation->target_value) {
                throw ValidationException::withMessages(['target_value' => 'Employee assignment exceeds branch allocation target.']);
            }
            $record->update($data);
            return $record;
        });
    }
}
