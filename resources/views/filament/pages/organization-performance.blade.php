<x-filament-panels::page>
    @php
        $summary = $this->getSummary();
        $searchPlaceholder = $branchId ? 'Search employee name, number, or position...' : ($districtId ? 'Search branch name or code...' : 'Search district name...');
        $levelLabel = $branchId ? 'Branch View' : ($districtId ? 'District View' : 'Organization View');
        $districtCards = $this->getDistrictCards();
        $districtGroups = $districtCards->groupBy(fn ($d) => $d->location_type ?: 'Other');
        $selectedDistrict = $this->getSelectedDistrict();
        $selectedBranch = $this->getSelectedBranch();
        $statIcons = ['heroicon-o-building-office-2','heroicon-o-users','heroicon-o-chart-bar','heroicon-o-clock'];
    @endphp

    <div class="space-y-6">
        <div class="rounded-2xl border border-gray-200 bg-gradient-to-r from-slate-50 via-white to-blue-50 p-5 shadow-sm dark:border-white/10 dark:from-gray-900 dark:via-gray-900 dark:to-gray-800">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-300">
                        <x-filament::icon icon="heroicon-m-squares-2x2" class="h-4 w-4" />
                        {{ $levelLabel }}
                    </div>
                    <h2 class="mt-3 text-xl font-bold tracking-tight text-gray-950 dark:text-white">
                        {{ $branchId ? ($selectedBranch?->name ?? 'Branch') : ($districtId ? ($selectedDistrict?->name ?? 'District') : 'Organization performance overview') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ $this->getSubheading() }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <x-filament::button size="sm" :color="$districtId ? 'gray' : 'primary'" :outlined="(bool) $districtId" icon="heroicon-m-building-office-2" wire:click="clearDistrict">Districts</x-filament::button>
                    @if($districtId)
                        <x-filament::icon icon="heroicon-m-chevron-right" class="h-4 w-4 text-gray-400" />
                        <x-filament::button size="sm" :color="$branchId ? 'gray' : 'primary'" :outlined="(bool) $branchId" icon="heroicon-m-map-pin" wire:click="clearBranch">
                            {{ $selectedDistrict?->name ?? 'District' }}
                        </x-filament::button>
                    @endif
                    @if($branchId)
                        <x-filament::icon icon="heroicon-m-chevron-right" class="h-4 w-4 text-gray-400" />
                        <x-filament::button size="sm" color="primary" icon="heroicon-m-building-storefront" disabled>{{ $selectedBranch?->name ?? 'Branch' }}</x-filament::button>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($summary as $i => $stat)
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</div>
                            <div class="mt-2 text-2xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $stat['value'] }}</div>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-2 text-gray-500 ring-1 ring-gray-200 dark:bg-white/5 dark:text-gray-300 dark:ring-white/10">
                            <x-filament::icon :icon="$statIcons[$i] ?? 'heroicon-o-chart-bar'" class="h-5 w-5" />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-900">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-950 dark:text-white">Browse performance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Drill down from districts to branches to employees.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    @if(! $districtId)
                        <div class="flex flex-wrap gap-2">
                            @foreach(['all' => 'All', 'City' => 'City', 'Upcountry' => 'Upcountry'] as $value => $label)
                                <x-filament::button size="sm" :color="$locationType === $value ? 'primary' : 'gray'" :outlined="$locationType !== $value" wire:click="setLocationType('{{ $value }}')">{{ $label }}</x-filament::button>
                            @endforeach
                        </div>
                    @endif
                    <div class="w-full sm:w-80">
                        <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass">
                            <x-filament::input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ $searchPlaceholder }}" />
                        </x-filament::input.wrapper>
                    </div>
                </div>
            </div>
        </div>

        @if(! $districtId)
            @forelse($districtGroups as $locationTypeName => $districts)
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-gray-950 dark:text-white">{{ $locationTypeName }} Districts</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $districts->count() }} district(s)</p>
                        </div>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                        @foreach($districts as $district)
                            @php
                                $score = (float) $district->avg_score;
                                $scoreColor = $score >= 90 ? 'success' : ($score >= 70 ? 'primary' : ($score > 0 ? 'warning' : 'gray'));
                            @endphp
                            <div wire:key="district-{{ $district->id }}" class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-white/10 dark:bg-gray-900">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="truncate text-base font-semibold text-gray-950 dark:text-white">{{ $district->name }}</div>
                                        <div class="mt-1 inline-flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                                            <x-filament::icon icon="heroicon-m-map-pin" class="h-3.5 w-3.5" />{{ $district->location_type ?: 'District' }}
                                        </div>
                                    </div>
                                    <x-filament::badge :color="$scoreColor">{{ number_format($score, 1) }}%</x-filament::badge>
                                </div>
                                <div class="mt-5 grid grid-cols-2 gap-3">
                                    <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-white/5"><div class="text-xs text-gray-500 dark:text-gray-400">Branches</div><div class="mt-1 font-semibold text-gray-950 dark:text-white">{{ $district->branches_count }}</div></div>
                                    <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-white/5"><div class="text-xs text-gray-500 dark:text-gray-400">Employees</div><div class="mt-1 font-semibold text-gray-950 dark:text-white">{{ $district->employees_count }}</div></div>
                                    <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-white/5"><div class="text-xs text-gray-500 dark:text-gray-400">Reports</div><div class="mt-1 font-semibold text-gray-950 dark:text-white">{{ $district->reports_count }}</div></div>
                                    <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-white/5"><div class="text-xs text-gray-500 dark:text-gray-400">Pending</div><div class="mt-1 font-semibold text-warning-600">{{ $district->pending_count }}</div></div>
                                </div>
                                <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-100 pt-4 dark:border-white/10">
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Approved: <span class="font-semibold text-success-600">{{ $district->approved_count }}</span></div>
                                    <x-filament::button size="sm" color="primary" icon="heroicon-m-arrow-right" icon-position="after" wire:click="selectDistrict({{ $district->id }})">View branches</x-filament::button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center dark:border-white/10 dark:bg-gray-900">
                    <x-filament::icon icon="heroicon-o-map" class="mx-auto h-10 w-10 text-gray-400" />
                    <h3 class="mt-3 text-base font-semibold text-gray-950 dark:text-white">No districts found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Try changing the location filter or search term.</p>
                </div>
            @endforelse

        @elseif(! $branchId)
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div class="border-b border-gray-100 px-5 py-4 dark:border-white/10">
                    <h3 class="text-base font-semibold text-gray-950 dark:text-white">Branches</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Branches under {{ $selectedDistrict?->name ?? 'selected district' }}.</p>
                </div>
                <div class="grid gap-4 p-5 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                    @forelse($this->getBranchCards() as $branch)
                        @php $score = (float) $branch->avg_score; $scoreColor = $score >= 90 ? 'success' : ($score >= 70 ? 'primary' : ($score > 0 ? 'warning' : 'gray')); @endphp
                        <div wire:key="branch-{{ $branch->id }}" class="rounded-2xl border border-gray-200 bg-gray-50/40 p-5 transition hover:-translate-y-0.5 hover:bg-white hover:shadow-md dark:border-white/10 dark:bg-white/5 dark:hover:bg-gray-900">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="truncate text-base font-semibold text-gray-950 dark:text-white">{{ $branch->name }}</div>
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Code: {{ $branch->code ?: '-' }}{{ $branch->sub_branches_count ? ' · Sub-branches: '.$branch->sub_branches_count : '' }}</div>
                                </div>
                                <x-filament::badge :color="$scoreColor">{{ number_format($score, 1) }}%</x-filament::badge>
                            </div>
                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="rounded-xl bg-white px-3 py-2 ring-1 ring-gray-100 dark:bg-gray-900 dark:ring-white/10"><div class="text-xs text-gray-500 dark:text-gray-400">Employees</div><div class="mt-1 font-semibold text-gray-950 dark:text-white">{{ $branch->employees_count }}</div></div>
                                <div class="rounded-xl bg-white px-3 py-2 ring-1 ring-gray-100 dark:bg-gray-900 dark:ring-white/10"><div class="text-xs text-gray-500 dark:text-gray-400">Reports</div><div class="mt-1 font-semibold text-gray-950 dark:text-white">{{ $branch->reports_count }}</div></div>
                                <div class="rounded-xl bg-white px-3 py-2 ring-1 ring-gray-100 dark:bg-gray-900 dark:ring-white/10"><div class="text-xs text-gray-500 dark:text-gray-400">Approved</div><div class="mt-1 font-semibold text-success-600">{{ $branch->approved_count }}</div></div>
                                <div class="rounded-xl bg-white px-3 py-2 ring-1 ring-gray-100 dark:bg-gray-900 dark:ring-white/10"><div class="text-xs text-gray-500 dark:text-gray-400">Pending</div><div class="mt-1 font-semibold text-warning-600">{{ $branch->pending_count }}</div></div>
                            </div>
                            <div class="mt-4 flex justify-end border-t border-gray-100 pt-4 dark:border-white/10">
                                <x-filament::button size="sm" color="primary" icon="heroicon-m-arrow-right" icon-position="after" wire:click="selectBranch({{ $branch->id }})">View employees</x-filament::button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-10 text-center">
                            <x-filament::icon icon="heroicon-o-building-storefront" class="mx-auto h-10 w-10 text-gray-400" />
                            <h3 class="mt-3 text-base font-semibold text-gray-950 dark:text-white">No branches found</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Try a different search term.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        @else
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div class="border-b border-gray-100 px-5 py-4 dark:border-white/10">
                    <h3 class="text-base font-semibold text-gray-950 dark:text-white">Employees & Performance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Performance for {{ $selectedBranch?->name ?? 'selected branch' }}.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-white/10">
                        <thead class="bg-gray-50/80 dark:bg-white/5">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Employee</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Position</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Supervisor</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Avg Score</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Reports</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Approved</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Pending</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Latest</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @forelse($this->getBranchEmployees() as $employee)
                                @php
                                    $status = $employee->latest_status;
                                    $statusColor = match($status) { 'final_approved', 'hq_approved' => 'success', 'district_approved', 'supervisor_approved' => 'info', 'pending_supervisor', 'pending_district', 'pending_hq', 'submitted' => 'warning', 'rejected' => 'danger', default => 'gray' };
                                    $score = (float) $employee->avg_score;
                                    $scoreColor = $score >= 90 ? 'success' : ($score >= 70 ? 'primary' : ($score > 0 ? 'warning' : 'gray'));
                                @endphp
                                <tr wire:key="employee-{{ $employee->id }}" class="hover:bg-gray-50/70 dark:hover:bg-white/5">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-950 dark:text-white">{{ $employee->name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $employee->employee_number ?: 'No employee no.' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->position ?: '-' }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->supervisor ?: '-' }}</td>
                                    <td class="px-4 py-3"><x-filament::badge :color="$scoreColor">{{ number_format($score, 1) }}%</x-filament::badge></td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->reports_count }}</td>
                                    <td class="px-4 py-3 font-medium text-success-600">{{ $employee->approved_count }}</td>
                                    <td class="px-4 py-3 font-medium text-warning-600">{{ $employee->pending_count }}</td>
                                    <td class="px-4 py-3">
                                        @if($employee->latest_date)
                                            <div class="text-gray-950 dark:text-white">{{ $employee->latest_date }}</div>
                                            <div class="mt-1 flex items-center gap-2">
                                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ number_format((float) $employee->latest_score, 1) }}%</span>
                                                <x-filament::badge size="sm" :color="$statusColor">{{ str($status)->replace('_', ' ')->title() }}</x-filament::badge>
                                            </div>
                                        @else
                                            <span class="text-gray-400">No report</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-12 text-center">
                                        <x-filament::icon icon="heroicon-o-users" class="mx-auto h-10 w-10 text-gray-400" />
                                        <div class="mt-3 font-medium text-gray-950 dark:text-white">No employees found</div>
                                        <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">Try a different search term.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
