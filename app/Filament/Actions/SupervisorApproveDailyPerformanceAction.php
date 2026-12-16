<?php

namespace App\Filament\Actions;

use App\Filament\Support\Notify;
use App\Services\PerformanceApprovalService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;

class SupervisorApproveDailyPerformanceAction extends Action
{
    public static function getDefaultName(): ?string { return 'supervisorApprove'; }

    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Approve (Supervisor)')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->requiresConfirmation()
            ->form([Textarea::make('comments')->label('Comments')->maxLength(500)])
            ->action(function (Model $record, array $data): void {
                PerformanceApprovalService::approveBySupervisor($record, auth()->user(), $data['comments'] ?? null);
                Notify::done('Report approved', 'Submitted to district for review.');
            })
            ->visible(fn (Model $record) => $record->status === 'pending_supervisor' && auth()->id() !== $record->employee_id);
    }
}
