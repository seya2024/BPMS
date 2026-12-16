<?php

namespace App\Services;

use App\Models\DailyPerformanceItem;
use App\Models\DailyPerformanceReport;
use App\Models\EmployeeKpiAssignment;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DailyPerformanceSubmissionService
{
    public static function submit(User $employee, string $businessDate, array $items, ?string $remarks = null): DailyPerformanceReport
    {
        return DB::transaction(function () use ($employee, $businessDate, $items, $remarks) {
            if (! $employee->supervisor_id) {
                throw ValidationException::withMessages([
                    'employee_id' => 'Employee must have an assigned supervisor before submitting performance.',
                ]);
            }

            if ($employee->outlet_id) {
                $outlet = Outlet::query()->findOrFail($employee->outlet_id);
                if ($outlet->branch_id && $outlet->branch_id !== $employee->branch_id) {
                    throw ValidationException::withMessages([
                        'outlet_id' => 'Selected outlet does not belong to the employee branch.',
                    ]);
                }
                if ($outlet->code && $outlet->code !== optional($outlet->branch)->code) {
                    throw ValidationException::withMessages([
                        'outlet_id' => 'Outlet code must match the main branch code.',
                    ]);
                }
            }

            $report = DailyPerformanceReport::query()
                ->where('employee_id', $employee->id)
                ->whereDate('business_date', $businessDate)
                ->lockForUpdate()
                ->first();

            if ($report && in_array($report->status, ['pending_supervisor', 'pending_district', 'pending_hq', 'final_approved'], true)) {
                throw ValidationException::withMessages([
                    'business_date' => 'This daily performance report has already been submitted/approved.',
                ]);
            }

            if (!$report) {
                $report = DailyPerformanceReport::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $employee->branch_id,
                    'outlet_id' => $employee->outlet_id,
                    'district_id' => $employee->district_id,
                    'supervisor_id' => $employee->supervisor_id,
                    'business_date' => $businessDate,
                    'status' => 'draft',
                    'employee_remarks' => $remarks,
                ]);
            } else {
                // Refresh the org/supervisor snapshot on resubmission after rejection.
                $report->update([
                    'employee_remarks' => $remarks,
                    'branch_id' => $employee->branch_id,
                    'outlet_id' => $employee->outlet_id,
                    'district_id' => $employee->district_id,
                    'supervisor_id' => $employee->supervisor_id,
                ]);
                $report->items()->delete();
            }

            $totalWeighted = 0.0;
            $weightSum = 0.0;

            foreach ($items as $item) {
                $assignment = EmployeeKpiAssignment::query()
                    ->where('id', $item['employee_kpi_assignment_id'] ?? null)
                    ->where('employee_id', $employee->id)
                    ->where('is_active', true)
                    ->first();

                if (!$assignment) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more KPIs are not assigned to this employee.',
                    ]);
                }

                $target = (float) ($item['target_value'] ?? $assignment->target_value);
                $actual = (float) ($item['actual_value'] ?? 0);
                $achievement = $target > 0 ? round(($actual / $target) * 100, 2) : 0.0;
                $weight = (float) ($item['weight_percent'] ?? $assignment->weight_percent);
                $weighted = round($achievement * ($weight / 100), 2);

                DailyPerformanceItem::create([
                    'daily_performance_report_id' => $report->id,
                    'employee_kpi_assignment_id' => $assignment->id,
                    'kpi_id' => $assignment->kpi_id,
                    'target_value' => $target,
                    'actual_value' => $actual,
                    'achievement_percent' => $achievement,
                    'weighted_score' => $weighted,
                    'transaction_reference' => $item['transaction_reference'] ?? null,
                    'remarks' => $item['remarks'] ?? null,
                ]);

                $totalWeighted += $weighted;
                $weightSum += $weight;
            }

            $overall = $weightSum > 0 ? round($totalWeighted, 2) : null;
            $report->update([
                'status' => 'pending_supervisor',
                'submitted_at' => now(),
                'overall_score' => $overall,
            ]);

            $report->approvals()->create([
                'acted_by' => $employee->id,
                'level' => 'employee',
                'action' => 'submitted',
                'from_status' => 'draft',
                'to_status' => 'pending_supervisor',
                'comments' => $remarks,
                'acted_at' => now(),
            ]);

            return $report->fresh(['items', 'approvals']);
        });
    }
}
