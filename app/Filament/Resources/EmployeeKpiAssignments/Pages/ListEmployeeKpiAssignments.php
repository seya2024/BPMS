<?php

namespace App\Filament\Resources\EmployeeKpiAssignments\Pages;

use App\Filament\Resources\EmployeeKpiAssignments\EmployeeKpiAssignmentResource;
use App\Models\KpiAllocation;
use App\Models\User;
use App\Services\KpiAllocationService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Model;

class ListEmployeeKpiAssignments extends ManageRecords
{
    protected static string $resource = EmployeeKpiAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->using(function (array $data): Model {
                $allocation = KpiAllocation::findOrFail($data['kpi_allocation_id']);
                $employee = User::findOrFail($data['employee_id']);
                $data['assigned_by'] = auth()->id();
                return KpiAllocationService::assignToEmployeeFromAllocation($allocation, $employee, $data);
            }),
        ];
    }
}
