<?php

namespace App\Filament\Actions;

use App\Filament\Support\Notify;
use App\Services\PerformanceApprovalService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;

class DistrictRejectDailyPerformanceAction extends Action
{
    public static function getDefaultName(): ?string { return 'districtReject'; }
    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Reject (District)')
            ->icon('heroicon-o-x-circle')->color('danger')->requiresConfirmation()
            ->form([Textarea::make('comments')->label('Reason / Comments')->required()->maxLength(1000)])
            ->action(function (Model $record, array $data): void {
                PerformanceApprovalService::rejectByDistrict($record, auth()->user(), $data['comments']);
                Notify::done('Report rejected', 'Employee can review and resubmit.');
            })
            ->visible(fn (Model $record) => $record->status === 'pending_district' && auth()->id() !== $record->employee_id);
    }
}
