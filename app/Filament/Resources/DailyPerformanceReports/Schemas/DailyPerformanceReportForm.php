<?php

namespace App\Filament\Resources\DailyPerformanceReports\Schemas;

use App\Models\EmployeeKpiAssignment;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DailyPerformanceReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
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
                    ->default(fn () => auth()->id())
                    ->required(),
                Select::make('outlet_id')
                    ->label('Outlet / Sub-Branch')
                    ->relationship('outlet', 'name')
                    ->searchable()
                    ->preload()
                    ->disabled()
                    ->dehydrated(false),
                DatePicker::make('business_date')
                    ->required()
                    ->default(now()),
                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'pending_supervisor' => 'Pending Supervisor',
                        'pending_district' => 'Pending District',
                        'pending_hq' => 'Pending HQ',
                        'rejected_by_supervisor' => 'Rejected by Supervisor',
                        'rejected_by_district' => 'Rejected by District',
                        'final_approved' => 'Final Approved',
                    ])
                    ->default('draft')
                    ->disabled()
                    ->dehydrated(),
                TextInput::make('overall_score')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                Textarea::make('employee_remarks')
                    ->columnSpanFull(),
                Repeater::make('items_data')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('employee_kpi_assignment_id')
                            ->label('Assigned KPI')
                            ->options(function (callable $get) {
                                $employeeId = $get('../../employee_id') ?? auth()->id();
                                return EmployeeKpiAssignment::query()
                                    ->where('employee_id', $employeeId)
                                    ->where('is_active', true)
                                    ->with('kpi')
                                    ->get()
                                    ->mapWithKeys(fn ($a) => [$a->id => ($a->kpi?->name ?? 'KPI #'.$a->kpi_id) . ' (T: ' . $a->target_value . ', W: ' . $a->weight_percent . '%)']);
                            })
                            ->searchable()
                            ->required(),
                        TextInput::make('target_value')->numeric()->required(),
                        TextInput::make('actual_value')->numeric()->required(),
                        TextInput::make('transaction_reference')->maxLength(255),
                        Textarea::make('remarks')->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->defaultItems(1),
            ])->columns(2);
    }
}
