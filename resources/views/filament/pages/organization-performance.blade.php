<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex flex-wrap items-center gap-2 text-sm">
            <button wire:click="clearDistrict" class="font-medium {{ $districtId ? 'text-primary-600 hover:underline' : 'text-gray-900 dark:text-white' }}">
                Districts
            </button>
            @if($districtId)
                <span class="text-gray-400">/</span>
                <button wire:click="clearBranch" class="font-medium {{ $branchId ? 'text-primary-600 hover:underline' : 'text-gray-900 dark:text-white' }}">
                    {{ $this->getSelectedDistrict()?->name ?? 'District' }}
                </button>
            @endif
            @if($branchId)
                <span class="text-gray-400">/</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ $this->getSelectedBranch()?->name ?? 'Branch' }}</span>
            @endif
        </div>

        @if(! $districtId)
            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All Districts', 'City' => 'City', 'Upcountry' => 'Upcountry'] as $value => $label)
                    <button wire:click="setLocationType('{{ $value }}')" @class([
                        'rounded-lg px-4 py-2 text-sm font-medium border transition',
                        'bg-primary-600 text-white border-primary-600' => $locationType === $value,
                        'bg-white text-gray-700 border-gray-200 hover:border-primary-400 dark:bg-gray-900 dark:text-gray-200 dark:border-white/10' => $locationType !== $value,
                    ])>
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                @foreach($this->getDistrictCards() as $district)
                    <button wire:click="selectDistrict({{ $district->id }})" class="rounded-xl border border-gray-200 bg-white p-5 text-left shadow-sm transition hover:border-primary-500 hover:shadow-md dark:border-white/10 dark:bg-gray-900">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-base font-semibold text-gray-950 dark:text-white">{{ $district->name }}</div>
                                <div class="mt-1 text-xs text-gray-500">District</div>
                            </div>
                            <x-filament::badge color="primary">{{ $district->branches_count }} Branches</x-filament::badge>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div><div class="text-gray-500">Employees</div><div class="font-semibold text-gray-900 dark:text-white">{{ $district->employees_count }}</div></div>
                            <div><div class="text-gray-500">Avg Score</div><div class="font-semibold text-gray-900 dark:text-white">{{ number_format($district->avg_score, 2) }}%</div></div>
                            <div><div class="text-gray-500">Reports</div><div class="font-semibold text-gray-900 dark:text-white">{{ $district->reports_count }}</div></div>
                            <div><div class="text-gray-500">Pending</div><div class="font-semibold text-warning-600">{{ $district->pending_count }}</div></div>
                        </div>
                        <div class="mt-4 text-xs text-primary-600">Click to view branches →</div>
                    </button>
                @endforeach
            </div>
        @elseif(! $branchId)
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                @foreach($this->getBranchCards() as $branch)
                    <button wire:click="selectBranch({{ $branch->id }})" class="rounded-xl border border-gray-200 bg-white p-5 text-left shadow-sm transition hover:border-primary-500 hover:shadow-md dark:border-white/10 dark:bg-gray-900">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-base font-semibold text-gray-950 dark:text-white">{{ $branch->name }}</div>
                                <div class="mt-1 text-xs text-gray-500">Code: {{ $branch->code }}{{ $branch->sub_branches_count ? ' • Sub-branches: '.$branch->sub_branches_count : '' }}</div>
                            </div>
                            <x-filament::badge color="info">{{ $branch->employees_count }} Staff</x-filament::badge>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div><div class="text-gray-500">Avg Score</div><div class="font-semibold text-gray-900 dark:text-white">{{ number_format($branch->avg_score, 2) }}%</div></div>
                            <div><div class="text-gray-500">Reports</div><div class="font-semibold text-gray-900 dark:text-white">{{ $branch->reports_count }}</div></div>
                            <div><div class="text-gray-500">Approved</div><div class="font-semibold text-success-600">{{ $branch->approved_count }}</div></div>
                            <div><div class="text-gray-500">Pending</div><div class="font-semibold text-warning-600">{{ $branch->pending_count }}</div></div>
                        </div>
                        <div class="mt-4 text-xs text-primary-600">Click to view employees & performance →</div>
                    </button>
                @endforeach
            </div>
        @else
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div class="border-b border-gray-200 px-4 py-3 dark:border-white/10">
                    <h3 class="text-base font-semibold text-gray-950 dark:text-white">Employees & Performance</h3>
                    <p class="text-sm text-gray-500">Branch performance includes sub-branch/outlet reports assigned to this main branch.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-white/10 text-sm">
                        <thead class="bg-gray-50 dark:bg-white/5">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Employee</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Position</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Supervisor</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Avg Score</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Reports</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Approved</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Pending</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Latest</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                            @forelse($this->getBranchEmployees() as $employee)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $employee->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $employee->employee_number }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->position ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->supervisor ?? '-' }}</td>
                                    <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white">{{ number_format($employee->avg_score, 2) }}%</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->reports_count }}</td>
                                    <td class="px-4 py-3 text-success-600">{{ $employee->approved_count }}</td>
                                    <td class="px-4 py-3 text-warning-600">{{ $employee->pending_count }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">
                                        @if($employee->latest_date)
                                            <div>{{ $employee->latest_date }}</div>
                                            <div class="text-xs text-gray-500">{{ $employee->latest_score }}% • {{ $employee->latest_status }}</div>
                                        @else
                                            <span class="text-gray-400">No report</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">No employees found for this branch.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
