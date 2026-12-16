<?php

namespace App\Filament\Resources\EmployeeKpiAssignments\Schemas;

use App\Models\KpiAllocation;
use App\Models\Outlet;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmployeeKpiAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('employee_id')
                ->label('Employee')
                ->relationship('employee', 'name')
                ->searchable()
                ->preload()
                ->options(fn (): array => \App\Models\User::query()->orderBy('name')->limit(50)->pluck('name', 'id')->all())
                ->getSearchResultsUsing(fn (string $search): array => \App\Models\User::query()
                    ->where('name', 'like', "%{$search}%")
                    ->orderBy('name')
                    ->limit(50)
                    ->pluck('name', 'id')
                    ->all())
                ->getOptionLabelUsing(fn ($value): ?string => \App\Models\User::query()->find($value)?->name)
                ->required(),
            Select::make('kpi_allocation_id')
                ->label('KPI Allocation')
                ->options(fn () => KpiAllocation::query()->with('kpi')->get()->mapWithKeys(fn ($a) => [$a->id => ($a->kpi?->name ?? 'KPI #'.$a->kpi_id)." | {$a->level} | T:{$a->target_value}"]))
                ->searchable()
                ->preload()
                ->required(),
            Select::make('kpi_id')->relationship('kpi', 'name')->searchable()->preload()->required(),
            Select::make('district_id')->relationship('district', 'name')->searchable()->preload(),
            Select::make('branch_id')->relationship('branch', 'name')->searchable()->preload(),
            Select::make('working_unit_type')
                ->label('Working Unit')
                ->options(['HQ' => 'HQ', 'District' => 'District', 'Branch' => 'Branch', 'Outlet' => 'Outlet (Sub-Branch)'])
                ->default('Branch'),
            Select::make('outlet_id')
                ->label('Outlet / Sub-Branch')
                ->options(fn () => Outlet::query()->with('branch')->get()->mapWithKeys(
                    fn (Outlet $outlet) => [$outlet->id => $outlet->getFilamentName()]
                ))
                ->searchable()
                ->preload(),
            Select::make('period_type')->options(['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'annual' => 'Annual'])->required()->default('monthly'),
            DatePicker::make('period_start')->required(),
            DatePicker::make('period_end')->required(),
            TextInput::make('target_value')->numeric()->required(),
            TextInput::make('weight_percent')->numeric()->default(0)->required(),
            Toggle::make('is_active')->default(true),
        ])->columns(2);
    }
}
