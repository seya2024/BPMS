<x-filament-panels::page>
    @php
        $summary = $this->getSummary();
        $searchPlaceholder = $branchId ? 'Search employee name, number, or position...' : ($districtId ? 'Search branch name or code...' : 'Search district name...');
        $levelLabel = $branchId ? 'Branch View' : ($districtId ? 'District View' : 'Organization View');
        $districtCards = $this->getDistrictCards();
        $districtGroups = $districtCards->groupBy(fn ($d) => $d->location_type ?: 'Other');
    @endphp

    <div class="space-y-6">
        {{-- Summary --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($summary as $stat)
                <x-filament::card>
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</div>
                    <div class="mt-2 text-2xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $stat['value'] }}</div>
                </x-filament::card>
            @endforeach
        </div>

        {{-- Navigation / filters --}}
        <x-filament::card>
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <x-filament::button size="sm" :color="$districtId ? 'gray' : 'primary'" :outlined="(bool) $districtId" icon="heroicon-m-building-office-2" wire:click="clearDistrict">
                        Districts
                    </x-filament::button>

                    @if($districtId)
                        <x-filament::icon icon="heroicon-m-chevron-right" class="h-4 w-4 text-gray-400" />
                        <x-filament::button size="sm" :color="$branchId ? 'gray' : 'primary'" :outlined="(bool) $branchId" icon="heroicon-m-map-pin" wire:click="clearBranch">
                            {{ $this->getSelectedDistrict()?->name ?? 'District' }}
                        </x-filament::button>
                    @endif

                    @if($branchId)
                        <x-filament::icon icon="heroicon-m-chevron-right" class="h-4 w-4 text-gray-400" />
                        <x-filament::button size="sm" color="primary" icon="heroicon-m-building-storefront" disabled>
                            {{ $this->getSelectedBranch()?->name ?? 'Branch' }}
                        </x-filament::button>
                    @endif
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    @if(! $districtId)
                        <div class="flex flex-wrap gap-2">
                            @foreach(['all' => 'All', 'City' => 'City', 'Upcountry' => 'Upcountry'] as $value => $label)
                                <x-filament::button size="sm" :color="$locationType === $value ? 'primary' : 'gray'" :outlined="$locationType !== $value" wire:click="setLocationType('{{ $value }}')">
                                    {{ $label }}
                                </x-filament::button>
                            @endforeach
                        </div>
                    @endif

                    <div class="w-full sm:w-80">
                        <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass">
                            <x-filament::input
                                type="text"
                                wire:model.live.debounce.300ms="search"
                                placeholder="{{ $searchPlaceholder }}"
                            />
                        </x-filament::input.wrapper>
                    </div>
                </div>
            </div>
        </x-filament::card>

        @if(! $districtId)
            {{-- Districts organized by location type --}}
            @forelse($districtGroups as $locationTypeName => $districts)
                <x-filament::section :heading="$locationTypeName . ' Districts'" :description="'Districts under ' . $locationTypeName . ' location type.'" collapsible>
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                        @foreach($districts as $district)
                            @php
                                $score = (float) $district->avg_score;
                                $scoreColor = $score >= 90 ? 'success' : ($score >= 70 ? 'primary' : ($score > 0 ? 'warning' : 'gray'));
                            @endphp
                            <div wire:key="district-{{ $district->id }}" class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-950/40">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="truncate text-base font-semibold text-gray-950 dark:text-white">{{ $district->name }}</div>
                                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $district->location_type ?: 'District' }}</div>
                                    </div>
                                    <x-filament::badge :color="$scoreColor">{{ number_format($score, 1) }}%</x-filament::badge>
                                </div>

                                <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                    <div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Branches</div>
                                        <div class="font-semibold text-gray-950 dark:text-white">{{ $district->branches_count }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Employees</div>
                                        <div class="font-semibold text-gray-950 dark:text-white">{{ $district->employees_count }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Reports</div>
                                        <div class="font-semibold text-gray-950 dark:text-white">{{ $district->reports_count }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Pending</div>
                                        <div class="font-semibold text-warning-600">{{ $district->pending_count }}</div>
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-100 pt-4 dark:border-white/10">
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Approved: <span class="font-semibold text-success-600">{{ $district->approved_count }}</span></div>
                                    <x-filament::button size="sm" color="primary" outlined icon="heroicon-m-arrow-right" icon-position="after" wire:click="selectDistrict({{ $district->id }})">
                                        View Branches
                                    </x-filament::button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-filament::section>
            @empty
                <x-filament::card>
                    <div class="py-8 text-center">
                        <x-filament::icon icon="heroicon-o-map" class="mx-auto h-10 w-10 text-gray-400" />
                        <h3 class="mt-3 text-base font-semibold text-gray-950 dark:text-white">No districts found</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Try changing the location filter or search term.</p>
                    </div>
                </x-filament::card>
            @endforelse

        @elseif(! $branchId)
            {{-- Branches --}}
            <x-filament::section heading="Branches" :description="'Branches under ' . ($this->getSelectedDistrict()?->name ?? 'selected district') . '.'">
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                    @forelse($this->getBranchCards() as $branch)
                        @php
                            $score = (float) $branch->avg_score;
                            $scoreColor = $score >= 90 ? 'success' : ($score >= 70 ? 'primary' : ($score > 0 ? 'warning' : 'gray'));
                        @endphp
                        <div wire:key="branch-{{ $branch->id }}" class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-950/40">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="truncate text-base font-semibold text-gray-950 dark:text-white">{{ $branch->name }}</div>
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Code: {{ $branch->code ?: '-' }}{{ $branch->sub_branches_count ? ' • Sub-branches: '.$branch->sub_branches_count : '' }}</div>
                                </div>
                                <x-filament::badge :color="$scoreColor">{{ number_format($score, 1) }}%</x-filament::badge>
                            </div>

                            <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Employees</div>
                                    <div class="font-semibold text-gray-950 dark:text-white">{{ $branch->employees_count }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Reports</div>
                                    <div class="font-semibold text-gray-950 dark:text-white">{{ $branch->reports_count }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Approved</div>
                                    <div class="font-semibold text-success-600">{{ $branch->approved_count }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Pending</div>
                                    <div class="font-semibold text-warning-600">{{ $branch->pending_count }}</div>
                                </div>
                            </div>

                            <div class="mt-4 flex justify-end border-t border-gray-100 pt-4 dark:border-white/10">
                                <x-filament::button size="sm" color="primary" outlined icon="heroicon-m-arrow-right" icon-position="after" wire:click="selectBranch({{ $branch->id }})">
                                    View Employees
                                </x-filament::button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-8 text-center">
                            <x-filament::icon icon="heroicon-o-building-storefront" class="mx-auto h-10 w-10 text-gray-400" />
                            <h3 class="mt-3 text-base font-semibold text-gray-950 dark:text-white">No branches found</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Try a different search term.</p>
                        </div>
                    @endforelse
                </div>
            </x-filament::section>

        @else
            {{-- Employees --}}
            <x-filament::section heading="Employees & Performance" :description="'Branch performance for ' . ($this->getSelectedBranch()?->name ?? 'selected branch') . '.'">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-white/10">
                        <thead class="bg-gray-50 dark:bg-white/5">
                            <tr>
                                <th class="px-3 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Employee</th>
                                <th class="px-3 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Position</th>
                                <th class="px-3 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Supervisor</th>
                                <th class="px-3 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Avg Score</th>
                                <th class="px-3 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Reports</th>
                                <th class="px-3 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Approved</th>
                                <th class="px-3 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Pending</th>
                                <th class="px-3 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">Latest</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                            @forelse($this->getBranchEmployees() as $employee)
                                @php
                                    $status = $employee->latest_status;
                                    $statusColor = match($status) {
                                        'final_approved', 'hq_approved' => 'success',
                                        'district_approved', 'supervisor_approved' => 'info',
                                        'pending_supervisor', 'pending_district', 'pending_hq', 'submitted' => 'warning',
                                        'rejected' => 'danger',
                                        default => 'gray',
                                    };
                                    $score = (float) $employee->avg_score;
                                    $scoreColor = $score >= 90 ? 'success' : ($score >= 70 ? 'primary' : ($score > 0 ? 'warning' : 'gray'));
                                @endphp
                                <tr wire:key="employee-{{ $employee->id }}">
                                    <td class="px-3 py-3">
                                        <div class="font-medium text-gray-950 dark:text-white">{{ $employee->name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $employee->employee_number ?: 'No employee no.' }}</div>
                                    </td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $employee->position ?: '-' }}</td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $employee->supervisor ?: '-' }}</td>
                                    <td class="px-3 py-3">
                                        <x-filament::badge :color="$scoreColor">{{ number_format($score, 1) }}%</x-filament::badge>
                                    </td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $employee->reports_count }}</td>
                                    <td class="px-3 py-3 text-success-600 font-medium">{{ $employee->approved_count }}</td>
                                    <td class="px-3 py-3 text-warning-600 font-medium">{{ $employee->pending_count }}</td>
                                    <td class="px-3 py-3">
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
                                    <td colspan="8" class="px-3 py-10 text-center text-gray-500 dark:text-gray-400">
                                        No employees found for this branch.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
