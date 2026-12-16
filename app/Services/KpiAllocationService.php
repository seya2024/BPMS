<?php

namespace App\Services;

use App\Models\EmployeeKpiAssignment;
use App\Models\KpiAllocation;
use App\Models\Outlet;
use App\Models\PositionKpiTemplate;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KpiAllocationService
{
    private const LEVEL_ORDER = [
        'hq' => 1,
        'district' => 2,
        'branch' => 3,
        'outlet' => 4,
    ];

    private const LEVEL_ROLES = [
        'hq' => ['hq_performance_manager', 'manager', 'management'],
        'district' => ['district_manager', 'hq_performance_manager', 'manager', 'management'],
        'branch' => ['branch_manager', 'supervisor', 'district_manager', 'hq_performance_manager', 'manager', 'management'],
        'outlet' => ['branch_manager', 'supervisor', 'district_manager', 'hq_performance_manager', 'manager', 'management'],
    ];

    public static function createAllocation(array $data): KpiAllocation
    {
        $level = strtolower((string) ($data['level'] ?? ''));

        if (! array_key_exists($level, self::LEVEL_ORDER)) {
            throw ValidationException::withMessages(['level' => 'Invalid allocation level.']);
        }

        self::assertCanManageLevel($level);

        return DB::transaction(function () use ($data, $level) {
            $parent = ! empty($data['parent_allocation_id'])
                ? KpiAllocation::query()->lockForUpdate()->findOrFail($data['parent_allocation_id'])
                : null;

            if (! $parent) {
                if ($level !== 'hq') {
                    throw ValidationException::withMessages([
                        'parent_allocation_id' => 'Only an HQ allocation can be created without a parent.',
                    ]);
                }

                $data['district_id'] = null;
                $data['branch_id'] = null;
                $data['outlet_id'] = null;
                $data['working_unit_type'] = 'HQ';
            } else {
                $parentLevel = strtolower((string) $parent->level);

                if (! array_key_exists($parentLevel, self::LEVEL_ORDER)
                    || self::LEVEL_ORDER[$parentLevel] !== self::LEVEL_ORDER[$level] - 1) {
                    throw ValidationException::withMessages([
                        'parent_allocation_id' => 'Targets must cascade one level at a time: HQ → District → Branch → Outlet.',
                    ]);
                }

                $allocated = (float) $parent->children()->where('id', '!=', $data['id'] ?? 0)->sum('target_value');
                $newTotal = $allocated + (float) ($data['target_value'] ?? 0);
                if ($newTotal > (float) $parent->target_value) {
                    throw ValidationException::withMessages([
                        'target_value' => "Allocated target ({$newTotal}) exceeds parent target ({$parent->target_value}).",
                    ]);
                }

                if ($level === 'district') {
                    $data['branch_id'] = null;
                    $data['outlet_id'] = null;
                    $data['working_unit_type'] = 'District';
                }

                if ($level === 'branch') {
                    if (empty($data['branch_id'])) {
                        throw ValidationException::withMessages(['branch_id' => 'A branch is required for branch allocations.']);
                    }
                    $data['district_id'] = $data['district_id'] ?: $parent->district_id;
                    if ($parent->district_id && $data['district_id'] != $parent->district_id) {
                        throw ValidationException::withMessages(['district_id' => 'Branch must belong to the parent district.']);
                    }
                    $data['outlet_id'] = null;
                    $data['working_unit_type'] = 'Branch';
                }

                if ($level === 'outlet') {
                    if (empty($data['outlet_id'])) {
                        throw ValidationException::withMessages(['outlet_id' => 'An outlet is required for outlet allocations.']);
                    }
                    $outlet = Outlet::query()->findOrFail($data['outlet_id']);
                    if ($parent->branch_id && $outlet->branch_id !== $parent->branch_id) {
                        throw ValidationException::withMessages(['outlet_id' => 'Outlet must belong to the parent branch.']);
                    }
                    $data['branch_id'] = $parent->branch_id;
                    $data['district_id'] = $parent->district_id;
                    $data['working_unit_type'] = 'Outlet';
                }
            }

            $data['level'] = $level;

            return KpiAllocation::create($data);
        });
    }

    public static function assignToEmployeeFromAllocation(KpiAllocation $allocation, User $employee, array $overrides = []): EmployeeKpiAssignment
    {
        return DB::transaction(function () use ($allocation, $employee, $overrides) {
            if (! $employee->supervisor_id) {
                throw ValidationException::withMessages([
                    'employee_id' => 'Employee must have an assigned supervisor before KPI assignment.',
                ]);
            }

            $allocationLevel = strtolower((string) $allocation->level);
            $employeeUnit = strtolower((string) ($employee->working_unit_type ?: 'branch'));

            if (! in_array($allocationLevel, ['branch', 'outlet', $employeeUnit], true)) {
                throw ValidationException::withMessages([
                    'kpi_allocation_id' => 'Individual KPIs must come from the employee working-unit allocation.',
                ]);
            }

            $employee->loadMissing('outlet');

            $outletId = $overrides['outlet_id'] ?? $employee->outlet_id;
            $branchId = $overrides['branch_id'] ?? $employee->branch_id ?? $allocation->branch_id;
            $workingUnitType = $overrides['working_unit_type'] ?? $employee->working_unit_type;

            if ($allocation->outlet_id && $outletId && (int) $allocation->outlet_id !== (int) $outletId) {
                throw ValidationException::withMessages([
                    'outlet_id' => 'Outlet does not match the KPI allocation outlet.',
                ]);
            }

            if ($allocation->branch_id && $branchId && (int) $allocation->branch_id !== (int) $branchId) {
                throw ValidationException::withMessages([
                    'branch_id' => 'Branch does not match the KPI allocation branch.',
                ]);
            }

            if ($outletId) {
                $outlet = Outlet::query()->findOrFail($outletId);

                if ($outlet->branch_id && $branchId && $outlet->branch_id !== $branchId) {
                    throw ValidationException::withMessages([
                        'outlet_id' => 'Selected outlet does not belong to the employee branch.',
                    ]);
                }
                if ($outlet->code && $outlet->branch && $outlet->code !== $outlet->branch->code) {
                    throw ValidationException::withMessages([
                        'outlet_id' => 'Outlet code must match the main branch code.',
                    ]);
                }
                $workingUnitType = 'Outlet';
            }

            $assigned = (float) EmployeeKpiAssignment::query()
                ->where('kpi_allocation_id', $allocation->id)
                ->where('id', '!=', $overrides['id'] ?? 0)
                ->sum('target_value');

            $target = (float) ($overrides['target_value'] ?? $allocation->target_value);
            if (($assigned + $target) > (float) $allocation->target_value) {
                throw ValidationException::withMessages([
                    'target_value' => 'Employee assignment exceeds branch allocation target.',
                ]);
            }

            return EmployeeKpiAssignment::create(array_merge([
                'kpi_allocation_id' => $allocation->id,
                'kpi_id' => $allocation->kpi_id,
                'employee_id' => $employee->id,
                'branch_id' => $branchId,
                'outlet_id' => $outletId,
                'working_unit_type' => $workingUnitType,
                'district_id' => $employee->district_id ?? $allocation->district_id,
                'assigned_by' => auth()->id(),
                'period_type' => $allocation->period_type,
                'period_start' => $allocation->period_start,
                'period_end' => $allocation->period_end,
                'target_value' => $target,
                'weight_percent' => $allocation->weight_percent,
                'is_active' => true,
            ], $overrides));
        });
    }

    public static function suggestTemplatesForPosition(?int $jobPositionId)
    {
        if (! $jobPositionId) {
            return collect();
        }

        return PositionKpiTemplate::query()
            ->with('kpi')
            ->where('job_position_id', $jobPositionId)
            ->where('is_active', true)
            ->get();
    }

    public static function suggestTemplatesForEmployee(User $employee)
    {
        $employee->loadMissing('currentEmployeePosition.jobPosition');

        $jobPositionId = $employee->currentEmployeePosition?->job_position_id
            ?? $employee->job_position_id;

        return self::suggestTemplatesForPosition($jobPositionId);
    }

    protected static function assertCanManageLevel(string $level): void
    {
        $user = auth()->user();

        if (! $user || $user->isRoot()) {
            return;
        }

        $allowedRoles = self::LEVEL_ROLES[$level] ?? [];

        if (! $user->hasAnyRole($allowedRoles)) {
            throw ValidationException::withMessages([
                'level' => 'You are not allowed to manage targets at this level.',
            ]);
        }
    }
}
