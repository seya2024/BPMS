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

    public function getKpiTargets()
    {
        return EmployeeKpiAssignment::query()
            ->where('branch_id', $this->record->id)
            ->with(['employee', 'kpi'])
            ->latest()
            ->limit(100)
            ->get();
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
