<?php

namespace App\Filament\Resources\KpiAllocations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KpiAllocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('kpi_id')->relationship('kpi', 'name')->searchable()->preload()->required(),
            Select::make('parent_allocation_id')->relationship('parent', 'id')->label('Parent Allocation')->searchable()->preload(),
            Select::make('level')->options(['hq' => 'HQ', 'district' => 'District', 'branch' => 'Branch', 'outlet' => 'Outlet'])->required()->default('branch'),
            Select::make('district_id')->relationship('district', 'name')->searchable()->preload(),
            Select::make('branch_id')->relationship('branch', 'name')->searchable()->preload(),
            Select::make('working_unit_type')
                ->label('Working Unit')
                ->options(['HQ' => 'HQ', 'District' => 'District', 'Branch' => 'Branch', 'Outlet' => 'Outlet (Sub-Branch)'])
                ->default('Branch'),
            Select::make('outlet_id')
                ->label('Outlet / Sub-Branch')
                ->options(fn () => \App\Models\Outlet::query()->with('branch')->get()->mapWithKeys(
                    fn (\App\Models\Outlet $outlet) => [$outlet->id => $outlet->getFilamentName()]
                ))
                ->searchable()
                ->preload(),
            Select::make('period_type')->options(['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'annual' => 'Annual'])->required()->default('monthly'),
            DatePicker::make('period_start')->required(),
            DatePicker::make('period_end')->required(),
            TextInput::make('target_value')->numeric()->required(),
            TextInput::make('weight_percent')->numeric()->default(0)->required(),
            Select::make('status')->options(['active' => 'Active', 'inactive' => 'Inactive'])->default('active')->required(),
            Textarea::make('notes')->columnSpanFull(),
        ])->columns(2);
    }
}
