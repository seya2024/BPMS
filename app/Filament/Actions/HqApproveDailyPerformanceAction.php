<?php

namespace App\Filament\Actions;

use App\Filament\Support\Notify;
use App\Services\PerformanceApprovalService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;

class HqApproveDailyPerformanceAction extends Action
{
    public static function getDefaultName(): ?string { return 'hqApprove'; }
    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Final Approve (HQ)')
            ->icon('heroicon-o-check-badge')->color('success')->requiresConfirmation()
            ->form([Textarea::make('comments')->label('Comments')->maxLength(500)])
            ->action(function (Model $record, array $data): void {
                PerformanceApprovalService::approveByHq($record, auth()->user(), $data['comments'] ?? null);
                Notify::done('Report final-approved', 'Performance report is locked as final.');
            })
            ->visible(fn (Model $record) => $record->status === 'pending_hq' && auth()->id() !== $record->employee_id);
    }
}
