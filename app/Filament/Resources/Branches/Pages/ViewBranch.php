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
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Hash;

class ViewBranch extends ViewRecord
{
    protected static string $resource = BranchResource::class;

    protected string $view = 'filament.resources.branches.pages.view-branch';

    public string $activeTab = 'employees';

    public ?string $businessDate = null;

    public array $dailyActualInputs = [];

    public array $dailyRemarks = [];

    public function mount($record): void
    {
        parent::mount($record);
        $this->businessDate = now()->toDateString();
        $this->loadDailyActualInputs();
    }

    public function updatedBusinessDate(): void
    {
        $this->loadDailyActualInputs();
    }

    public function loadDailyActualInputs(): void
    {
        $this->dailyActualInputs = [];
        $this->dailyRemarks = [];
        $date = $this->businessDate ?: now()->toDateString();
        $employees = User::query()->where('branch_id', $this->record->id)->orderBy('name')->get();
        $svc = app(\App\Services\KpiTargetDistributionService::class);
        $fy = \App\Models\FinancialYear::where('status','OPEN')->first();
        $wd = ($fy) ? max($svc->countWorkingDays(\Carbon\Carbon::parse($fy->start_date), \Carbon\Carbon::parse($fy->end_date), $this->record->id),1) : 1;

        foreach ($employees as $emp) {
            $assignments = \App\Models\EmployeeKpiAssignment::query()
                ->where('employee_id', $emp->id)
                ->where('branch_id', $this->record->id)
                ->with('kpi')
                ->get();

            $report = \App\Models\DailyPerformanceReport::query()
                ->where('employee_id', $emp->id)
                ->whereDate('business_date', $date)
                ->first();
            $this->dailyRemarks[$emp->id] = $report?->employee_remarks;

            foreach ($assignments as $a) {
                $existingItem = \App\Models\DailyPerformanceItem::query()
                    ->where('kpi_id', $a->kpi_id)
                    ->whereHas('report', fn($q) => $q->where('employee_id', $emp->id)->whereDate('business_date', $date))
                    ->first();

                $key = $emp->id . '_' . $a->kpi_id;
                $this->dailyActualInputs[$key] = $existingItem?->actual_value !== null ? (float)$existingItem->actual_value : null;
            }
        }
    }

    public function getCurrentDailyReportStatus(): ?string
    {
        $date = $this->businessDate ?: now()->toDateString();
        return \App\Models\DailyPerformanceReport::query()
            ->where('employee_id', auth()->id())
            ->whereDate('business_date', $date)
            ->value('status');
    }

    public function getDailyActualFormRows(): array
    {
        $date = $this->businessDate ?: now()->toDateString();
        $svc = app(\App\Services\KpiTargetDistributionService::class);
        $fy = \App\Models\FinancialYear::where('status','OPEN')->first();
        $wd = ($fy) ? max($svc->countWorkingDays(\Carbon\Carbon::parse($fy->start_date), \Carbon\Carbon::parse($fy->end_date), $this->record->id),1) : 1;
        $employees = User::query()
            ->where('branch_id', $this->record->id)
            ->orderBy('name')
            ->get();
        $groups = [];

        foreach ($employees as $emp) {
            $assignments = \App\Models\EmployeeKpiAssignment::query()
                ->where('employee_id', $emp->id)
                ->where('branch_id', $this->record->id)
                ->with('kpi')
                ->get();
            if ($assignments->isEmpty()) continue;

            $onLeave = ($emp->leave_status ?? 'active') === 'on_leave';
            $rows = [];
            foreach ($assignments as $a) {
                $existingItem = \App\Models\DailyPerformanceItem::query()
                    ->where('kpi_id', $a->kpi_id)
                    ->whereHas('report', fn($q) => $q->where('employee_id', $emp->id)->whereDate('business_date', $date))
                    ->first();

                $key = $emp->id . '_' . $a->kpi_id;
                $actual = $existingItem?->actual_value !== null ? (float) $existingItem->actual_value : null;
                $this->dailyActualInputs[$key] = $actual;
                $target = $onLeave ? 0.0 : round(((float) $a->target_value) / $wd, 4);
                $percent = ($actual !== null && $target > 0) ? round(($actual / $target) * 100, 1) : null;
                $itemStatus = $existingItem?->status ?? null;
                $statusLabel = 'Not Submitted';
                if ($itemStatus === 'approved') { $statusLabel = 'Approved'; }
                elseif ($itemStatus === 'rejected') { $statusLabel = 'Rejected'; }
                elseif ($existingItem !== null) { $statusLabel = 'Pending'; }

                $rows[] = [
                    'key' => $key,
                    'employee_id' => $emp->id,
                    'kpi_id' => $a->kpi_id,
                    'kpi_name' => $a->kpi?->name ?? '-',
                    'daily_target' => $target,
                    'assignment_id' => $a->id,
                    'on_leave' => $onLeave,
                    'actual' => $actual,
                    'percent' => $percent,
                    'status' => $statusLabel,
                ];
            }
            $groups[] = [
                'employee_id' => $emp->id,
                'employee_name' => $emp->name . ($onLeave ? ' (On Leave)' : ''),
                'supervisor_id' => $emp->supervisor_id,
                'rows' => $rows,
            ];
        }

        return $groups;
    }
    public function saveDailyActuals(): void
    {
        $date = $this->businessDate ?: null;
        if (!$date || !strtotime($date)) {
            Notification::make()->title('Business day is required')->danger()->send();
            return;
        }

        $bd = \Carbon\Carbon::parse($date)->startOfDay();
        $today = now()->startOfDay();
        if (! $bd->equalTo($today)) {
            Notification::make()->title('Business day not allowed')->body('Only today\'s business day is allowed.')->danger()->send();
            return;
        }

        // basic validation: numeric and non-negative
        foreach ($this->dailyActualInputs as $key => $val) {
            if ($val === null || $val === '') continue;
            if (!is_numeric($val) || (float)$val < 0) {
                Notification::make()->title('Invalid actual value')->body('Actual values must be numeric and not negative.')->danger()->send();
                return;
            }
        }

        $groups = $this->getDailyActualFormRows();
        $saved = 0;

        foreach ($groups as $group) {
            $employee = User::query()->where('branch_id', $this->record->id)->find($group['employee_id']);
            if (!$employee) continue;
            // Employee can submit own; immediate supervisor can submit for employees under them.
            $canFill = ((int) $employee->id === (int) auth()->id()) || ((int) $employee->supervisor_id === (int) auth()->id());
            if (! $canFill) {
                continue;
            }
            if (($employee->leave_status ?? 'active') === 'on_leave') {
                continue; // On leave: target considered 0, no daily actual submission.
            }

            $items = [];
            foreach ($group['rows'] as $row) {
                $key = $row['key'];
                $val = $this->dailyActualInputs[$key] ?? null;
                if ($val === null || $val === '') continue;
                $items[] = [
                    'employee_kpi_assignment_id' => $row['assignment_id'],
                    'target_value' => (float) $row['daily_target'],
                    'actual_value' => (float) $val,
                ];
                $saved++;
            }

            if (empty($items)) continue;

            try {
                \App\Services\DailyPerformanceSubmissionService::submit($employee, $date, $items, $this->dailyRemarks[$employee->id] ?? null);
            } catch (\Illuminate\Validation\ValidationException $e) {
                Notification::make()
                    ->title('Could not submit for ' . ($employee->name ?? 'employee'))
                    ->body(collect($e->errors())->flatten()->first())
                    ->danger()
                    ->send();
                return;
            }
        }

        if ($saved === 0) {
            Notification::make()->title('No daily actual entry to submit')->body('Enter your own daily actual values first.')->warning()->send();
            return;
        }

        Notification::make()->title('Daily actuals submitted for approval (' . $saved . ' entries)')->success()->send();
        $this->loadDailyActualInputs();
    }

