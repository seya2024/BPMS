<?php

namespace App\Filament\Resources\Branches\Pages;

use App\Filament\Resources\Branches\BranchResource;
use App\Models\DailyPerformanceReport;
use App\Models\EmployeeKpiAssignment;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBranch extends ViewRecord
{
    protected static string $resource = BranchResource::class;
    protected string $view = 'filament.resources.branches.pages.view-branch';

    public string $activeTab = 'employees';
    protected $queryString = ['activeTab'];

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->outlined()
                ->size('sm')
                ->url(url()->previous()),
            EditAction::make(),
        ];
    }

    public function getEmployees()
    {
        return User::query()->where('branch_id', $this->record->id)->with('jobPosition')->orderBy('name')->get();
    }

    public function getKpiTargets()
    {
        return EmployeeKpiAssignment::query()
            ->where('branch_id', $this->record->id)
            ->with(['employee','kpi'])
            ->latest()
            ->limit(100)
            ->get();
    }

    public function getAchievements()
    {
        return DailyPerformanceReport::query()
            ->where('branch_id', $this->record->id)
            ->with(['employee'])
            ->latest('business_date')
            ->limit(100)
            ->get();
    }
}
