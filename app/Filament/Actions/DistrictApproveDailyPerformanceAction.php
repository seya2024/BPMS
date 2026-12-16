<?php

namespace App\Filament\Actions;

use App\Filament\Support\Notify;
use App\Services\PerformanceApprovalService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;

class DistrictApproveDailyPerformanceAction extends Action
{
    public static function getDefaultName(): ?string { return 'districtApprove'; }
    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Approve (District)')
            ->icon('heroicon-o-check-circle')->color('success')->requiresConfirmation()
            ->form([Textarea::make('comments')->label('Comments')->maxLength(500)])
            ->action(function (Model $record, array $data): void {
                PerformanceApprovalService::approveByDistrict($record, auth()->user(), $data['comments'] ?? null);
                Notify::done('Report approved', 'Submitted to HQ for final review.');
            })
            ->visible(fn (Model $record) => $record->status === 'pending_district' && auth()->id() !== $record->employee_id);
    }
}
