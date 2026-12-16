<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\EmployeeKpiAssignment;
use App\Models\Kpi;
use App\Models\KpiAllocation;
use App\Models\KpiCategory;
use App\Models\User;
use App\Services\DailyPerformanceSubmissionService;
use App\Services\KpiAllocationService;
use App\Services\PerformanceApprovalService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SamplePerformanceWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $kpis = Kpi::query()->get();
        if ($kpis->isEmpty()) {
            $category = KpiCategory::query()->firstOrCreate(['name' => 'Core Banking'], ['description' => 'Core branch KPIs']);
            $kpis = collect([
                Kpi::query()->firstOrCreate(['name' => 'Deposit Mobilization'], ['category_id' => $category->id, 'unit' => 'ETB', 'data_type' => 'number']),
                Kpi::query()->firstOrCreate(['name' => 'New Accounts Opened'], ['category_id' => $category->id, 'unit' => 'Count', 'data_type' => 'number']),
            ]);
        }

        $periodStart = now()->startOfMonth()->toDateString();
        $periodEnd = now()->endOfMonth()->toDateString();
        $admin = User::query()->where('email', 'seidm2031@gmail.com')->first() ?? User::query()->first();

        // HQ allocations per KPI
        $hqAllocations = [];
        foreach ($kpis as $kpi) {
            $hqAllocations[$kpi->id] = KpiAllocation::query()->firstOrCreate([
                'kpi_id' => $kpi->id,
                'level' => 'hq',
                'period_type' => 'monthly',
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ], [
                'allocated_by' => $admin?->id,
                'target_value' => 100000,
                'weight_percent' => 50,
                'working_unit_type' => 'HQ',
                'status' => 'active',
            ]);
        }

        $branches = Branch::query()->with('district')->get();
        $districtAllocations = [];

        foreach ($branches as $branch) {
            if (! $branch->district_id) {
                continue;
            }

            foreach ($kpis as $kpi) {
                $hq = $hqAllocations[$kpi->id];
                $districtKey = $branch->district_id.'-'.$kpi->id;
                if (! isset($districtAllocations[$districtKey])) {
                    $districtAllocations[$districtKey] = KpiAllocation::query()->firstOrCreate([
                        'parent_allocation_id' => $hq->id,
                        'kpi_id' => $kpi->id,
                        'level' => 'district',
                        'district_id' => $branch->district_id,
                        'period_type' => 'monthly',
                        'period_start' => $periodStart,
                        'period_end' => $periodEnd,
                    ], [
                        'allocated_by' => $admin?->id,
                        'target_value' => 10000,
                        'weight_percent' => 50,
                        'working_unit_type' => 'District',
                        'status' => 'active',
                    ]);
                }

                $districtAlloc = $districtAllocations[$districtKey];
                $branchAlloc = KpiAllocation::query()->firstOrCreate([
                    'parent_allocation_id' => $districtAlloc->id,
                    'kpi_id' => $kpi->id,
                    'level' => 'branch',
                    'district_id' => $branch->district_id,
                    'branch_id' => $branch->id,
                    'period_type' => 'monthly',
                    'period_start' => $periodStart,
                    'period_end' => $periodEnd,
                ], [
                    'allocated_by' => $admin?->id,
                    'target_value' => 1000,
                    'weight_percent' => 50,
                    'working_unit_type' => 'Branch',
                    'status' => 'active',
                ]);

                $employees = User::query()
                    ->where('branch_id', $branch->id)
                    ->whereNotNull('supervisor_id')
                    ->where('email', 'like', '%@bpms.local')
                    ->orderBy('id')
                    ->get();

                foreach ($employees as $employee) {
                    $target = $kpi->unit === 'Count' ? 20 : 200;
                    EmployeeKpiAssignment::query()->firstOrCreate([
                        'kpi_allocation_id' => $branchAlloc->id,
                        'employee_id' => $employee->id,
                        'kpi_id' => $kpi->id,
                        'period_start' => $periodStart,
                        'period_end' => $periodEnd,
                    ], [
                        'branch_id' => $branch->id,
                        'district_id' => $branch->district_id,
                        'assigned_by' => $admin?->id,
                        'working_unit_type' => 'Branch',
                        'period_type' => 'monthly',
                        'target_value' => $target,
                        'weight_percent' => 50,
                    ]);
                }
            }
        }

        // Daily reports for last 3 business days (skip weekends simply)
        $dates = [];
        $cursor = now()->subDay();
        while (count($dates) < 3) {
            if (! $cursor->isWeekend()) {
                $dates[] = $cursor->copy();
            }
            $cursor->subDay();
        }
        $dates = array_reverse($dates);

        $employees = User::query()->whereNotNull('supervisor_id')->where('email', 'like', '%@bpms.local')->get();
        foreach ($employees as $employee) {
            $assignments = EmployeeKpiAssignment::query()->where('employee_id', $employee->id)->where('is_active', true)->get();
            if ($assignments->isEmpty()) continue;

            foreach ($dates as $i => $date) {
                $items = $assignments->map(function ($a) use ($i) {
                    $actual = round(((float) $a->target_value) * (0.7 + ($i * 0.1)), 2);
                    return [
                        'employee_kpi_assignment_id' => $a->id,
                        'target_value' => $a->target_value,
                        'actual_value' => $actual,
                        'transaction_reference' => null,
                        'remarks' => 'Sample daily capture',
                    ];
                })->all();

                try {
                    $report = DailyPerformanceSubmissionService::submit($employee, $date, $items, 'Sample submission');
                    // Approve some for demo
                    if ($i === 0) {
                        $supervisor = User::find($employee->supervisor_id);
                        if ($supervisor) {
                            $report = PerformanceApprovalService::approveBySupervisor($report, $supervisor, 'Verified sample');
                            $districtManager = User::query()->where('district_id', $employee->district_id)->whereHas('roles', fn($q)=>$q->where('name','district_manager'))->first();
                            if ($districtManager) {
                                PerformanceApprovalService::approveByDistrict($report->fresh(), $districtManager, 'District checked');
                            }
                        }
                    } elseif ($i === 1) {
                        $supervisor = User::find($employee->supervisor_id);
                        if ($supervisor) {
                            PerformanceApprovalService::approveBySupervisor($report, $supervisor, 'Supervisor approved');
                        }
                    }
                    // last day left pending supervisor
                } catch (\Throwable $e) {
                    // Skip duplicates/validation issues to keep seeder idempotent-ish
                }
            }
        }
    }
}
