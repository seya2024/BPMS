<?php

namespace App\Services;

use App\Models\DailyPerformanceReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PerformanceApprovalService
{
    public static function approveBySupervisor(DailyPerformanceReport $report, User $actor, ?string $comments = null): DailyPerformanceReport
    {
        return self::transition($report, $actor, 'supervisor', 'approved', 'pending_supervisor', 'pending_district', $comments, false);
    }

    public static function rejectBySupervisor(DailyPerformanceReport $report, User $actor, string $comments): DailyPerformanceReport
    {
        return self::transition($report, $actor, 'supervisor', 'rejected', 'pending_supervisor', 'rejected_by_supervisor', $comments, true);
    }

    public static function approveByDistrict(DailyPerformanceReport $report, User $actor, ?string $comments = null): DailyPerformanceReport
    {
        return self::transition($report, $actor, 'district', 'approved', 'pending_district', 'pending_hq', $comments, false);
    }

    public static function rejectByDistrict(DailyPerformanceReport $report, User $actor, string $comments): DailyPerformanceReport
    {
        return self::transition($report, $actor, 'district', 'rejected', 'pending_district', 'rejected_by_district', $comments, true);
    }

    public static function approveByHq(DailyPerformanceReport $report, User $actor, ?string $comments = null): DailyPerformanceReport
    {
        return self::transition($report, $actor, 'hq', 'approved', 'pending_hq', 'final_approved', $comments, false);
    }

    protected static function transition(
        DailyPerformanceReport $report,
        User $actor,
        string $level,
        string $action,
        string $expectedStatus,
        string $toStatus,
        ?string $comments,
        bool $commentRequired
    ): DailyPerformanceReport {
        if ($commentRequired && blank($comments)) {
            throw ValidationException::withMessages(['comments' => 'Rejection comments are required.']);
        }

        return DB::transaction(function () use ($report, $actor, $level, $action, $expectedStatus, $toStatus, $comments) {
            $report = DailyPerformanceReport::query()->lockForUpdate()->findOrFail($report->id);

            if ($report->employee_id === $actor->id) {
                throw ValidationException::withMessages(['approval' => 'Users cannot approve or reject their own submission.']);
            }

            if ($level === 'supervisor' && ! $actor->isRoot()) {
                if (! $report->supervisor_id) {
                    throw ValidationException::withMessages([
                        'approval' => 'This report has no assigned supervisor.',
                    ]);
                }
                if ($report->supervisor_id !== $actor->id) {
                    throw ValidationException::withMessages([
                        'approval' => 'Only the assigned immediate supervisor can review this report.',
                    ]);
                }
            }

            if ($report->status !== $expectedStatus) {
                throw ValidationException::withMessages([
                    'status' => "Report must be {$expectedStatus} before this action.",
                ]);
            }

            $from = $report->status;
            $report->update(['status' => $toStatus]);

            $report->approvals()->create([
                'acted_by' => $actor->id,
                'level' => $level,
                'action' => $action,
                'from_status' => $from,
                'to_status' => $toStatus,
                'comments' => $comments,
                'acted_at' => now(),
            ]);

            return $report->fresh(['items', 'approvals']);
        });
    }
}