    public function getTitle(): string
    {
        return $this->record->name . ' Profile';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Back')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->outlined()
                ->url(BranchResource::getUrl('index')),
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
                TextInput::make('grade')->maxLength(50),
            ])
            ->action(function (array $data): void {
                Branch::create([
                    'name' => $data['name'],
                    'code' => $this->record->code, // same code as main branch
                    'grade' => $data['grade'] ?? null,
                    'district_id' => $this->record->district_id,
                    'bankingType_id' => $this->record->bankingType_id,
                    'parent_branch_id' => $this->record->id,
                ]);

                Notification::make()->title('Sub-branch added')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function updateLeaveStatusAction(): Action
    {
        return Action::make('updateLeaveStatus')
            ->label('Update Leave Status')
            ->icon('heroicon-o-clock')
            ->color('gray')
            ->modalWidth('md')
            ->form([
                Select::make('employee_id')
                    ->label('Employee')
                    ->options(fn () => User::query()->where('branch_id', $this->record->id)->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('leave_status')
                    ->label('Leave Status')
                    ->options(['active' => 'On Duty', 'on_leave' => 'On Leave'])
                    ->required()
                    ->default('active'),
            ])
            ->action(function (array $data): void {
                $employee = User::query()->where('branch_id', $this->record->id)->findOrFail($data['employee_id']);
                $employee->update(['leave_status' => $data['leave_status']]);
                Notification::make()->title('Leave status updated')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function assignEmployeeKpisAction(): Action
    {
        return Action::make('assignEmployeeKpis')
            ->label('Assign Employee KPIs')
            ->icon('heroicon-o-flag')
            ->color('gray')
            ->modalWidth('4xl')
            ->form([
                Select::make('employee_id')
                    ->label('Employee')
                    ->options(fn () => User::query()
                        ->where('branch_id', $this->record->id)
                        ->orderBy('name')
                        ->get()
                        ->mapWithKeys(fn (User $u) => [$u->id => $u->name . ' (' . $u->email . ')']))
                    ->searchable()
                    ->required(),
                Select::make('financial_year_id')
                    ->label('Current Financial Year (cFY)')
                    ->options(fn () => \App\Models\FinancialYear::query()->orderByDesc('start_date')->pluck('name', 'id'))
                    ->default(fn () => \App\Models\FinancialYear::where('status', 'OPEN')->value('id'))
                    ->required()
                    ->searchable(),
                Select::make('period_type')
                    ->label('Period Type')
                    ->options(['yearly' => 'Yearly', 'quarterly' => 'Quarterly', 'monthly' => 'Monthly', 'weekly' => 'Weekly', 'daily' => 'Daily'])
                    ->default('yearly')
                    ->required(),
                Repeater::make('kpi_rows')
                    ->label('KPI Targets (per employee can be different)')
                    ->schema([
                        Select::make('kpi_id')
                            ->label('KPI')
                            ->options(fn () => \App\Models\KPI::query()->orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        TextInput::make('target_value')->label('Target')->numeric()->minValue(0)->required(),
                        TextInput::make('weight_percent')->label('Weight %')->numeric()->minValue(0)->maxValue(100)->default(0),
                    ])
                    ->columns(3)
                    ->defaultItems(1)
                    ->addActionLabel('Add KPI')
                    ->required(),
            ])
            ->action(function (array $data): void {
                $fy = \App\Models\FinancialYear::findOrFail($data['financial_year_id']);
                $employee = User::query()->where('branch_id', $this->record->id)->findOrFail($data['employee_id']);
                $rows = collect($data['kpi_rows'] ?? []);
                $count = 0;

                foreach ($rows as $row) {
                    $kpiId = $row['kpi_id'] ?? null;
                    if (!$kpiId) continue;

                    $exists = \App\Models\EmployeeKpiAssignment::query()
                        ->where('employee_id', $employee->id)
                        ->where('kpi_id', $kpiId)
                        ->whereDate('period_start', $fy->start_date)
                        ->whereDate('period_end', $fy->end_date)
                        ->exists();
                    if ($exists) continue;

                    $newTarget = (float) ($row['target_value'] ?? 0);
                    $branchAlloc = \App\Models\KpiAllocation::query()
                        ->where('branch_id', $this->record->id)
                        ->where('kpi_id', $kpiId)
                        ->where('period_type', 'yearly')
                        ->whereDate('period_start', $fy->start_date)
                        ->whereDate('period_end', $fy->end_date)
                        ->first();

                    if ($branchAlloc) {
                        $assignedSum = (float) \App\Models\EmployeeKpiAssignment::query()
                            ->where('branch_id', $this->record->id)
                            ->where('kpi_id', $kpiId)
                            ->whereDate('period_start', $fy->start_date)
                            ->whereDate('period_end', $fy->end_date)
                            ->sum('target_value');
                        $remaining = (float) $branchAlloc->target_value - $assignedSum;
                        if ($newTarget > $remaining + 0.001) {
                            $kpiName = $branchAlloc->kpi?->name ?? 'KPI';
                            Notification::make()
                                ->title('Target exceeds remaining branch allocation')
                                ->body($kpiName . ': Branch target ' . number_format((float)$branchAlloc->target_value,2) . ', assigned ' . number_format($assignedSum,2) . ', remaining ' . number_format(max($remaining,0),2) . '.')
                                ->danger()
                                ->send();
                            return;
                        }
                    }

                    \App\Models\EmployeeKpiAssignment::create([
                        'kpi_id' => $kpiId,
                        'employee_id' => $employee->id,
                        'branch_id' => $this->record->id,
                        'district_id' => $this->record->district_id,
                        'working_unit_type' => $this->record->parent_branch_id ? 'Outlet' : 'Branch',
                        'assigned_by' => auth()->id(),
                        'period_type' => $data['period_type'] ?? 'yearly',
                        'period_start' => $fy->start_date,
                        'period_end' => $fy->end_date,
                        'target_value' => $newTarget,
                        'weight_percent' => $row['weight_percent'] ?? 0,
                        'is_active' => true,
                    ]);
                    $count++;
                }

                Notification::make()->title($count . ' KPI(s) assigned to employee')->success()->send();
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
                        'yearly' => 'Yearly Budget',
                    ])
                    ->default('yearly')
                    ->required()
                    ->helperText('Yearly Budget target is the main target. Quarterly/Monthly/Weekly/Daily are calculated automatically.'),
                TextInput::make('weight_percent')
                    ->label('Weight %')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(0)
                    ->helperText(function () {
                        $fyId = \App\Models\FinancialYear::where('status','OPEN')->value('id');
                        if (!$fyId) return 'Set KPI weight (% of 100).';
                        $fy = \App\Models\FinancialYear::find($fyId);
                        $used = (float) \App\Models\KpiAllocation::query()
                            ->where('branch_id', $this->record->id)
                            ->where('period_type', 'yearly')
                            ->whereDate('period_start', $fy?->start_date)
                            ->whereDate('period_end', $fy?->end_date)
                            ->sum('weight_percent');
                        $remaining = max(100 - $used, 0);
                        return 'Assigned: ' . number_format($used, 2) . '%. Remaining: ' . number_format($remaining, 2) . '%.';
                    }),
            ])
            ->action(function (array $data): void {
                $fy = \App\Models\FinancialYear::findOrFail($data['financial_year_id']);
                $ids = collect($data['kpi_ids'] ?? [])->filter()->unique();
                $count = 0;

                $used = (float) \App\Models\KpiAllocation::query()
                    ->where('branch_id', $this->record->id)
                    ->where('period_type', 'yearly')
                    ->whereDate('period_start', $fy->start_date)
                    ->whereDate('period_end', $fy->end_date)
                    ->sum('weight_percent');
                $newWeight = (float) ($data['weight_percent'] ?? 0);
                $remaining = 100 - $used;
                if (($newWeight * $ids->count()) > $remaining + 0.001) {
                    Notification::make()
                        ->title('Weight exceeds remaining percentage')
                        ->body('Remaining: ' . number_format(max($remaining,0), 2) . '%. Reduce weight or KPI count.')
                        ->danger()
                        ->send();
                    return;
                }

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

    public function cascadeKpiTargetsAction(): Action
    {
        return Action::make('cascadeKpiTargets')
            ->label('Cascade from Yearly')
            ->icon('heroicon-o-adjustments-horizontal')
            ->color('gray')
            ->modalWidth('2xl')
            ->form([
                Select::make('financial_year_id')
                    ->label('Financial Year (cFY)')
                    ->options(fn () => \App\Models\FinancialYear::query()->orderByDesc('start_date')->pluck('name', 'id'))
                    ->default(fn () => \App\Models\FinancialYear::where('status', 'OPEN')->value('id'))
                    ->required()
                    ->searchable(),
                CheckboxList::make('period_types')
                    ->label('Cascade To')
                    ->options([
                        'quarterly' => 'Quarterly',
                        'monthly' => 'Monthly',
                        'weekly' => 'Weekly',
                        'daily' => 'Daily',
                    ])
                    ->default(['quarterly','monthly','weekly','daily'])
                    ->required(),
            ])
            ->action(function (array $data): void {
                $fy = \App\Models\FinancialYear::findOrFail($data['financial_year_id']);
                $types = collect($data['period_types'] ?? [])->filter()->values();
                $yearlies = \App\Models\KpiAllocation::query()
                    ->where('branch_id', $this->record->id)
                    ->where('period_type', 'yearly')
                    ->whereDate('period_start', $fy->start_date)
                    ->whereDate('period_end', $fy->end_date)
                    ->get();

                if ($yearlies->isEmpty()) {
                    Notification::make()->title('No yearly KPI targets found for selected FY')->warning()->send();
                    return;
                }

                $count = 0;
                foreach ($yearlies as $yearly) {
                    $target = (float) $yearly->target_value;
                    $base = [
                        'kpi_id' => $yearly->kpi_id,
                        'parent_allocation_id' => $yearly->id,
                        'district_id' => $yearly->district_id,
                        'branch_id' => $yearly->branch_id,
                        'working_unit_type' => $yearly->working_unit_type,
                        'allocated_by' => auth()->id(),
                        'level' => 'branch',
                        'weight_percent' => $yearly->weight_percent ?? 0,
                        'status' => $yearly->status ?? 'active',
                    ];

                    $start = \Carbon\Carbon::parse($fy->start_date);
                    $end = \Carbon\Carbon::parse($fy->end_date);

                    if ($types->contains('quarterly')) {
                        for ($q = 1; $q <= 4; $q++) {
                            $pStart = $start->copy()->addMonths(($q - 1) * 3);
                            $pEnd = $pStart->copy()->addMonths(3)->subDay()->min($end);
                            $count += $this->createDerivedAllocation($base, 'quarterly', $pStart, $pEnd, round($target / 4, 2), 'Q'.$q.' derived from yearly');
                        }
                    }
                    if ($types->contains('monthly')) {
                        for ($m = 0; $m < 12; $m++) {
                            $pStart = $start->copy()->addMonths($m);
                            $pEnd = $pStart->copy()->addMonth()->subDay()->min($end);
                            $count += $this->createDerivedAllocation($base, 'monthly', $pStart, $pEnd, round($target / 12, 2), 'M'.($m+1).' derived from yearly');
                        }
                    }
                    if ($types->contains('weekly')) {
                        $pStart = $start->copy();
                        $w = 1;
                        while ($pStart->lte($end) && $w <= 53) {
                            $pEnd = $pStart->copy()->addDays(6)->min($end);
                            $count += $this->createDerivedAllocation($base, 'weekly', $pStart, $pEnd, round($target / 52, 2), 'W'.$w.' derived from yearly');
                            $pStart = $pEnd->copy()->addDay();
                            $w++;
                        }
                    }
                    if ($types->contains('daily')) {
                        $days = max($start->diffInDays($end) + 1, 1);
                        $count += $this->createDerivedAllocation($base, 'daily', $start, $end, round($target / $days, 4), 'Daily derived from yearly');
                    }
                }

                Notification::make()->title($count . ' cascaded KPI target(s) created')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    protected function createDerivedAllocation(array $base, string $periodType, \Carbon\Carbon $start, \Carbon\Carbon $end, float $target, string $note): int
    {
        $exists = \App\Models\KpiAllocation::query()
            ->where('branch_id', $base['branch_id'])
            ->where('kpi_id', $base['kpi_id'])
            ->where('period_type', $periodType)
            ->whereDate('period_start', $start->toDateString())
            ->whereDate('period_end', $end->toDateString())
            ->exists();

        if ($exists) return 0;

        \App\Models\KpiAllocation::create(array_merge($base, [
            'period_type' => $periodType,
            'period_start' => $start->toDateString(),
            'period_end' => $end->toDateString(),
            'target_value' => $target,
            'notes' => $note,
        ]));

        return 1;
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
                    'daily' => 'Daily','weekly' => 'Weekly','monthly' => 'Monthly','quarterly' => 'Quarterly','yearly' => 'Yearly Budget',
                ])->required(),
                Select::make('status')->label('Status')->options([
                    'active' => 'Active','inactive' => 'Inactive','draft' => 'Draft',
                ])->required(),
            ])
            ->action(function (array $data, array $arguments): void {
                $allocation = \App\Models\KpiAllocation::query()
                    ->where('branch_id', $this->record->id)
                    ->findOrFail($arguments['id'] ?? null);

                $newWeight = (float) ($data['weight_percent'] ?? 0);
                $used = (float) \App\Models\KpiAllocation::query()
                    ->where('branch_id', $this->record->id)
                    ->where('period_type', 'yearly')
                    ->whereDate('period_start', $allocation->period_start)
                    ->whereDate('period_end', $allocation->period_end)
                    ->where('id', '!=', $allocation->id)
                    ->sum('weight_percent');
                if (($used + $newWeight) > 100.001) {
                    Notification::make()
                        ->title('Weight exceeds 100%')
                        ->body('Assigned: ' . number_format($used,2) . '%. Remaining: ' . number_format(max(100-$used,0),2) . '%.')
                        ->danger()
                        ->send();
                    return;
                }

                $allocation->update([
                    'target_value' => $data['target_value'],
                    'weight_percent' => $newWeight,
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
            ->orderBy('period_type')
            ->orderBy('kpi_id')
            ->limit(500)
            ->get();

        $yearlies = $allocations->where('period_type', 'yearly')->values();
        $results = collect();

        // Yearly rows (source of truth)
        foreach ($yearlies as $a) {
            $actual = $this->sumActual($a->kpi_id, $a->period_start, $a->period_end);
            $target = (float) $a->target_value;
            $results->push((object) [
                'id' => $a->id,
                'kpi_id' => $a->kpi_id,
                'kpi_name' => $a->kpi?->name ?? '-',
                'yearly_target' => $target,
                'target_value' => $target,
                'actual_value' => (float) $actual,
                'progress' => $target > 0 ? round(((float) $actual / $target) * 100, 1) : null,
                'period_start' => $a->period_start,
                'period_end' => $a->period_end,
                'status' => $a->status ?? '-',
                'period_type' => 'yearly',
                'derived' => false,
            ]);

            // Derived rows calculated LIVE from yearly target
            $start = \Carbon\Carbon::parse($a->period_start);
            $end = \Carbon\Carbon::parse($a->period_end);

            // Quarterly (4)
            for ($q = 1; $q <= 4; $q++) {
                $pStart = $start->copy()->addMonths(($q - 1) * 3);
                $pEnd = $pStart->copy()->addMonths(3)->subDay()->min($end);
                $results->push($this->makeDerivedRow($a, 'quarterly', $pStart, $pEnd, round($target / 4, 2), 'Q' . $q));
            }

            // Monthly (12)
            for ($m = 0; $m < 12; $m++) {
                $pStart = $start->copy()->addMonths($m);
                $pEnd = $pStart->copy()->addMonth()->subDay()->min($end);
                $results->push($this->makeDerivedRow($a, 'monthly', $pStart, $pEnd, round($target / 12, 2), 'M' . ($m + 1)));
            }

            // Weekly (52)
            $pStart = $start->copy();
            $w = 1;
            while ($pStart->lte($end) && $w <= 52) {
                $pEnd = $pStart->copy()->addDays(6)->min($end);
                $results->push($this->makeDerivedRow($a, 'weekly', $pStart, $pEnd, round($target / 52, 2), 'W' . $w));
                $pStart = $pEnd->copy()->addDay();
                $w++;
            }

            // Daily (single derived daily target, excluding Sundays and holidays if configured)
            $days = $this->countWorkingDays($start, $end);
            $results->push($this->makeDerivedRow($a, 'daily', $start, $end, round($target / max($days, 1), 4), 'Daily (excl. Sun/holidays)'));
        }

        // Fallback when no yearly allocations exist: show existing non-yearly/employee-based rows
        if ($yearlies->isEmpty()) {
            $nonYearly = $allocations->where('period_type', '!=', 'yearly')->values();
            foreach ($nonYearly as $a) {
                $actual = $this->sumActual($a->kpi_id, $a->period_start, $a->period_end);
                $target = (float) $a->target_value;
                $results->push((object) [
                    'id' => $a->id, 'kpi_id' => $a->kpi_id, 'kpi_name' => $a->kpi?->name ?? '-', 'target_value' => $target,
                    'actual_value' => (float) $actual, 'progress' => $target > 0 ? round(((float) $actual / $target) * 100, 1) : null,
                    'period_start' => $a->period_start, 'period_end' => $a->period_end, 'status' => $a->status ?? '-',
                    'period_type' => $a->period_type ?? 'yearly', 'derived' => false,
                ]);
            }

            if ($results->isEmpty()) {
                $rows = EmployeeKpiAssignment::query()->where('branch_id', $this->record->id)->with('kpi')->get();
                return $rows->groupBy(fn ($r) => $r->kpi_id . '|' . $r->period_start . '|' . $r->period_end)
                    ->map(function ($group) {
                        $first = $group->first();
                        $actual = $this->sumActual($first->kpi_id, $first->period_start, $first->period_end);
                        $target = (float) $group->sum('target_value');
                        return (object) [
                            'id' => null, 'kpi_name' => $first->kpi?->name ?? '-', 'yearly_target' => $target, 'target_value' => $target,
                            'actual_value' => (float) $actual, 'progress' => $target > 0 ? round(((float) $actual / $target) * 100, 1) : null,
                            'period_start' => $first->period_start, 'period_end' => $first->period_end,
                            'status' => $first->is_active ? 'active' : 'inactive', 'period_type' => $first->period_type ?? 'yearly', 'derived' => false,
                        ];
                    })->values();
            }
        }

        return $results->values();
    }

    protected function makeDerivedRow($yearly, string $periodType, \Carbon\Carbon $start, \Carbon\Carbon $end, float $target, string $label): object
    {
        $actual = $this->sumActual($yearly->kpi_id, $start->toDateString(), $end->toDateString());
        $group = $label;
        if ($periodType === 'monthly') {
            $group = $start->format('F Y');
        } elseif ($periodType === 'weekly') {
            $group = $start->format('F Y');
        }
        return (object) [
            'id' => null,
            'kpi_id' => $yearly->kpi_id,
            'kpi_name' => ($yearly->kpi?->name ?? '-'),
            'period_label' => $label,
            'group_label' => $group,
            'yearly_target' => (float) $yearly->target_value,
            'target_value' => $target,
            'actual_value' => (float) $actual,
            'progress' => $target > 0 ? round(((float) $actual / $target) * 100, 1) : null,
            'period_start' => $start->toDateString(),
            'period_end' => $end->toDateString(),
            'status' => $yearly->status ?? 'active',
            'period_type' => $periodType,
            'derived' => true,
        ];
    }

    protected function countWorkingDays(\Carbon\Carbon $start, \Carbon\Carbon $end): int
    {
        return app(\App\Services\KpiTargetDistributionService::class)
            ->countWorkingDays($start, $end, $this->record->id);
    }

    protected function sumActual($kpiId, $start, $end): float
    {
        return (float) \App\Models\DailyPerformanceItem::query()
            ->where('kpi_id', $kpiId)
            ->whereHas('report', function ($q) use ($start, $end) {
                $q->where('branch_id', $this->record->id);
                if ($start) $q->whereDate('business_date', '>=', $start);
                if ($end) $q->whereDate('business_date', '<=', $end);
            })
            ->sum('actual_value');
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

    public function getBranchAchievements()
    {
        $allocations = \App\Models\KpiAllocation::query()
            ->where('branch_id', $this->record->id)
            ->where('period_type', 'yearly')
            ->with('kpi')
            ->get();

        $rows = $allocations->map(function ($a) {
            $actual = (float) \App\Models\DailyPerformanceItem::query()
                ->where('kpi_id', $a->kpi_id)
                ->whereHas('report', fn ($q) => $q->where('branch_id', $this->record->id))
                ->sum('actual_value');
            $target = (float) $a->target_value;
            $pct = $target > 0 ? round(($actual / $target) * 100, 1) : null;
            return (object) [
                'kpi_name' => $a->kpi?->name ?? '-',
                'target' => $target,
                'actual' => $actual,
                'percentage' => $pct,
            ];
        });

        // include KPIs with performance but no yearly allocation
        if ($rows->isEmpty()) {
            $rows = \App\Models\DailyPerformanceItem::query()
                ->selectRaw('kpi_id, SUM(actual_value) as actual_total, SUM(target_value) as target_total')
                ->whereHas('report', fn ($q) => $q->where('branch_id', $this->record->id))
                ->groupBy('kpi_id')
                ->with('kpi')
                ->get()
                ->map(function ($r) {
                    $target = (float) $r->target_total;
                    $actual = (float) $r->actual_total;
                    return (object) [
                        'kpi_name' => $r->kpi?->name ?? '-',
                        'target' => $target,
                        'actual' => $actual,
                        'percentage' => $target > 0 ? round(($actual / $target) * 100, 1) : null,
                    ];
                });
        }

        return $rows->sortByDesc('percentage')->values()->map(function ($row, $i) {
            $row->rank = $i + 1;
            return $row;
        });
    }

    public function recordDailyActualAction(): Action
    {
        return Action::make('recordDailyActual')
            ->label('Record Daily Actual')
            ->icon('heroicon-o-plus')
            ->color('primary')
            ->modalWidth('4xl')
            ->form([
                \Filament\Forms\Components\DatePicker::make('business_date')
                    ->label('Business Day')
                    ->default(now())
                    ->required(),
                Select::make('employee_id')
                    ->label('Employee')
                    ->options(fn () => User::query()->where('branch_id', $this->record->id)->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, \Filament\Schemas\Components\Utilities\Set $set) {
                        if (!$state) { $set('items', []); return; }
                        $assignments = \App\Models\EmployeeKpiAssignment::query()
                            ->where('employee_id', $state)
                            ->where('branch_id', $this->record->id)
                            ->with('kpi')
                            ->get();
                        $svc = app(\App\Services\KpiTargetDistributionService::class);
                        $fy = \App\Models\FinancialYear::where('status','OPEN')->first();
                        $wd = ($fy) ? max($svc->countWorkingDays(\Carbon\Carbon::parse($fy->start_date), \Carbon\Carbon::parse($fy->end_date), $this->record->id),1) : 1;
                        $items = $assignments->map(fn($a) => [
                            'kpi_id' => $a->kpi_id,
                            'target_value' => round(((float)$a->target_value) / $wd, 4),
                            'actual_value' => 0,
                        ])->values()->all();
                        $set('items', $items);
                    }),
                Repeater::make('items')
                    ->label('Assigned KPIs (Daily Target / Daily Actual)')
                    ->schema([
                        Select::make('kpi_id')
                            ->label('KPI')
                            ->options(fn () => \App\Models\KPI::query()->orderBy('name')->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                        TextInput::make('target_value')->label('Daily Target')->numeric()->required(),
                        TextInput::make('actual_value')->label('Daily Actual')->numeric()->required()->default(0),
                    ])
                    ->columns(3)
                    ->default([])
                    ->addActionLabel('Add KPI Row')
                    ->minItems(1),
            ])
            ->action(function (array $data): void {
                $employee = User::query()->where('branch_id', $this->record->id)->findOrFail($data['employee_id']);
                $report = \App\Models\DailyPerformanceReport::updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'business_date' => $data['business_date'],
                    ],
                    [
                        'branch_id' => $this->record->id,
                        'district_id' => $this->record->district_id,
                        'outlet_id' => null,
                        'working_unit_type' => $this->record->parent_branch_id ? 'Outlet' : 'Branch',
                        'supervisor_id' => $employee->supervisor_id,
                        'status' => 'pending_supervisor',
                        'is_final' => false,
                        'submitted_by' => auth()->id(),
                        'submitted_at' => now(),
                    ]
                );

                $totalWeighted = 0;
                $totalWeight = 0;
                foreach (($data['items'] ?? []) as $row) {
                    $target = (float) ($row['target_value'] ?? 0);
                    $actual = (float) ($row['actual_value'] ?? 0);
                    $pct = $target > 0 ? ($actual / $target) * 100 : 0;
                    $weight = 0;
                    $assignment = \App\Models\EmployeeKpiAssignment::query()
                        ->where('employee_id', $employee->id)
                        ->where('kpi_id', $row['kpi_id'])
                        ->first();
                    if ($assignment) $weight = (float) ($assignment->weight_percent ?? 0);
                    \App\Models\DailyPerformanceItem::updateOrCreate(
                        [
                            'daily_performance_report_id' => $report->id,
                            'kpi_id' => $row['kpi_id'],
                        ],
                        [
                            'employee_kpi_assignment_id' => $assignment?->id,
                            'target_value' => $target,
                            'actual_value' => $actual,
                            'achievement_percent' => round($pct, 2),
                            'weighted_score' => round($pct * $weight / 100, 2),
                        ]
                    );
                    $totalWeighted += ($pct * max($weight, 0));
                    $totalWeight += max($weight, 0);
                }

                $overall = $totalWeight > 0 ? ($totalWeighted / $totalWeight) : 0;
                $report->update(['overall_score' => round($overall, 2)]);

                Notification::make()->title('Daily actual recorded')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function getDailyActuals()
    {
        return \App\Models\DailyPerformanceItem::query()
            ->whereHas('report', fn ($q) => $q->where('branch_id', $this->record->id))
            ->with(['kpi', 'report.employee'])
            ->latest('id')
            ->limit(200)
            ->get();
    }

    public function getLastThreeDaysActuals()
    {
        $from = now()->subDays(3)->toDateString();
        return \App\Models\DailyPerformanceItem::query()
            ->whereHas('report', fn ($q) => $q
                ->where('branch_id', $this->record->id)
                ->whereDate('business_date', '>=', $from))
            ->with(['kpi', 'report.employee'])
            ->join('daily_performance_reports', 'daily_performance_reports.id', '=', 'daily_performance_items.daily_performance_report_id')
            ->orderByDesc('daily_performance_reports.business_date')
            ->select('daily_performance_items.*')
            ->limit(200)
            ->get();
    }

    public function getPendingApprovals()
    {
        return \App\Models\DailyPerformanceReport::query()
            ->where('branch_id', $this->record->id)
            ->whereDate('business_date', now()->toDateString())
            ->whereIn('status', ['pending_supervisor', 'pending_district', 'pending_hq'])
            ->with(['employee', 'supervisor', 'items.kpi'])
            ->latest('business_date')
            ->limit(200)
            ->get()
            ->groupBy('employee_id');
    }

    public function approvePendingItemAction(): Action
    {
        return Action::make('approvePendingItem')->icon('heroicon-o-check-circle')
            ->label('Approve')
            ->color('success')
            ->requiresConfirmation()
            ->form([
                TextInput::make('comments')->label('Comments')->maxLength(500),
            ])
            ->action(function (array $data, array $arguments): void {
                $item = \App\Models\DailyPerformanceItem::with('report')->findOrFail($arguments['id'] ?? null);
                $report = $item->report;
                if (!$report) return;
                if ($report->business_date?->toDateString() !== now()->toDateString()) {
                    Notification::make()->title('Approval allowed only for current date')->danger()->send();
                    return;
                }
                $user = auth()->user();
                if (!((int) ($report->supervisor_id ?? 0) === (int) $user->id || (method_exists($user,'isRoot') && $user->isRoot()))) {
                    Notification::make()->title('Only Immediate Supervisor can approve')->danger()->send();
                    return;
                }
                if ($item->status === 'approved') {
                    Notification::make()->title('Already approved')->warning()->send();
                    return;
                }
                $item->update([
                    'status' => 'approved',
                    'approved_by' => $user->id,
                    'approved_at' => now(),
                    'approval_comment' => $data['comments'] ?? null,
                ]);
                $this->syncReportStatusFromItems($report);
                Notification::make()->title('KPI actual approved')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    public function rejectPendingItemAction(): Action
    {
        return Action::make('rejectPendingItem')->icon('heroicon-o-x-circle')
            ->label('Reject')
            ->color('danger')
            ->requiresConfirmation()
            ->form([
                TextInput::make('comments')->label('Rejection Reason')->required()->maxLength(500),
            ])
            ->action(function (array $data, array $arguments): void {
                $item = \App\Models\DailyPerformanceItem::with('report')->findOrFail($arguments['id'] ?? null);
                $report = $item->report;
                if (!$report) return;
                if ($report->business_date?->toDateString() !== now()->toDateString()) {
                    Notification::make()->title('Rejection allowed only for current date')->danger()->send();
                    return;
                }
                $user = auth()->user();
                if (!((int) ($report->supervisor_id ?? 0) === (int) $user->id || (method_exists($user,'isRoot') && $user->isRoot()))) {
                    Notification::make()->title('Only Immediate Supervisor can reject')->danger()->send();
                    return;
                }
                $item->update([
                    'status' => 'rejected',
                    'approved_by' => $user->id,
                    'approved_at' => now(),
                    'approval_comment' => $data['comments'] ?? null,
                ]);
                $this->syncReportStatusFromItems($report);
                Notification::make()->title('KPI actual rejected')->success()->send();
                $this->dispatch('$refresh');
            });
    }

    protected function syncReportStatusFromItems(\App\Models\DailyPerformanceReport $report): void
    {
        $statuses = $report->items()->pluck('status');
        if ($statuses->count() > 0 && $statuses->every(fn($s) => $s === 'approved')) {
            $report->update(['status' => 'pending_district']); // moves up after supervisor item approvals
        } elseif ($statuses->contains('rejected')) {
            $report->update(['status' => 'rejected_by_supervisor']);
        } else {
            $report->update(['status' => 'pending_supervisor']);
        }
    }

    public function approvePendingReportAction(): Action
    {
        return Action::make('approvePendingReport')
            ->label('Approve')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->requiresConfirmation()
            ->form([
                TextInput::make('comments')->label('Comments')->maxLength(500),
            ])
            ->action(function (array $data, array $arguments): void {
                $report = \App\Models\DailyPerformanceReport::findOrFail($arguments['id'] ?? null);
                if ($report->business_date?->toDateString() !== now()->toDateString()) {
                    Notification::make()->title('Approval allowed only for current date')->danger()->send();
                    return;
                }
                $user = auth()->user();
                try {
                    if ($report->status === 'pending_supervisor') {
                        \App\Services\PerformanceApprovalService::approveBySupervisor($report, $user, $data['comments'] ?? null);
                    } elseif ($report->status === 'pending_district') {
                        \App\Services\PerformanceApprovalService::approveByDistrict($report, $user, $data['comments'] ?? null);
                    } elseif ($report->status === 'pending_hq') {
                        \App\Services\PerformanceApprovalService::approveByHq($report, $user, $data['comments'] ?? null);
                    }
                    Notification::make()->title('Report approved')->success()->send();
                } catch (\Illuminate\Validation\ValidationException $e) {
                    Notification::make()->title('Approval failed')->body(collect($e->errors())->flatten()->first())->danger()->send();
                }
                $this->dispatch('$refresh');
            });
    }

    public function rejectPendingReportAction(): Action
    {
        return Action::make('rejectPendingReport')
            ->label('Reject')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->requiresConfirmation()
            ->form([
                TextInput::make('comments')->label('Rejection Reason')->required()->maxLength(500),
            ])
            ->action(function (array $data, array $arguments): void {
                $report = \App\Models\DailyPerformanceReport::findOrFail($arguments['id'] ?? null);
                if ($report->business_date?->toDateString() !== now()->toDateString()) {
                    Notification::make()->title('Approval/Rejection allowed only for current date')->danger()->send();
                    return;
                }
                $user = auth()->user();
                try {
                    if ($report->status === 'pending_supervisor') {
                        \App\Services\PerformanceApprovalService::rejectBySupervisor($report, $user, $data['comments']);
                    } elseif ($report->status === 'pending_district') {
                        \App\Services\PerformanceApprovalService::rejectByDistrict($report, $user, $data['comments']);
                    } else {
                        Notification::make()->title('HQ rejection not configured')->warning()->send();
                        return;
                    }
                    Notification::make()->title('Report rejected')->success()->send();
                } catch (\Illuminate\Validation\ValidationException $e) {
                    Notification::make()->title('Rejection failed')->body(collect($e->errors())->flatten()->first())->danger()->send();
                }
                $this->dispatch('$refresh');
            });
    }

    public function getEmployeeAchievements()
    {
        $items = \App\Models\DailyPerformanceItem::query()
            ->selectRaw('daily_performance_reports.employee_id, daily_performance_items.kpi_id, SUM(daily_performance_items.actual_value) as actual_total, SUM(daily_performance_items.target_value) as target_total, AVG(daily_performance_items.achievement_percent) as avg_achievement')
            ->join('daily_performance_reports', 'daily_performance_reports.id', '=', 'daily_performance_items.daily_performance_report_id')
            ->where('daily_performance_reports.branch_id', $this->record->id)
            ->groupBy('daily_performance_reports.employee_id', 'daily_performance_items.kpi_id')
            ->with(['kpi'])
            ->get();

        $employees = User::whereIn('id', $items->pluck('employee_id')->filter()->unique())->get()->keyBy('id');

        return $items->groupBy('employee_id')->map(function ($group, $employeeId) use ($employees) {
            return (object) [
                'employee' => $employees->get($employeeId),
                'kpis' => $group->map(function ($r) {
                    $target = (float) $r->target_total;
                    $actual = (float) $r->actual_total;
                    $pct = $target > 0 ? round(($actual / $target) * 100, 1) : ( $r->avg_achievement !== null ? round((float)$r->avg_achievement,1) : null);
                    return (object) [
                        'kpi_name' => $r->kpi?->name ?? '-',
                        'target' => $target,
                        'actual' => $actual,
                        'percentage' => $pct,
                    ];
                })->values(),
            ];
        })->sortBy(fn ($g) => $g->employee?->name ?? '')->values();
    }
}
