<?php

namespace App\Filament\Resources\EmployeeKpiAssignments\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmployeeKpiAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('employee.name')->label('Employee')->searchable()->sortable(),
            TextColumn::make('kpi.name')->label('KPI')->searchable()->sortable(),
            TextColumn::make('working_unit_type')->label('Working Unit')->sortable(),
            TextColumn::make('branch.name')->label('Main Branch')->sortable(),
            TextColumn::make('outlet.name')->label('Outlet / Sub-Branch')->sortable(),
            TextColumn::make('period_type')->sortable(),
            TextColumn::make('target_value')->numeric()->sortable(),
            TextColumn::make('weight_percent')->label('Weight %')->numeric(),
            IconColumn::make('is_active')->boolean(),
        ])->recordActions([
            EditAction::make()->using(function (Model $record, array $data): Model {
                return DB::transaction(function () use ($record, $data) {
                    $allocationId = $data['kpi_allocation_id'] ?? $record->kpi_allocation_id;
                    $allocation = \App\Models\KpiAllocation::query()->lockForUpdate()->findOrFail($allocationId);
                    $assigned = (float) \App\Models\EmployeeKpiAssignment::query()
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
            }),
            DeleteAction::make(),
        ])->defaultSort('name', 'asc');
    }
}
