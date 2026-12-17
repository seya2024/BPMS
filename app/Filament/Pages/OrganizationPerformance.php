<?php

namespace App\Filament\Pages;

use App\Models\Branch;
use App\Models\DailyPerformanceReport;
use App\Models\District;
use App\Models\User;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;

class OrganizationPerformance extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?string $navigationLabel = 'Org Performance';
    protected static ?string $title = 'Organization Performance';
    protected static string|\UnitEnum|null $navigationGroup = 'Reports & Analytics';
    protected static ?int $navigationSort = 2;
    protected string $view = 'filament.pages.organization-performance';

    public ?int $districtId = null;
    public ?int $branchId = null;
    public string $locationType = 'all';
    public string $search = '';

    public function mount(): void
    {
        $this->districtId = request()->integer('district_id') ?: null;
        $this->branchId = request()->integer('branch_id') ?: null;
        $this->locationType = request()->get('location_type', 'all');
    }

    public function getHeading(): string|Htmlable
    {
        if ($this->branchId) {
            $branch = Branch::with('district')->find($this->branchId);
            return ($branch?->name ?? 'Branch') . ' — Employee Performance';
        }
        if ($this->districtId) {
            $district = District::find($this->districtId);
            return ($district?->name ?? 'District') . ' — Branch Performance';
        }

        return 'Organization Performance';
    }

    public function getSubheading(): ?string
    {
        if ($this->branchId) {
            return 'Review employee performance, reports, and approval status for the selected branch.';
        }
        if ($this->districtId) {
            return 'Drill down into branches and compare performance across the selected district.';
        }

        return 'Monitor district, branch, and employee performance from one view.';
    }

    public function selectDistrict(int $districtId): void
    {
        $this->districtId = $districtId;
        $this->branchId = null;
        $this->search = '';
    }

    public function selectBranch(int $branchId): void
    {
        $this->branchId = $branchId;
        $this->search = '';
    }

    public function clearBranch(): void
    {
        $this->branchId = null;
        $this->search = '';
    }

    public function clearDistrict(): void
    {
        $this->districtId = null;
        $this->branchId = null;
        $this->search = '';
    }

    public function setLocationType(string $type): void
    {
        $this->locationType = $type;
        $this->districtId = null;
        $this->branchId = null;
        $this->search = '';
    }

    public function updatedSearch(): void
    {
        // Livewire re-render.
    }

    public function getDistrictCards(): Collection
    {
        $search = trim($this->search);

        return District::query()
            ->when($this->locationType !== 'all', fn ($q) => $q->where('location_type', $this->locationType))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->withCount('branches')
            ->orderBy('location_type')
            ->orderBy('name')
            ->get()
            ->map(function (District $district) {
                $branchIds = Branch::where('district_id', $district->id)->pluck('id');
                $reports = DailyPerformanceReport::query()->whereIn('branch_id', $branchIds);

                return (object) [
                    'id' => $district->id,
                    'name' => $district->name,
                    'location_type' => $district->location_type,
                    'branches_count' => $district->branches_count,
                    'employees_count' => User::where('district_id', $district->id)->count(),
                    'avg_score' => round((float) (clone $reports)->avg('overall_score'), 2),
                    'reports_count' => (clone $reports)->count(),
                    'approved_count' => (clone $reports)->where('status', 'final_approved')->count(),
                    'pending_count' => (clone $reports)->whereIn('status', ['pending_supervisor', 'pending_district', 'pending_hq'])->count(),
                ];
            });
    }

    public function getBranchCards(): Collection
    {
        if (! $this->districtId) {
            return collect();
        }

        $search = trim($this->search);

        return Branch::query()
            ->where('district_id', $this->districtId)
            ->whereNull('parent_branch_id')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->withCount(['subBranches'])
            ->orderBy('name')
            ->get()
            ->map(function (Branch $branch) {
                $reports = DailyPerformanceReport::query()->where('branch_id', $branch->id);

                return (object) [
                    'id' => $branch->id,
                    'name' => $branch->name,
                    'code' => $branch->code,
                    'sub_branches_count' => $branch->sub_branches_count,
                    'employees_count' => User::where('branch_id', $branch->id)->count(),
                    'avg_score' => round((float) (clone $reports)->avg('overall_score'), 2),
                    'reports_count' => (clone $reports)->count(),
                    'approved_count' => (clone $reports)->where('status', 'final_approved')->count(),
                    'pending_count' => (clone $reports)->whereIn('status', ['pending_supervisor', 'pending_district', 'pending_hq'])->count(),
                ];
            });
    }

    public function getBranchEmployees(): Collection
    {
        if (! $this->branchId) {
            return collect();
        }

        $search = trim($this->search);

        return User::query()
            ->where('branch_id', $this->branchId)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%")
                        ->orWhere('job_title', 'like', "%{$search}%");
                });
            })
            ->with(['jobPosition', 'supervisor'])
            ->orderBy('name')
            ->get()
            ->map(function (User $employee) {
                $reports = DailyPerformanceReport::query()->where('employee_id', $employee->id);
                $latest = (clone $reports)->latest('business_date')->first();

                return (object) [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'employee_number' => $employee->employee_number,
                    'position' => $employee->jobPosition?->name ?? $employee->job_title,
                    'supervisor' => $employee->supervisor?->name,
                    'avg_score' => round((float) (clone $reports)->avg('overall_score'), 2),
                    'reports_count' => (clone $reports)->count(),
                    'approved_count' => (clone $reports)->where('status', 'final_approved')->count(),
                    'pending_count' => (clone $reports)->whereIn('status', ['pending_supervisor', 'pending_district', 'pending_hq'])->count(),
                    'latest_date' => $latest?->business_date?->format('Y-m-d'),
                    'latest_score' => $latest?->overall_score,
                    'latest_status' => $latest?->status,
                ];
            });
    }

    public function getSummary(): array
    {
        if ($this->branchId) {
            $employees = $this->getBranchEmployees();
            return [
                ['label' => 'Employees', 'value' => $employees->count(), 'tone' => 'primary'],
                ['label' => 'Avg Score', 'value' => number_format((float) $employees->avg('avg_score'), 2) . '%', 'tone' => 'success'],
                ['label' => 'Reports', 'value' => (int) $employees->sum('reports_count'), 'tone' => 'gray'],
                ['label' => 'Pending', 'value' => (int) $employees->sum('pending_count'), 'tone' => 'warning'],
            ];
        }

        if ($this->districtId) {
            $branches = $this->getBranchCards();
            return [
                ['label' => 'Branches', 'value' => $branches->count(), 'tone' => 'primary'],
                ['label' => 'Employees', 'value' => (int) $branches->sum('employees_count'), 'tone' => 'gray'],
                ['label' => 'Avg Score', 'value' => number_format((float) $branches->avg('avg_score'), 2) . '%', 'tone' => 'success'],
                ['label' => 'Pending', 'value' => (int) $branches->sum('pending_count'), 'tone' => 'warning'],
            ];
        }

        $districts = $this->getDistrictCards();
        return [
            ['label' => 'Districts', 'value' => $districts->count(), 'tone' => 'primary'],
            ['label' => 'Branches', 'value' => (int) $districts->sum('branches_count'), 'tone' => 'gray'],
            ['label' => 'Employees', 'value' => (int) $districts->sum('employees_count'), 'tone' => 'gray'],
            ['label' => 'Pending', 'value' => (int) $districts->sum('pending_count'), 'tone' => 'warning'],
        ];
    }

    public function getSelectedDistrict(): ?District
    {
        return $this->districtId ? District::find($this->districtId) : null;
    }

    public function getSelectedBranch(): ?Branch
    {
        return $this->branchId ? Branch::with('district')->find($this->branchId) : null;
    }
}
