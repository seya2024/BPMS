<?php

namespace App\Services;

use App\Models\WorkingCalendar;
use App\Models\WorkingCalendarHoliday;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KpiTargetDistributionService
{
    public function resolveCalendar(?int $branchId): ?WorkingCalendar
    {
        return WorkingCalendar::forBranch($branchId);
    }

    /** @return array<int,string> lower-case day names like sunday */
    public function weekendDays(?WorkingCalendar $calendar): array
    {
        $days = $calendar?->weekend_days;
        if (is_array($days) && !empty($days)) {
            return array_values(array_map(fn ($d) => strtolower((string) $d), $days));
        }
        // Default: exclude Sunday only (banking context; configurable per calendar)
        return ['sunday'];
    }

    public function isWorkingDay(Carbon $date, ?int $branchId = null, ?WorkingCalendar $calendar = null): bool
    {
        $calendar ??= $this->resolveCalendar($branchId);
        $weekendDays = $this->weekendDays($calendar);
        $dayName = strtolower($date->format('l'));
        if (in_array($dayName, $weekendDays, true)) {
            return false;
        }

        $dateStr = $date->toDateString();

        // Calendar holidays
        if ($calendar) {
            $holiday = $calendar->holidays()
                ->whereDate('holiday_date', $dateStr)
                ->exists();
            if ($holiday) return false;
        }

        // Legacy/global holidays table fallback
        try {
            if (Schema::hasTable('holidays')) {
                $exists = DB::table('holidays')->whereDate('date', $dateStr)->exists();
                if ($exists) return false;
            }
        } catch (\Throwable $e) {
            // ignore
        }

        return true;
    }

    public function workingDays(Carbon $start, Carbon $end, ?int $branchId = null, ?WorkingCalendar $calendar = null): Collection
    {
        $calendar ??= $this->resolveCalendar($branchId);
        $days = collect();
        $cursor = $start->copy()->startOfDay();
        $end = $end->copy()->startOfDay();
        while ($cursor->lte($end)) {
            if ($this->isWorkingDay($cursor, $branchId, $calendar)) {
                $days->push($cursor->copy());
            }
            $cursor->addDay();
        }
        return $days;
    }

    public function countWorkingDays(Carbon $start, Carbon $end, ?int $branchId = null): int
    {
        return $this->workingDays($start, $end, $branchId)->count();
    }

    /**
     * Distribute total across N buckets so sum equals total exactly.
     * @return array<int,float>
     */
    public function distributeEqual(float $total, int $count, int $precision = 2): array
    {
        if ($count <= 0) return [];
        $factor = (int) pow(10, $precision);
        $totalUnits = (int) round($total * $factor);
        $base = intdiv($totalUnits, $count);
        $rem = $totalUnits % $count;
        $result = [];
        for ($i = 0; $i < $count; $i++) {
            $units = $base + ($i < $rem ? 1 : 0);
            $result[] = $units / $factor;
        }
        return $result;
    }

    /**
     * Distribute by weights (same length as $count groups) then split equally inside each group.
     * $weights keys correspond to group keys ordered as provided.
     */
    public function distributeWeighted(float $total, array $groupSizes, array $weights, int $precision = 2): array
    {
        $count = array_sum($groupSizes);
        if ($count <= 0) return [];
        $factor = (int) pow(10, $precision);
        $totalUnits = (int) round($total * $factor);

        $weightSum = 0.0;
        foreach ($groupSizes as $k => $size) {
            $weightSum += ((float) ($weights[$k] ?? 1)) * max($size, 0);
        }
        if ($weightSum <= 0) return $this->distributeEqual($total, $count, $precision);

        $allocations = [];
        $assigned = 0;
        $keys = array_keys($groupSizes);
        $lastKey = end($keys);

        foreach ($groupSizes as $k => $size) {
            if ($size <= 0) { $allocations[$k] = []; continue; }
            if ($k === $lastKey) {
                $groupUnits = $totalUnits - $assigned;
            } else {
                $groupUnits = (int) round($totalUnits * (((float) ($weights[$k] ?? 1)) * $size / $weightSum));
            }
            $assigned += $groupUnits;
            $base = intdiv($groupUnits, $size);
            $rem = $groupUnits % $size;
            $group = [];
            for ($i = 0; $i < $size; $i++) {
                $units = $base + ($i < $rem ? 1 : 0);
                $group[] = $units / $factor;
            }
            $allocations[$k] = $group;
        }

        // flatten in key order
        $flat = [];
        foreach ($groupSizes as $k => $size) {
            foreach (($allocations[$k] ?? []) as $v) $flat[] = $v;
        }
        return $flat;
    }

    /**
     * Build period rows derived from an annual target.
     * Returns rows with period_type, period_start, period_end, target_value, label.
     */
    public function buildPeriodRows(float $annualTarget, Carbon $fyStart, Carbon $fyEnd, ?int $branchId = null, string $method = 'equal', array $config = []): array
    {
        $calendar = $this->resolveCalendar($branchId);
        $rows = [];

        // Quarterly
        for ($q = 1; $q <= 4; $q++) {
            $pStart = $fyStart->copy()->addMonths(($q - 1) * 3);
            $pEnd = $pStart->copy()->addMonths(3)->subDay()->min($fyEnd);
            $rows[] = [
                'period_type' => 'quarterly',
                'period_start' => $pStart->toDateString(),
                'period_end' => $pEnd->toDateString(),
                'label' => 'Q' . $q,
            ];
        }
        // Monthly
        for ($m = 0; $m < 12; $m++) {
            $pStart = $fyStart->copy()->addMonths($m);
            $pEnd = $pStart->copy()->addMonth()->subDay()->min($fyEnd);
            $rows[] = [
                'period_type' => 'monthly',
                'period_start' => $pStart->toDateString(),
                'period_end' => $pEnd->toDateString(),
                'label' => $pStart->format('M Y'),
            ];
        }
        // Weekly (by 7-day buckets within FY)
        $pStart = $fyStart->copy();
        $w = 1;
        while ($pStart->lte($fyEnd) && $w <= 53) {
            $pEnd = $pStart->copy()->addDays(6)->min($fyEnd);
            $rows[] = [
                'period_type' => 'weekly',
                'period_start' => $pStart->toDateString(),
                'period_end' => $pEnd->toDateString(),
                'label' => 'W' . $w,
            ];
            $pStart = $pEnd->copy()->addDay();
            $w++;
        }
        // Daily (working days only)
        $workingDays = $this->workingDays($fyStart, $fyEnd, $branchId, $calendar);
        foreach ($workingDays as $day) {
            $rows[] = [
                'period_type' => 'daily',
                'period_start' => $day->toDateString(),
                'period_end' => $day->toDateString(),
                'label' => $day->toDateString(),
            ];
        }

        // assign targets
        $byType = collect($rows)->groupBy('period_type');
        $result = [];

        foreach (['quarterly', 'monthly', 'weekly', 'daily'] as $type) {
            $items = $byType->get($type, collect())->values();
            if ($items->isEmpty()) continue;

            if ($type === 'daily') {
                // distribute across actual working days (equal or weighted)
                if ($method === 'weighted_seasonal' && !empty($config['month_weights'])) {
                    // group by month key
                    $groups = [];
                    $sizes = [];
                    $weights = [];
                    foreach ($items as $i => $item) {
                        $month = Carbon::parse($item['period_start'])->format('m');
                        $groups[$month][] = $i;
                        $sizes[$month] = ($sizes[$month] ?? 0) + 1;
                        $weights[$month] = (float) ($config['month_weights'][(int)$month] ?? $config['month_weights'][$month] ?? 1);
                    }
                    // distribute by month groups
                    $factor = 100; $totalUnits = (int) round($annualTarget * $factor);
                    $weightSum = 0.0;
                    foreach ($sizes as $m => $size) { $weightSum += $weights[$m] * $size; }
                    $assigned = 0; $monthUnits = []; $monthKeys = array_keys($sizes); $last = end($monthKeys);
                    foreach ($sizes as $m => $size) {
                        if ($m === $last) $mu = $totalUnits - $assigned;
                        else $mu = (int) round($totalUnits * (($weights[$m] * $size) / max($weightSum,1)));
                        $assigned += $mu; $monthUnits[$m] = $mu;
                    }
                    $monthAlloc = [];
                    foreach ($sizes as $m => $size) {
                        $base = intdiv($monthUnits[$m], $size); $rem = $monthUnits[$m] % $size;
                        $arr=[]; for($i=0;$i<$size;$i++){ $arr[] = ($base + ($i < $rem ? 1 : 0)) / $factor; }
                        $monthAlloc[$m] = $arr;
                    }
                    $counters = [];
                    foreach ($items as $item) {
                        $month = Carbon::parse($item['period_start'])->format('m');
                        $idx = $counters[$month] ?? 0;
                        $item['target_value'] = $monthAlloc[$month][$idx] ?? 0;
                        $counters[$month] = $idx + 1;
                        $result[] = $item;
                    }
                } else {
                    $vals = $this->distributeEqual($annualTarget, $items->count());
                    foreach ($items as $i => $item) {
                        $item['target_value'] = $vals[$i] ?? 0;
                        $result[] = $item;
                    }
                }
                continue;
            }

            // quarterly/monthly/weekly: distribute annual across these periods by working-day weight
            $periodWorkingDays = [];
            foreach ($items as $item) {
                $periodWorkingDays[] = $this->countWorkingDays(Carbon::parse($item['period_start']), Carbon::parse($item['period_end']), $branchId);
            }
            $totalWd = array_sum($periodWorkingDays);
            if ($totalWd <= 0) {
                $vals = $this->distributeEqual($annualTarget, $items->count());
            } else {
                // allocate by working days in period (proportional, exact sum)
                $factor = 100; $totalUnits = (int) round($annualTarget * $factor);
                $assigned = 0; $vals = [];
                $lastIndex = count($items) - 1;
                foreach ($items as $i => $item) {
                    if ($i === $lastIndex) {
                        $units = $totalUnits - $assigned;
                    } else {
                        $units = (int) round($totalUnits * ($periodWorkingDays[$i] / $totalWd));
                        $assigned += $units;
                    }
                    $vals[] = $units / $factor;
                }
            }

            foreach ($items as $i => $item) {
                $item['target_value'] = $vals[$i] ?? 0;
                $result[] = $item;
            }
        }

        return $result;
    }
}
