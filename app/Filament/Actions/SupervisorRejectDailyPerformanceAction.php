<?php

namespace App\Filament\Actions;

use App\Filament\Support\Notify;
use App\Services\PerformanceApprovalService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;

class SupervisorRejectDailyPerformanceAction extends Action
{
    public static function getDefaultName(): ?string { return 'supervisorReject'; }

    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Reject (Supervisor)')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->requiresConfirmation()
            ->form([Textarea::make('comments')->label('Reason / Comments')->required()->maxLength(1000)])
            ->action(function (Model $record, array $data): void {
                PerformanceApprovalService::rejectBySupervisor($record, auth()->user(), $data['comments']);
                Notify::done('Report rejected', 'Employee can review and resubmit.');
            })
            ->visible(fn (Model $record) => $record->status === 'pending_supervisor' && auth()->id() !== $record->employee_id);
    }
}
