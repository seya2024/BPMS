<x-filament-panels::page>
    @php
        $summary = $this->getSummary();
        $searchPlaceholder = $branchId ? 'Search employee name, number, or position...' : ($districtId ? 'Search branch name or code...' : 'Search district name...');
        $levelLabel = $branchId ? 'Branch View' : ($districtId ? 'District View' : 'Organization View');
    @endphp

    <div class="space-y-6">
        {{-- Hero / context --}}
        <div class="relative overflow-hidden rounded-2xl border border-primary-200/60 bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 p-6 text-white shadow-lg dark:border-primary-500/20">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
            <div class="absolute -bottom-8 left-1/3 h-32 w-32 rounded-full bg-cyan-300/10 blur-2xl"></div>
            <div class="relative flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 ring-white/15">
                        <x-filament::icon icon="heroicon-m-chart-bar-square" class="h-4 w-4" />
                        {{ $levelLabel }}
                    </div>
                    <p class="mt-3 text-sm text-primary-100/90 sm:text-base">
                        {{ $this->getSubheading() }}
                    </p>
                    <p class="mt-2 text-xs text-primary-100/70">Click a card to drill down. Use search to quickly find {{ $branchId ? 'employees' : ($districtId ? 'branches' : 'districts') }}.</p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:min-w-[420px]">
                    @foreach($summary as $stat)
                        <div class="rounded-xl bg-white/10 px-4 py-3 ring-1 ring-white/15 backdrop-blur-sm">
                            <div class="text-[11px] font-semibold uppercase tracking-wide text-primary-100/80">{{ $stat['label'] }}</div>
                            <div class="mt-1 text-xl font-bold text-white">{{ $stat['value'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Breadcrumb + actions --}}
        <div class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-900 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <button wire:click="clearDistrict" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 font-medium transition {{ $districtId ? 'text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-500/10' : 'bg-primary-50 text-primary-700 dark:bg-primary-500/10 dark:text-primary-400' }}">
                    <x-filament::icon icon="heroicon-m-building-office-2" class="h-4 w-4" />
                    Districts
                </button>
                @if($districtId)
                    <x-filament::icon icon="heroicon-m-chevron-right" class="h-4 w-4 text-gray-400" />
                    <button wire:click="clearBranch" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 font-medium transition {{ $branchId ? 'text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-500/10' : 'bg-primary-50 text-primary-700 dark:bg-primary-500/10 dark:text-primary-400' }}">
                        <x-filament::icon icon="heroicon-m-map-pin" class="h-4 w-4" />
                        {{ $this->getSelectedDistrict()?->name ?? 'District' }}
                    </button>
                @endif
                @if($branchId)
                    <x-filament::icon icon="heroicon-m-chevron-right" class="h-4 w-4 text-gray-400" />
                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-primary-50 px-2.5 py-1.5 font-medium text-primary-700 dark:bg-primary-500/10 dark:text-primary-400">
                        <x-filament::icon icon="heroicon-m-building-storefront" class="h-4 w-4" />
                        {{ $this->getSelectedBranch()?->name ?? 'Branch' }}
                    </span>
                @endif
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                @if(! $districtId)
                    <div class="inline-flex rounded-xl border border-gray-200 bg-gray-50 p-1 dark:border-white/10 dark:bg-white/5">
                        @foreach(['all' => 'All', 'City' => 'City', 'Upcountry' => 'Upcountry'] as $value => $label)
                            <button wire:click="setLocationType('{{ $value }}')" @class([
                                'rounded-lg px-3 py-2 text-sm font-semibold transition',
                                'bg-white text-primary-700 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:text-primary-400 dark:ring-white/10' => $locationType === $value,
                                'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white' => $locationType !== $value,
                            ])>
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="relative w-full sm:w-80">
                    <x-filament::icon icon="heroicon-m-magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="{{ $searchPlaceholder }}"
                        class="block w-full rounded-xl border-gray-200 bg-white py-2.5 pl-9 pr-3 text-sm shadow-sm outline-none ring-0 placeholder:text-gray-400 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                    />
                </div>
            </div>
        </div>

        @if(! $districtId)
            {{-- District cards --}}
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                @forelse($this->getDistrictCards() as $district)
                    @php
                        $score = (float) $district->avg_score;
                        $scoreColor = $score >= 90 ? 'text-success-600' : ($score >= 70 ? 'text-primary-600' : ($score > 0 ? 'text-warning-600' : 'text-gray-400'));
                        $barColor = $score >= 90 ? 'bg-success-500' : ($score >= 70 ? 'bg-primary-500' : ($score > 0 ? 'bg-warning-500' : 'bg-gray-300'));
                    @endphp
                    <button wire:click="selectDistrict({{ $district->id }})" class="group rounded-2xl border border-gray-200 bg-white p-5 text-left shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-primary-400 hover:shadow-lg dark:border-white/10 dark:bg-gray-900">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary-50 text-primary-600 ring-1 ring-primary-100 dark:bg-primary-500/10 dark:text-primary-400 dark:ring-primary-500/20">
                                    <x-filament::icon icon="heroicon-o-map" class="h-5 w-5" />
                                </div>
                                <div>
                                    <div class="text-base font-semibold text-gray-950 dark:text-white">{{ $district->name }}</div>
                                    <div class="mt-1 flex items-center gap-2">
                                        <span class="text-xs text-gray-500">District</span>
                                        @if($district->location_type)
                                            <x-filament::badge size="sm" :color="$district->location_type === 'City' ? 'info' : 'gray'">{{ $district->location_type }}</x-filament::badge>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-medium text-gray-500">Avg score</div>
                                <div class="mt-1 text-lg font-bold {{ $scoreColor }}">{{ number_format($score, 1) }}%</div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-white/10">
                                <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(max($score, 0), 100) }}%"></div>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-white/5">
                                <div class="text-xs text-gray-500">Branches</div>
                                <div class="mt-0.5 font-semibold text-gray-900 dark:text-white">{{ $district->branches_count }}</div>
                            </div>
                            <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-white/5">
                                <div class="text-xs text-gray-500">Employees</div>
                                <div class="mt-0.5 font-semibold text-gray-900 dark:text-white">{{ $district->employees_count }}</div>
                            </div>
                            <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-white/5">
                                <div class="text-xs text-gray-500">Reports</div>
                                <div class="mt-0.5 font-semibold text-gray-900 dark:text-white">{{ $district->reports_count }}</div>
                            </div>
                            <div class="rounded-xl bg-warning-50 px-3 py-2 dark:bg-warning-500/10">
                                <div class="text-xs text-warning-700 dark:text-warning-400">Pending</div>
                                <div class="mt-0.5 font-semibold text-warning-700 dark:text-warning-400">{{ $district->pending_count }}</div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4 dark:border-white/10">
                            <span class="text-xs text-gray-500">Approved: <span class="font-semibold text-success-600">{{ $district->approved_count }}</span></span>
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-primary-600 group-hover:gap-1.5 dark:text-primary-400">
                                View branches
                                <x-filament::icon icon="heroicon-m-arrow-right" class="h-4 w-4" />
                            </span>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center dark:border-white/10 dark:bg-gray-900">
                        <x-filament::icon icon="heroicon-o-map" class="mx-auto h-10 w-10 text-gray-400" />
                        <h3 class="mt-3 text-base font-semibold text-gray-900 dark:text-white">No districts found</h3>
                        <p class="mt-1 text-sm text-gray-500">Try changing the location filter or search term.</p>
                    </div>
                @endforelse
            </div>
        @elseif(! $branchId)
            {{-- Branch cards --}}
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                @forelse($this->getBranchCards() as $branch)
                    @php
                        $score = (float) $branch->avg_score;
                        $scoreColor = $score >= 90 ? 'text-success-600' : ($score >= 70 ? 'text-primary-600' : ($score > 0 ? 'text-warning-600' : 'text-gray-400'));
                        $barColor = $score >= 90 ? 'bg-success-500' : ($score >= 70 ? 'bg-primary-500' : ($score > 0 ? 'bg-warning-500' : 'bg-gray-300'));
                    @endphp
                    <button wire:click="selectBranch({{ $branch->id }})" class="group rounded-2xl border border-gray-200 bg-white p-5 text-left shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-primary-400 hover:shadow-lg dark:border-white/10 dark:bg-gray-900">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-info-50 text-info-600 ring-1 ring-info-100 dark:bg-info-500/10 dark:text-info-400 dark:ring-info-500/20">
                                    <x-filament::icon icon="heroicon-o-building-storefront" class="h-5 w-5" />
                                </div>
                                <div>
                                    <div class="text-base font-semibold text-gray-950 dark:text-white">{{ $branch->name }}</div>
                                    <div class="mt-1 text-xs text-gray-500">Code: {{ $branch->code ?: '-' }}</div>
                                </div>
                            </div>
                            <x-filament::badge color="info">{{ $branch->employees_count }} Staff</x-filament::badge>
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <div class="text-xs text-gray-500">{{ $branch->sub_branches_count ? $branch->sub_branches_count . ' sub-branch(es)' : 'Main branch' }}</div>
                            <div class="text-lg font-bold {{ $scoreColor }}">{{ number_format($score, 1) }}%</div>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-white/10">
                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(max($score, 0), 100) }}%"></div>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-2 text-sm">
                            <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-white/5">
                                <div class="text-[11px] text-gray-500">Reports</div>
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $branch->reports_count }}</div>
                            </div>
                            <div class="rounded-xl bg-success-50 px-3 py-2 dark:bg-success-500/10">
                                <div class="text-[11px] text-success-700 dark:text-success-400">Approved</div>
                                <div class="font-semibold text-success-700 dark:text-success-400">{{ $branch->approved_count }}</div>
                            </div>
                            <div class="rounded-xl bg-warning-50 px-3 py-2 dark:bg-warning-500/10">
                                <div class="text-[11px] text-warning-700 dark:text-warning-400">Pending</div>
                                <div class="font-semibold text-warning-700 dark:text-warning-400">{{ $branch->pending_count }}</div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-end border-t border-gray-100 pt-4 dark:border-white/10">
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-primary-600 group-hover:gap-1.5 dark:text-primary-400">
                                View employees
                                <x-filament::icon icon="heroicon-m-arrow-right" class="h-4 w-4" />
                            </span>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center dark:border-white/10 dark:bg-gray-900">
                        <x-filament::icon icon="heroicon-o-building-storefront" class="mx-auto h-10 w-10 text-gray-400" />
                        <h3 class="mt-3 text-base font-semibold text-gray-900 dark:text-white">No branches found</h3>
                        <p class="mt-1 text-sm text-gray-500">Try a different search term for this district.</p>
                    </div>
                @endforelse
            </div>
        @else
            {{-- Employees table --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div class="flex flex-col gap-2 border-b border-gray-200 px-5 py-4 dark:border-white/10 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-950 dark:text-white">Employees & Performance</h3>
                        <p class="text-sm text-gray-500">Branch performance includes reports assigned to this branch.</p>
                    </div>
                    <x-filament::badge color="primary">{{ $this->getBranchEmployees()->count() }} employee(s)</x-filament::badge>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-white/10">
                        <thead class="bg-gray-50/80 dark:bg-white/5">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Employee</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Position</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Supervisor</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Avg Score</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Reports</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Approved</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Pending</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Latest</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                            @forelse($this->getBranchEmployees() as $employee)
                                @php
                                    $name = $employee->name ?? 'Employee';
                                    $initials = collect(preg_split('/\s+/', trim($name)))->filter()->take(2)->map(fn($p) => mb_strtoupper(mb_substr($p,0,1)))->implode('');
                                    $score = (float) $employee->avg_score;
                                    $scoreColor = $score >= 90 ? 'success' : ($score >= 70 ? 'primary' : ($score > 0 ? 'warning' : 'gray'));
                                    $status = $employee->latest_status;
                                    $statusColor = match($status) {
                                        'final_approved', 'hq_approved' => 'success',
                                        'district_approved', 'supervisor_approved' => 'info',
                                        'pending_supervisor', 'pending_district', 'pending_hq', 'submitted' => 'warning',
                                        'rejected' => 'danger',
                                        default => 'gray',
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50/70 dark:hover:bg-white/5">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-50 text-xs font-bold text-primary-700 ring-1 ring-primary-100 dark:bg-primary-500/10 dark:text-primary-300 dark:ring-primary-500/20">
                                                {{ $initials ?: 'U' }}
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900 dark:text-white">{{ $employee->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $employee->employee_number ?: 'No employee no.' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->position ?: '-' }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->supervisor ?: '-' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex min-w-[120px] items-center gap-3">
                                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100 dark:bg-white/10">
                                                <div class="h-full rounded-full {{ $score >= 90 ? 'bg-success-500' : ($score >= 70 ? 'bg-primary-500' : ($score > 0 ? 'bg-warning-500' : 'bg-gray-300')) }}" style="width: {{ min(max($score,0),100) }}%"></div>
                                            </div>
                                            <span class="w-12 text-right font-semibold text-gray-900 dark:text-white">{{ number_format($score, 1) }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $employee->reports_count }}</td>
                                    <td class="px-4 py-3"><span class="font-medium text-success-600">{{ $employee->approved_count }}</span></td>
                                    <td class="px-4 py-3"><span class="font-medium text-warning-600">{{ $employee->pending_count }}</span></td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">
                                        @if($employee->latest_date)
                                            <div class="font-medium text-gray-900 dark:text-white">{{ $employee->latest_date }}</div>
                                            <div class="mt-1 flex items-center gap-2">
                                                <span class="text-xs text-gray-500">{{ number_format((float)$employee->latest_score, 1) }}%</span>
                                                <x-filament::badge size="sm" :color="$statusColor">{{ str($status)->replace('_',' ')->title() }}</x-filament::badge>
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
                                        <div class="mt-3 text-sm font-medium text-gray-900 dark:text-white">No employees found</div>
                                        <div class="mt-1 text-sm text-gray-500">Try a different search term or select another branch.</div>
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
