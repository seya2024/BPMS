<?php

namespace App\Filament\Resources\Branches\Pages;

use App\Filament\Resources\Branches\BranchResource;
use App\Models\Branch;
use App\Models\DailyPerformanceReport;
use App\Models\EmployeeKpiAssignment;
use App\Models\User;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Hash;

class ViewBranch extends ViewRecord
{
    protected static string $resource = BranchResource::class;

    protected string $view = 'filament.resources.branches.pages.view-branch';

    public string $activeTab = 'employees';

    public function getTitle(): string
    {
        return $this->record->name . ' Profile';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit Branch')
                ->modalWidth('4xl'),
        ];
    }

    public function addEmployeeAction(): Action
    {
        return Action::make('addEmployee')
            ->label('Add Employee')
            ->icon('heroicon-o-user-plus')
            ->color('primary')
            ->modalWidth('2xl')
            ->form([
                Select::make('employee_ids')
                    ->label('Employees')
                    ->multiple()
                    ->options(fn () => User::query()
                        ->whereNull('branch_id')
                        ->orderBy('name')
                        ->limit(500)
                        ->get()
                        ->mapWithKeys(fn (User $u) => [$u->id => $u->name . ' (' . $u->email . ')']))
                    ->searchable()
                    ->required()
                    ->helperText('Only unassigned employees are listed. Use Transfer for employees in another branch.'),
                Select::make('job_position_id')
                    ->label('Job Position')
                    ->options(fn () => \App\Models\JobPosition::query()->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->preload(),
                Select::make('supervisor_id')
                    ->label('Immediate Supervisor')
                    ->options(fn () => User::query()
                        ->where('branch_id', $this->record->id)
                        ->orderBy('name')
                        ->limit(200)
                        ->pluck('name', 'id'))
                    ->searchable(),
            ])
            ->action(function (array $data): void {
                $ids = collect($data['employee_ids'] ?? [])->filter()->unique()->values();
                $count = 0;

                foreach ($ids as $id) {
                    $employee = User::query()->find($id);
                    if (! $employee || (int) $employee->branch_id === (int) $this->record->id) {
                        continue;
                    }

                    $employee->update([
                        'branch_id' => $this->record->id,
                        'district_id' => $this->record->district_id,
                        'working_unit_type' => $this->record->parent_branch_id ? 'Outlet' : 'Branch',
                        'job_position_id' => $data['job_position_id'] ?? $employee->job_position_id,
                        'supervisor_id' => $data['supervisor_id'] ?? $employee->supervisor_id,
                    ]);
                    $count++;
                }

                Notification::make()->title($count . ' employee(s) added to branch')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function transferEmployeeAction(): Action
    {
        return Action::make('transferEmployee')
            ->label('Transfer Employee')
            ->icon('heroicon-o-arrow-right-start-on-rectangle')
            ->color('warning')
            ->modalWidth('2xl')
            ->form([
                Select::make('employee_ids')
                    ->label('Current Branch Employees')
                    ->multiple()
                    ->options(fn () => User::query()
                        ->where('branch_id', $this->record->id)
                        ->orderBy('name')
                        ->get()
                        ->mapWithKeys(fn (User $u) => [$u->id => $u->name . ' (' . $u->email . ')']))
                    ->searchable()
                    ->required()
                    ->helperText('Select one or more employees currently assigned to this branch.'),
                Select::make('to_branch_id')
                    ->label('Transfer To Branch')
                    ->options(fn () => Branch::query()
                        ->where('id', '!=', $this->record->id)
                        ->orderBy('name')
                        ->limit(500)
                        ->get()
                        ->mapWithKeys(fn (Branch $b) => [$b->id => $b->name . ' (' . ($b->code ?? '-') . ')']))
                    ->searchable()
                    ->required(),
            ])
            ->action(function (array $data): void {
                $target = Branch::query()->findOrFail($data['to_branch_id']);
                $ids = collect($data['employee_ids'] ?? [])->filter()->unique();
                $count = 0;

                foreach ($ids as $id) {
                    $employee = User::query()->where('branch_id', $this->record->id)->find($id);
                    if (! $employee) {
                        continue;
                    }
                    $employee->update([
                        'branch_id' => $target->id,
                        'district_id' => $target->district_id,
                        'working_unit_type' => $target->parent_branch_id ? 'Outlet' : 'Branch',
                    ]);
                    $count++;
                }

                Notification::make()->title($count . ' employee(s) transferred')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function removeEmployeeAction(): Action
    {
        return Action::make('removeEmployee')
            ->label('Remove Employee')
            ->icon('heroicon-o-user-minus')
            ->color('danger')
            ->modalWidth('xl')
            ->requiresConfirmation()
            ->modalDescription('This will unassign selected employee(s) from this branch. User accounts will remain in the system.')
            ->form([
                Select::make('employee_ids')
                    ->label('Current Branch Employees')
                    ->multiple()
                    ->options(fn () => User::query()
                        ->where('branch_id', $this->record->id)
                        ->orderBy('name')
                        ->get()
                        ->mapWithKeys(fn (User $u) => [$u->id => $u->name . ' (' . $u->email . ')']))
                    ->searchable()
                    ->required()
                    ->helperText('Select one or more employees currently assigned to this branch.'),
            ])
            ->action(function (array $data): void {
                $ids = collect($data['employee_ids'] ?? [])->filter()->unique();
                $count = 0;

                foreach ($ids as $id) {
                    $employee = User::query()->where('branch_id', $this->record->id)->find($id);
                    if (! $employee) {
                        continue;
                    }
                    $employee->update([
                        'branch_id' => null,
                        'working_unit_type' => 'HQ',
                    ]);
                    $count++;
                }

                Notification::make()->title($count . ' employee(s) removed from branch')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function addSubBranchAction(): Action
    {
        return Action::make('addSubBranch')
            ->label('Add Sub-Branch')
            ->icon('heroicon-o-plus')
            ->color('primary')
            ->modalWidth('2xl')
            ->form([
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('code')->required()->maxLength(50),
                TextInput::make('grade')->maxLength(50),
            ])
            ->action(function (array $data): void {
                Branch::create([
                    'name' => $data['name'],
                    'code' => $data['code'],
                    'grade' => $data['grade'] ?? null,
                    'district_id' => $this->record->district_id,
                    'bankingType_id' => $this->record->bankingType_id,
                    'parent_branch_id' => $this->record->id,
                ]);

                Notification::make()->title('Sub-branch added')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function getEmployees()
    {
        return User::query()
            ->where('branch_id', $this->record->id)
            ->with(['jobPosition','supervisor'])
            ->orderBy('name')
            ->limit(200)
            ->get();
    }

    public function assignKpisAction(): Action
    {
        return Action::make('assignKpis')
            ->label('Assign KPIs')
            ->icon('heroicon-o-flag')
            ->color('primary')
            ->modalWidth('3xl')
            ->form([
                CheckboxList::make('kpi_ids')
                    ->label('KPIs')
                    ->options(fn () => \App\Models\KPI::query()->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->bulkToggleable()
                    ->columns(2)
                    ->required()
                    ->helperText('Select KPIs one by one or use bulk toggle to select all.'),
                TextInput::make('target_value')
                    ->label('Target')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                Select::make('financial_year_id')
                    ->label('Current Financial Year (cFY)')
                    ->options(fn () => \App\Models\FinancialYear::query()->orderByDesc('start_date')->pluck('name', 'id'))
                    ->default(fn () => \App\Models\FinancialYear::where('status', 'OPEN')->value('id'))
                    ->required()
                    ->searchable(),
                Select::make('period_type')
                    ->label('Period Type')
                    ->options([
                        'daily' => 'Daily',
                        'weekly' => 'Weekly',
                        'monthly' => 'Monthly',
                        'quarterly' => 'Quarterly',
                        'yearly' => 'Yearly',
                    ])
                    ->default('yearly')
                    ->required(),
                TextInput::make('weight_percent')
                    ->label('Weight %')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(0),
            ])
            ->action(function (array $data): void {
                $fy = \App\Models\FinancialYear::findOrFail($data['financial_year_id']);
                $ids = collect($data['kpi_ids'] ?? [])->filter()->unique();
                $count = 0;

                foreach ($ids as $kpiId) {
                    $exists = \App\Models\KpiAllocation::query()
                        ->where('branch_id', $this->record->id)
                        ->where('kpi_id', $kpiId)
                        ->whereDate('period_start', $fy->start_date)
                        ->whereDate('period_end', $fy->end_date)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    \App\Models\KpiAllocation::create([
                        'kpi_id' => $kpiId,
                        'district_id' => $this->record->district_id,
                        'branch_id' => $this->record->id,
                        'working_unit_type' => $this->record->parent_branch_id ? 'Outlet' : 'Branch',
                        'allocated_by' => auth()->id(),
                        'level' => 'branch',
                        'period_type' => $data['period_type'] ?? 'yearly',
                        'period_start' => $fy->start_date,
                        'period_end' => $fy->end_date,
                        'target_value' => $data['target_value'],
                        'weight_percent' => $data['weight_percent'] ?? 0,
                        'status' => 'active',
                    ]);
                    $count++;
                }

                Notification::make()->title($count . ' KPI(s) assigned to branch')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function editKpiAssignmentAction(): Action
    {
        return Action::make('editKpiAssignment')
            ->label('Edit KPI')
            ->icon('heroicon-o-pencil-square')
            ->color('gray')
            ->modalWidth('lg')
            ->fillForm(function (array $arguments): array {
                $allocation = \App\Models\KpiAllocation::query()
                    ->where('branch_id', $this->record->id)
                    ->find($arguments['id'] ?? null);

                return [
                    'target_value' => $allocation?->target_value,
                    'weight_percent' => $allocation?->weight_percent ?? 0,
                    'status' => $allocation?->status ?? 'active',
                    'period_type' => $allocation?->period_type ?? 'yearly',
                ];
            })
            ->form([
                TextInput::make('target_value')->label('Target')->numeric()->minValue(0)->required(),
                TextInput::make('weight_percent')->label('Weight %')->numeric()->minValue(0)->maxValue(100)->default(0),
                Select::make('period_type')->label('Period Type')->options([
                    'daily' => 'Daily','weekly' => 'Weekly','monthly' => 'Monthly','quarterly' => 'Quarterly','yearly' => 'Yearly',
                ])->required(),
                Select::make('status')->label('Status')->options([
                    'active' => 'Active','inactive' => 'Inactive','draft' => 'Draft',
                ])->required(),
            ])
            ->action(function (array $data, array $arguments): void {
                $allocation = \App\Models\KpiAllocation::query()
                    ->where('branch_id', $this->record->id)
                    ->findOrFail($arguments['id'] ?? null);

                $allocation->update([
                    'target_value' => $data['target_value'],
                    'weight_percent' => $data['weight_percent'] ?? 0,
                    'period_type' => $data['period_type'] ?? $allocation->period_type,
                    'status' => $data['status'] ?? $allocation->status,
                ]);

                Notification::make()->title('KPI assignment updated')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function removeKpiAssignmentAction(): Action
    {
        return Action::make('removeKpiAssignment')
            ->label('Remove KPI')
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->requiresConfirmation()
            ->modalDescription('Remove this KPI assignment from the branch? This does not delete performance reports.')
            ->action(function (array $arguments): void {
                $allocation = \App\Models\KpiAllocation::query()
                    ->where('branch_id', $this->record->id)
                    ->findOrFail($arguments['id'] ?? null);

                $allocation->delete();

                Notification::make()->title('KPI assignment removed')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function getKpiTargets()
    {
        $allocations = \App\Models\KpiAllocation::query()
            ->where('branch_id', $this->record->id)
            ->with('kpi')
            ->orderByDesc('period_start')
            ->orderBy('kpi_id')
            ->limit(200)
            ->get();

        if ($allocations->isEmpty()) {
            // Fallback: aggregate employee assignments by KPI/period when no branch allocation exists.
            $rows = EmployeeKpiAssignment::query()
                ->where('branch_id', $this->record->id)
                ->with('kpi')
                ->get();

            return $rows->groupBy(fn ($r) => $r->kpi_id . '|' . $r->period_start . '|' . $r->period_end)
                ->map(function ($group) {
                    $first = $group->first();
                    $actual = \App\Models\DailyPerformanceItem::query()
                        ->where('kpi_id', $first->kpi_id)
                        ->whereHas('report', fn ($q) => $q->where('branch_id', $this->record->id))
                        ->sum('actual_value');
                    $target = (float) $group->sum('target_value');
                    return (object) [
                        'id' => null,
                        'kpi_name' => $first->kpi?->name ?? '-',
                        'target_value' => $target,
                        'actual_value' => (float) $actual,
                        'progress' => $target > 0 ? round(((float) $actual / $target) * 100, 1) : null,
                        'period_start' => $first->period_start,
                        'period_end' => $first->period_end,
                        'status' => $first->is_active ? 'active' : 'inactive',
                    ];
                })->values();
        }

        return $allocations->map(function ($a) {
            $actual = \App\Models\DailyPerformanceItem::query()
                ->where('kpi_id', $a->kpi_id)
                ->whereHas('report', function ($q) use ($a) {
                    $q->where('branch_id', $this->record->id);
                    if ($a->period_start) $q->whereDate('business_date', '>=', $a->period_start);
                    if ($a->period_end) $q->whereDate('business_date', '<=', $a->period_end);
                })
                ->sum('actual_value');

            $target = (float) $a->target_value;
            return (object) [
                'id' => $a->id,
                'kpi_id' => $a->kpi_id,
                'kpi_name' => $a->kpi?->name ?? '-',
                'target_value' => $target,
                'actual_value' => (float) $actual,
                'progress' => $target > 0 ? round(((float) $actual / $target) * 100, 1) : null,
                'period_start' => $a->period_start,
                'period_end' => $a->period_end,
                'status' => $a->status ?? '-',
            ];
        });
    }

    public function getAchievements()
    {
        return DailyPerformanceReport::query()
            ->where('branch_id', $this->record->id)
            ->with('employee')
            ->latest('business_date')
            ->limit(100)
            ->get();
    }
}
