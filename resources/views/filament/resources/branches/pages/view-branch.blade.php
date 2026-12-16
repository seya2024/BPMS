<x-filament-panels::page>
    <div class="space-y-6" x-data="{ tab: @js($activeTab), kpiTab: 'yearly', openKpiGroups: {}, achievementTab: 'branch', openAchievementGroups: {}, openDailyGroups: {}, openPendingGroups: {} }">
        <div style="border:0.5px solid #dbeafe;border-radius:28px;background:linear-gradient(135deg,#0f172a 0%,#1e40af 45%,#3b82f6 100%);padding:30px;color:#fff;box-shadow:0 20px 45px rgba(15,23,42,.20);position:relative;overflow:hidden;">
            <div style="position:absolute;right:-40px;top:-40px;width:180px;height:180px;border-radius:999px;background:rgba(255,255,255,.08);"></div>
            <div style="position:absolute;right:120px;bottom:-60px;width:160px;height:160px;border-radius:999px;background:rgba(255,255,255,.06);"></div>
            <div style="display:flex;justify-content:space-between;gap:24px;flex-wrap:wrap;align-items:flex-start;position:relative;">
                <div style="max-width:760px;">
                    <div style="display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:999px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.16);font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;">
                        {{ $this->record->parent_branch_id ? 'Sub-Branch Profile' : 'Branch Profile' }}
                    </div>
                    <div style="margin-top:16px;font-size:36px;line-height:1.1;font-weight:800;letter-spacing:-.02em;">{{ $this->record->name }}</div>
                    <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;font-size:13px;color:rgba(255,255,255,.86);">
                        <span style="padding:6px 10px;border-radius:999px;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.12);">Code: {{ $this->record->code }}</span>
                        <span style="padding:6px 10px;border-radius:999px;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.12);">District: {{ $this->record->district?->name ?? '-' }}</span>
                        <span style="padding:6px 10px;border-radius:999px;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.12);">Type: {{ $this->record->bankingType?->name ?? '-' }}</span>
                        @if($this->record->parentBranch)
                            <span style="padding:6px 10px;border-radius:999px;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.12);">Main Branch: {{ $this->record->parentBranch->name }}</span>
                        @endif
                    </div>
                </div>
                <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:22px;padding:16px;min-width:min(100%,480px);backdrop-filter:blur(8px);">
                    <div style="display:flex;flex-wrap:wrap;gap:12px;">
                        @php
                            $subCount = $this->record->subBranches()->count();
                            $stats = [
                                ['label'=>'Employees','value'=>\App\Models\User::where('branch_id',$this->record->id)->count(),'icon'=>'heroicon-o-users'],
                                ['label'=>'KPI Assignments','value'=>\App\Models\EmployeeKpiAssignment::where('branch_id',$this->record->id)->count(),'icon'=>'heroicon-o-flag'],
                                ['label'=>'Reports','value'=>\App\Models\DailyPerformanceReport::where('branch_id',$this->record->id)->count(),'icon'=>'heroicon-o-chart-bar'],
                            ];
            if ($subCount > 0) { $stats[] = ['label'=>'Sub-Branches','value'=>$subCount,'icon'=>'heroicon-o-building-storefront']; }
                        @endphp
                        @foreach($stats as $stat)
                            <div style="flex:1 1 130px;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.14);border-radius:18px;padding:16px;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                                    <div style="font-size:12px;color:rgba(255,255,255,.76);font-weight:600;">{{ $stat['label'] }}</div>
                                    <x-filament::icon :icon="$stat['icon']" class="h-4 w-4" style="color:rgba(255,255,255,.8);" />
                                </div>
                                <div style="margin-top:10px;font-size:30px;line-height:1;font-weight:800;">{{ $stat['value'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @php
            $subCount = $this->record->subBranches()->count();
            $tabs = [
                'employees' => ['Employees','heroicon-o-users', \App\Models\User::where('branch_id',$this->record->id)->count()],
                'kpis' => ['KPI Targets','heroicon-o-flag', \App\Models\EmployeeKpiAssignment::where('branch_id',$this->record->id)->count()],
                'achievements' => ['Achievements','heroicon-o-chart-bar', \App\Models\DailyPerformanceReport::where('branch_id',$this->record->id)->count()],
            ];
            if ($subCount > 0 || ! $this->record->parent_branch_id) {
                $tabs['subbranches'] = ['Sub-Branches','heroicon-o-building-storefront', $subCount];
            }
            $tabs['daily_actual'] = ['Daily Actual','heroicon-o-document-chart-bar', \App\Models\DailyPerformanceItem::whereHas('report', fn($q)=>$q->where('branch_id',$this->record->id))->count()];
            $tabs['pending_approval'] = ['Pending Approval','heroicon-o-clock', \App\Models\DailyPerformanceReport::where('branch_id',$this->record->id)->whereIn('status',['pending_supervisor','pending_district','pending_hq'])->count()];
        @endphp
        <div style="display:inline-flex;gap:10px;flex-wrap:wrap;background:#ffffff;border:0.5px solid #e5e7eb;border-radius:16px;padding:8px;box-shadow:0 4px 12px rgba(15,23,42,.04);">
            @foreach($tabs as $key => $meta)
                <button type="button" @click="tab='{{ $key }}'" :style="tab==='{{ $key }}' ? 'background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;box-shadow:0 2px 6px rgba(37,99,235,.10);' : 'background:#fff;color:#64748b;border:1px solid #e5e7eb;'" style="display:inline-flex;align-items:center;gap:10px;padding:11px 18px;border-radius:12px;font-size:13px;font-weight:700;cursor:pointer;transition:all .15s ease;">
                    <x-filament::icon :icon="$meta[1]" class="h-4 w-4" />
                    <span>{{ $meta[0] }}</span>
                    <span style="display:inline-flex;align-items:center;justify-content:center;min-width:22px;height:22px;padding:0 6px;border-radius:999px;background:rgba(15,23,42,.06);font-size:11px;font-weight:800;">{{ $meta[2] }}</span>
                </button>
            @endforeach
        </div>

        @php
            $panel='border:0.5px solid #e5e7eb;border-radius:20px;background:#fff;overflow:hidden;box-shadow:0 8px 24px rgba(15,23,42,.05);';
            $head='padding:20px 22px;border-bottom:0.5px solid #e5e7eb;background:linear-gradient(180deg,#fcfdff 0%,#f8fafc 100%);';
            $th='padding:14px 16px;text-align:left;color:#475569;font-weight:700;font-size:12px;text-transform:uppercase;letter-spacing:.04em;';
            $td='padding:14px 16px;color:#334155;';
        @endphp

        <div x-show="tab==='employees'" style="{{ $panel }}">
            <div style="{{ $head }}display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-start;">
                <div>
                    <div style="font-size:17px;font-weight:800;color:#0f172a;">Employees</div>
                    <div style="font-size:12px;color:#64748b;margin-top:4px;">Staff assigned to this branch</div>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" wire:click="mountAction('addEmployee')" style="display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:10px;border:1px solid #2563eb;background:#2563eb;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                        <x-filament::icon icon="heroicon-o-user-plus" class="h-4 w-4" /> Add Employee
                    </button>
                    <button type="button" wire:click="mountAction('transferEmployee')" style="display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:10px;border:1px solid #f59e0b;background:#fff;color:#b45309;font-size:12px;font-weight:700;cursor:pointer;">
                        <x-filament::icon icon="heroicon-o-arrow-right-start-on-rectangle" class="h-4 w-4" /> Transfer Employee
                    </button>
                    <button type="button" wire:click="mountAction('removeEmployee')" style="display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:10px;border:1px solid #ef4444;background:#fff;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;">
                        <x-filament::icon icon="heroicon-o-user-minus" class="h-4 w-4" /> Remove Employee
                    </button>
                    <button type="button" wire:click="mountAction('assignEmployeeKpis')" style="display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:10px;border:1px solid #cbd5e1;background:#fff;color:#334155;font-size:12px;font-weight:700;cursor:pointer;">
                        <x-filament::icon icon="heroicon-o-flag" class="h-4 w-4" /> Assign Employee KPIs
                    </button>
                    <button type="button" wire:click="mountAction('updateLeaveStatus')" style="display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:10px;border:1px solid #cbd5e1;background:#fff;color:#334155;font-size:12px;font-weight:700;cursor:pointer;">
                        <x-filament::icon icon="heroicon-o-clock" class="h-4 w-4" /> Leave Status
                    </button>
                </div>
            </div>
            <div style="overflow:auto;"><table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#fff;"><tr>
                <th style="{{ $th }}">Name</th><th style="{{ $th }}">Position</th><th style="{{ $th }}">Immediate Supervisor</th><th style="{{ $th }}">Email</th><th style="{{ $th }}">Phone</th><th style="{{ $th }}">Leave Status</th>
            </tr></thead><tbody>
            @php $employeeGroups = $this->getEmployees()->groupBy(fn($e) => $e->supervisor?->name ?? 'No Supervisor'); @endphp
            @forelse($employeeGroups as $supervisorName => $employees)
                <tr style="border-top:1px solid #e5e7eb;background:#f8fafc;">
                    <td colspan="6" style="padding:10px 16px;font-size:13px;font-weight:800;color:#0f172a;">Immediate Supervisor: {{ $supervisorName }} <span style="margin-left:8px;font-size:11px;color:#64748b;font-weight:600;">({{ $employees->count() }} employee(s))</span></td>
                </tr>
                @foreach($employees as $employee)
                    <tr style="border-top:1px solid #eef2f7;"><td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $employee->name }}</td><td style="{{ $td }}"><span style="display:inline-flex;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;">{{ $employee->jobPosition?->name ?? $employee->job_title ?? '-' }}</span></td><td style="{{ $td }}">{{ $employee->supervisor?->name ?? '-' }}</td><td style="{{ $td }}">{{ $employee->email }}</td><td style="{{ $td }}">{{ $employee->phone ?? '-' }}</td><td style="{{ $td }}"><span style="display:inline-flex;padding:5px 10px;border-radius:999px;font-size:11px;font-weight:700;background:{{ ($employee->leave_status ?? 'active') === 'on_leave' ? '#fef2f2' : '#ecfdf5' }};color:{{ ($employee->leave_status ?? 'active') === 'on_leave' ? '#b91c1c' : '#166534' }};border:1px solid {{ ($employee->leave_status ?? 'active') === 'on_leave' ? '#fecaca' : '#bbf7d0' }};">{{ ($employee->leave_status ?? 'active') === 'on_leave' ? 'On Leave' : 'On Duty' }}</span></td></tr>
                @endforeach
            @empty
                <tr><td colspan="6" style="padding:30px;text-align:center;color:#64748b;">No employees found.</td></tr>
            @endforelse
            </tbody></table></div>
        </div>

        <div x-show="tab==='kpis'" x-cloak style="{{ $panel }}">
            <div style="{{ $head }}display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-start;">
                <div>
                    <div style="font-size:17px;font-weight:800;color:#0f172a;">Branch KPI Targets</div>
                    <div style="font-size:12px;color:#64748b;margin-top:4px;">Yearly Budget is the main target. Quarterly/Monthly/Weekly/Daily values are calculated live by dividing yearly budget target.</div>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" wire:click="mountAction('assignKpis')" style="display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:10px;border:1px solid #2563eb;background:#2563eb;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                        <x-filament::icon icon="heroicon-o-flag" class="h-4 w-4" /> Assign Yearly Budget KPIs
                    </button>
                </div>
            </div>

            @php
                $allKpiTargets = $this->getKpiTargets();
                $periodTabs = ['yearly' => 'Yearly Budget', 'quarterly' => 'Quarterly', 'monthly' => 'Monthly', 'weekly' => 'Weekly', 'daily' => 'Daily'];
            @endphp

            <div style="padding:14px 20px;border-bottom:0.5px solid #e5e7eb;background:#fff;">
                @php
                    $cfy = \App\Models\FinancialYear::where('status','OPEN')->first();
                    $usedWeight = $cfy ? (float) \App\Models\KpiAllocation::where('branch_id',$this->record->id)->where('period_type','yearly')->whereDate('period_start',$cfy->start_date)->whereDate('period_end',$cfy->end_date)->sum('weight_percent') : 0;
                    $remainingWeight = max(100 - $usedWeight, 0);
                    $svc = app(\App\Services\KpiTargetDistributionService::class);
                    $fyStart = $cfy ? \Carbon\Carbon::parse($cfy->start_date) : null;
                    $fyEnd = $cfy ? \Carbon\Carbon::parse($cfy->end_date) : null;
                    $totalWorkingDays = ($fyStart && $fyEnd) ? $svc->countWorkingDays($fyStart, $fyEnd, $this->record->id) : 0;
                @endphp
                <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center;margin-bottom:12px;">
                    <div style="font-size:12px;color:#64748b;">Current FY: <span style="font-weight:700;color:#0f172a;">{{ $cfy?->name ?? '-' }}</span></div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <span style="display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;border:1px solid #bfdbfe;">Assigned: {{ number_format($usedWeight,2) }}%</span>
                        <span style="display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;background:#f0fdf4;color:#166534;font-size:12px;font-weight:700;border:1px solid #bbf7d0;">Remaining: {{ number_format($remainingWeight,2) }}%</span>
                    </div>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
                    <span style="display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;background:#fff7ed;color:#9a3412;font-size:12px;font-weight:700;border:1px solid #fed7aa;">Total Working Days (FY): {{ $totalWorkingDays }}</span>
                </div>
                <div style="display:inline-flex;gap:8px;flex-wrap:wrap;background:#f8fafc;border:0.5px solid #e5e7eb;border-radius:12px;padding:6px;">
                    @foreach($periodTabs as $pKey => $pLabel)
                        @php $pCount = collect($allKpiTargets)->where('period_type', $pKey)->count(); @endphp
                        <button type="button" @click="kpiTab='{{ $pKey }}'" :style="kpiTab==='{{ $pKey }}' ? 'background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;' : 'background:#fff;color:#64748b;border:1px solid #e5e7eb;'" style="display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:10px;font-size:12px;font-weight:700;cursor:pointer;">
                            <span>{{ $pLabel }}</span>
                            <span style="display:inline-flex;align-items:center;justify-content:center;min-width:20px;height:20px;padding:0 6px;border-radius:999px;background:rgba(15,23,42,.06);font-size:10px;font-weight:800;">{{ $pCount }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div style="padding:10px 20px;border-bottom:0.5px solid #eef2f7;background:#fff;">
                <div style="font-size:12px;color:#64748b;">
                    <span x-show="kpiTab==='yearly'">Total Working Days (Yearly Budget): <strong style=\"color:#0f172a;\">{{ $totalWorkingDays }}</strong></span>
                    <span x-show="kpiTab==='quarterly'" x-cloak>Total Working Days (Yearly Budget): <strong style=\"color:#0f172a;\">{{ $totalWorkingDays }}</strong> (distributed across quarters)</span>
                    <span x-show="kpiTab==='monthly'" x-cloak>Total Working Days (Yearly Budget): <strong style=\"color:#0f172a;\">{{ $totalWorkingDays }}</strong> (distributed across months)</span>
                    <span x-show="kpiTab==='weekly'" x-cloak>Total Working Days (Yearly Budget): <strong style=\"color:#0f172a;\">{{ $totalWorkingDays }}</strong> (distributed across weeks)</span>
                    <span x-show="kpiTab==='daily'" x-cloak>Total Working Days (Yearly Budget): <strong style=\"color:#0f172a;\">{{ $totalWorkingDays }}</strong> (daily targets use working days only)</span>
                </div>
            </div>
            <div style="overflow:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:14px;">
                    <thead style="background:#fff;"><tr>
                        <th style="{{ $th }}">KPI</th><th style="{{ $th }}">Yearly Budget Target</th><th style="{{ $th }}">Cascaded Target</th><th style="{{ $th }}">Period</th><th style="{{ $th }}">Rating</th><th style="{{ $th }}">Actions</th>
                    </tr></thead>
                    <tbody>
                    @foreach($periodTabs as $pKey => $pLabel)
                        @php
                            $rows = collect($allKpiTargets)->where('period_type', $pKey)->values();
                            $grouped = in_array($pKey, ['quarterly','monthly','weekly'])
                                ? $rows->groupBy(fn($r) => $r->group_label ?? 'Other')
                                : collect(['All' => $rows]);
                        @endphp
                        @if($rows->isEmpty())
                            <tr x-show="kpiTab==='{{ $pKey }}'" style="border-top:1px solid #eef2f7;"><td colspan="6" style="padding:30px;text-align:center;color:#64748b;">No {{ strtolower($pLabel) }} KPI targets found.</td></tr>
                        @else
                            @foreach($grouped as $groupLabel => $groupRows)
                                @if(in_array($pKey, ['quarterly','monthly','weekly']))
                                    @php $gKey = $pKey . '_' . md5($groupLabel); @endphp
                                    <tr x-show="kpiTab==='{{ $pKey }}'" style="border-top:1px solid #e5e7eb;background:#f8fafc;cursor:pointer;" @click="openKpiGroups['{{ $gKey }}'] = !openKpiGroups['{{ $gKey }}']">
                                        <td colspan="7" style="padding:10px 16px;font-size:12px;font-weight:800;color:#334155;letter-spacing:.02em;">
                                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                                                <span>{{ $groupLabel }}</span>
                                                <span style="display:inline-flex;align-items:center;gap:8px;color:#64748b;font-size:11px;font-weight:700;">
                                                    <span>{{ count($groupRows) }} KPI(s)</span>
                                                    <x-filament::icon icon="heroicon-o-chevron-down" class="h-4 w-4" x-show="openKpiGroups['{{ $gKey }}']" />
                                                    <x-filament::icon icon="heroicon-o-chevron-right" class="h-4 w-4" x-show="!openKpiGroups['{{ $gKey }}']" />
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                                @foreach($groupRows as $item)
                                    @php
                                        $progress = $item->progress;
                                        $pColor = $progress === null ? '#64748b' : ($progress >= 100 ? '#16a34a' : ($progress >= 70 ? '#d97706' : '#dc2626'));
                                        $gKey = $pKey . '_' . md5($groupLabel ?? 'All');
                                        $rowShow = in_array($pKey, ['quarterly','monthly','weekly']) ? "kpiTab==='{$pKey}' && openKpiGroups['{$gKey}']" : "kpiTab==='{$pKey}'";
                                    @endphp
                                    <tr x-show="{!! $rowShow !!}" style="border-top:1px solid #eef2f7;">
                                        <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $item->kpi_name ?? '-' }} @if(!empty($item->period_label) && in_array($pKey,['quarterly','monthly','weekly']))<span style="margin-left:6px;font-size:10px;color:#64748b;font-weight:600;">({{ $item->period_label }})</span>@elseif(($item->derived ?? false))<span style="margin-left:6px;font-size:10px;color:#64748b;font-weight:600;">(from yearly)</span>@endif</td>
                                        <td style="{{ $td }}color:#334155;">{{ number_format((float) ($item->yearly_target ?? $item->target_value), 2) }}</td>
                                <td style="{{ $td }}font-weight:800;color:#0f172a;">{{ number_format((float) $item->target_value, 2) }}</td>
                                        <td style="{{ $td }};white-space:nowrap;">{{ optional($item->period_start)->format('Y-m-d') ?? $item->period_start }} - {{ optional($item->period_end)->format('Y-m-d') ?? $item->period_end }}</td>
                                        <td style="{{ $td }}"><span style="display:inline-flex;padding:5px 10px;border-radius:999px;background:#f1f5f9;color:#334155;font-size:12px;font-weight:700;">{{ $item->status ?? '-' }}</span></td>
                                        <td style="{{ $td }}">
                                            @if(!empty($item->id) && empty($item->derived))
                                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                                    <button type="button" wire:click="mountAction('editKpiAssignment', { id: {{ $item->id }} })" style="display:inline-flex;align-items:center;gap:4px;padding:6px 10px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;color:#334155;font-size:11px;font-weight:700;cursor:pointer;">
                                                        <x-filament::icon icon="heroicon-o-pencil-square" class="h-3.5 w-3.5" /> Edit
                                                    </button>
                                                    <button type="button" wire:click="mountAction('removeKpiAssignment', { id: {{ $item->id }} })" style="display:inline-flex;align-items:center;gap:4px;padding:6px 10px;border-radius:8px;border:1px solid #fecaca;background:#fff;color:#dc2626;font-size:11px;font-weight:700;cursor:pointer;">
                                                        <x-filament::icon icon="heroicon-o-trash" class="h-3.5 w-3.5" /> Remove
                                                    </button>
                                                </div>
                                            @else
                                                <span style="color:#94a3b8;font-size:12px;">{{ !empty($item->derived) ? 'Auto' : '-' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="tab==='achievements'" x-cloak style="{{ $panel }}">
            <div style="{{ $head }}display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-start;">
                <div>
                    <div style="font-size:17px;font-weight:800;color:#0f172a;">Achievements</div>
                    <div style="font-size:12px;color:#64748b;margin-top:4px;">Branch and employee performance achievements</div>
                </div>
                <div style="display:inline-flex;gap:8px;flex-wrap:wrap;background:#f8fafc;border:0.5px solid #e5e7eb;border-radius:12px;padding:6px;">
                    <button type="button" @click="achievementTab='branch'" :style="achievementTab==='branch' ? 'background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;' : 'background:#fff;color:#64748b;border:1px solid #e5e7eb;'" style="padding:8px 14px;border-radius:10px;font-size:12px;font-weight:700;cursor:pointer;">Per Branch</button>
                    <button type="button" @click="achievementTab='employee'" :style="achievementTab==='employee' ? 'background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;' : 'background:#fff;color:#64748b;border:1px solid #e5e7eb;'" style="padding:8px 14px;border-radius:10px;font-size:12px;font-weight:700;cursor:pointer;">Per Employee</button>
                </div>
            </div>

            <div x-show="achievementTab==='branch'" style="overflow:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#fff;"><tr>
                    <th style="{{ $th }}">KPI</th><th style="{{ $th }}">Target</th><th style="{{ $th }}">Actual</th><th style="{{ $th }}">Percentage</th><th style="{{ $th }}">Rank</th>
                </tr></thead><tbody>
                @forelse($this->getBranchAchievements() as $row)
                    <tr style="border-top:1px solid #eef2f7;">
                        <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $row->kpi_name ?? '-' }}</td>
                        <td style="{{ $td }}">{{ number_format((float) $row->target, 2) }}</td>
                        <td style="{{ $td }}">{{ number_format((float) $row->actual, 2) }}</td>
                        <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $row->percentage !== null ? number_format((float)$row->percentage, 1).'%' : '-' }}</td>
                        <td style="{{ $td }}"><span style="display:inline-flex;align-items:center;justify-content:center;min-width:28px;height:28px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:800;">{{ $row->rank }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:30px;text-align:center;color:#64748b;">No branch achievement data found.</td></tr>
                @endforelse
                </tbody></table>
            </div>

            <div x-show="achievementTab==='employee'" x-cloak style="overflow:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#fff;"><tr>
                    <th style="{{ $th }}">Employee / KPI</th><th style="{{ $th }}">Target</th><th style="{{ $th }}">Actual</th><th style="{{ $th }}">Percentage</th><th style="{{ $th }}">Rating</th>
                </tr></thead><tbody>
                @forelse($this->getEmployeeAchievements() as $group)
                    @php $aKey = 'emp_' . md5(($group->employee?->id ?? 'x') . '_' . ($group->employee?->name ?? 'u')); @endphp
                    <tr style="border-top:1px solid #e5e7eb;background:#f8fafc;cursor:pointer;" @click="openAchievementGroups['{{ $aKey }}'] = !openAchievementGroups['{{ $aKey }}']">
                        <td colspan="5" style="padding:10px 16px;font-size:13px;font-weight:800;color:#0f172a;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                                <span>{{ $group->employee?->name ?? 'Unknown Employee' }}</span>
                                <span style="display:inline-flex;align-items:center;gap:8px;color:#64748b;font-size:11px;font-weight:700;">
                                    <span>{{ count($group->kpis) }} KPI(s)</span>
                                    <x-filament::icon icon="heroicon-o-chevron-down" class="h-4 w-4" x-show="openAchievementGroups['{{ $aKey }}']" />
                                    <x-filament::icon icon="heroicon-o-chevron-right" class="h-4 w-4" x-show="!openAchievementGroups['{{ $aKey }}']" />
                                </span>
                            </div>
                        </td>
                    </tr>
                    @foreach($group->kpis as $row)
                        @php
                            $pct = $row->percentage;
                            $badge = \App\Models\PerformanceRatingScale::resolveFor($pct !== null ? (float) $pct : null);
                        @endphp
                        <tr x-show="openAchievementGroups['{{ $aKey }}']" style="border-top:1px solid #eef2f7;">
                            <td style="{{ $td }}padding-left:28px;color:#334155;">{{ $row->kpi_name ?? '-' }}</td>
                            <td style="{{ $td }}">{{ number_format((float) $row->target, 2) }}</td>
                            <td style="{{ $td }}">{{ number_format((float) $row->actual, 2) }}</td>
                            <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $row->percentage !== null ? number_format((float)$row->percentage, 1).'%' : '-' }}</td>
                            <td style="{{ $td }}"><span style="display:inline-flex;padding:5px 10px;border-radius:999px;background:{{ $badge['bg'] }};color:{{ $badge['color'] }};border:1px solid {{ $badge['border'] }};font-size:11px;font-weight:700;">{{ $badge['label'] }}</span></td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="5" style="padding:30px;text-align:center;color:#64748b;">No employee achievement data found.</td></tr>
                @endforelse
                </tbody></table>
            </div>

        </div>

        <div x-show="tab==='pending_approval'" x-cloak style="{{ $panel }}">
            <div style="{{ $head }}">
                <div style="font-size:17px;font-weight:800;color:#0f172a;">Pending Approvals</div>
                <div style="font-size:12px;color:#64748b;margin-top:4px;">Grouped by employee. Review daily actuals, then approve or reject with comment.</div>
            </div>
            <div style="overflow:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:14px;">
                    <thead style="background:#fff;"><tr>
                        <th style="{{ $th }}">Date / KPI</th>
                        <th style="{{ $th }}">Daily Target</th>
                        <th style="{{ $th }}">Daily Actual</th>
                        <th style="{{ $th }}">Score</th>
                        <th style="{{ $th }}">Status</th>
                        <th style="{{ $th }}">Actions</th>
                    </tr></thead>
                    <tbody>
                    @forelse($this->getPendingApprovals() as $employeeId => $reports)
                        @php $first = $reports->first(); $pKey = 'pending_' . md5((string)$employeeId); @endphp
                        <tr style="border-top:1px solid #e5e7eb;background:#f8fafc;cursor:pointer;" @click="openPendingGroups['{{ $pKey }}'] = !openPendingGroups['{{ $pKey }}']">
                            <td colspan="6" style="padding:10px 16px;font-size:13px;font-weight:800;color:#0f172a;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                                    <span>{{ $first?->employee?->name ?? 'Unknown Employee' }} <span style="margin-left:8px;font-size:11px;color:#64748b;font-weight:600;">({{ $reports->count() }} report(s))</span></span>
                                    <span style="display:inline-flex;align-items:center;gap:8px;color:#64748b;font-size:11px;font-weight:700;">
                                        <x-filament::icon icon="heroicon-o-chevron-down" class="h-4 w-4" x-show="openPendingGroups['{{ $pKey }}']" />
                                        <x-filament::icon icon="heroicon-o-chevron-right" class="h-4 w-4" x-show="!openPendingGroups['{{ $pKey }}']" />
                                    </span>
                                </div>
                            </td>
                        </tr>
                        @foreach($reports as $report)
                            @php
                                $statusLabel = match($report->status) {
                                    'pending_supervisor' => 'Pending Supervisor',
                                    'pending_district' => 'Pending District',
                                    'pending_hq' => 'Pending HQ',
                                    default => $report->status,
                                };
                            @endphp
                            <tr x-show="openPendingGroups['{{ $pKey }}']" style="border-top:1px solid #eef2f7;background:#fcfcfd;">
                                <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $report->business_date?->format('Y-m-d') ?? '-' }}</td>
                                <td style="{{ $td }}" colspan="2"><span style="font-size:12px;color:#64748b;">Submitted report</span></td>
                                <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $report->overall_score !== null ? number_format((float)$report->overall_score,2).'%' : '-' }}</td>
                                <td style="{{ $td }}"><span style="display:inline-flex;padding:5px 10px;border-radius:999px;background:#fffbeb;color:#b45309;border:1px solid #fde68a;font-size:11px;font-weight:700;">{{ $statusLabel }}</span></td>
                                <td style="{{ $td }}"><span style="font-size:11px;color:#64748b;">Approve per KPI below</span></td>
                            </tr>
                            @foreach($report->items as $item)
                                @php
                                    $itemStatus = $item->status ?? 'pending_supervisor';
                                    $itemBadge = match($itemStatus) {
                                        'approved' => ['Approved', '#ecfdf5', '#166534', '#bbf7d0'],
                                        'rejected' => ['Rejected', '#fef2f2', '#b91c1c', '#fecaca'],
                                        default => ['Pending', '#fffbeb', '#b45309', '#fde68a'],
                                    };
                                @endphp
                                <tr x-show="openPendingGroups['{{ $pKey }}']" style="border-top:1px solid #f1f5f9;">
                                    <td style="{{ $td }}padding-left:28px;color:#334155;">{{ $item->kpi?->name ?? '-' }}</td>
                                    <td style="{{ $td }}">{{ number_format((float) $item->target_value, 2) }}</td>
                                    <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ number_format((float) $item->actual_value, 2) }}</td>
                                    <td style="{{ $td }}">{{ $item->achievement_percent !== null ? number_format((float)$item->achievement_percent,1).'%' : '-' }}</td>
                                    <td style="{{ $td }}"><span style="display:inline-flex;padding:5px 10px;border-radius:999px;background:{{ $itemBadge[1] }};color:{{ $itemBadge[2] }};border:1px solid {{ $itemBadge[3] }};font-size:11px;font-weight:700;">{{ $itemBadge[0] }}</span></td>
                                    <td style="{{ $td }}">
                                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                            @if((int) ($report->supervisor_id ?? 0) === (int) auth()->id() || (auth()->user()?->isRoot() ?? false))
                                                <button type="button" wire:click="mountAction('approvePendingItem', { id: {{ $item->id }} })" style="display:inline-flex;align-items:center;gap:4px;padding:6px 10px;border-radius:8px;border:1px solid #86efac;background:#ecfdf5;color:#166534;font-size:11px;font-weight:700;cursor:pointer;">Approve</button>
                                                <button type="button" wire:click="mountAction('rejectPendingItem', { id: {{ $item->id }} })" style="display:inline-flex;align-items:center;gap:4px;padding:6px 10px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:11px;font-weight:700;cursor:pointer;">Reject</button>
                                            @else
                                                <span style="font-size:11px;color:#64748b;">Only Immediate Supervisor</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    @empty
                        <tr><td colspan="6" style="padding:30px;text-align:center;color:#64748b;">No pending approvals found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="tab==='daily_actual'" x-cloak style="{{ $panel }}">
            <div style="{{ $head }}">
                <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-start;">
                    <div>
                        <div style="font-size:17px;font-weight:800;color:#0f172a;">Daily Actual</div>
                        <div style="font-size:12px;color:#64748b;margin-top:4px;">Select a business day to view records. Only today is editable; past days are view-only. After submit, status is pending until approved (editable before approval).</div>
                    </div>
                    @if(($this->businessDate ?: now()->toDateString()) === now()->toDateString())
                        <button type="button" wire:click="saveDailyActuals" style="display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;border:1px solid #2563eb;background:#2563eb;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                            <x-filament::icon icon="heroicon-o-paper-airplane" class="h-4 w-4" /> Submit for Approval
                        </button>
                    @else
                        <span style="display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;border:1px solid #e5e7eb;background:#f8fafc;color:#64748b;font-size:12px;font-weight:700;">View only (past date)</span>
                    @endif
                </div>
                <div style="margin-top:14px;display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <label style="font-size:12px;font-weight:800;color:#334155;">Business Day</label>
                        <input type="date" wire:model.live="businessDate" max="{{ now()->toDateString() }}" style="padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;font-size:13px;background:#fff;min-width:180px;" />
                    </div>
                    <div style="font-size:12px;color:#64748b;">
                        <span style="font-weight:800;color:#334155;">Immediate Supervisor:</span>
                        <span>{{ auth()->user()?->supervisor?->name ?? '-' }}</span>
                    </div>
                    @php
                        $dailyStatus = $this->getCurrentDailyReportStatus();
                        $statusLabel = 'Not Submitted';
                        $statusBg = '#f1f5f9'; $statusColor = '#475569'; $statusBorder = '#e2e8f0';
                        if (in_array($dailyStatus, ['pending_supervisor','pending_district','pending_hq'])) {
                            $statusLabel = 'Pending'; $statusBg='#fffbeb'; $statusColor='#b45309'; $statusBorder='#fde68a';
                        } elseif ($dailyStatus === 'final_approved') {
                            $statusLabel = 'Approved'; $statusBg='#ecfdf5'; $statusColor='#166534'; $statusBorder='#bbf7d0';
                        } elseif (in_array($dailyStatus, ['rejected_by_supervisor','rejected_by_district'])) {
                            $statusLabel = 'Rejected'; $statusBg='#fef2f2'; $statusColor='#b91c1c'; $statusBorder='#fecaca';
                        }
                    @endphp
                    <div style="font-size:12px;color:#64748b;">
                        <span style="font-weight:800;color:#334155;">Status:</span>
                        <span style="display:inline-flex;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;background:{{ $statusBg }};color:{{ $statusColor }};border:1px solid {{ $statusBorder }};">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>
            </div>
            <div style="overflow:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:14px;">
                    <thead style="background:#fff;"><tr>
                        <th style="{{ $th }}">Employee / KPI</th>
                        <th style="{{ $th }}">Daily Target</th>
                        <th style="{{ $th }}">Daily Actual</th>
                        <th style="{{ $th }}">Percent</th>
                        <th style="{{ $th }}">Status</th>
                    </tr></thead>
                    <tbody>
                    @forelse($this->getDailyActualFormRows() as $group)
                        @php $dKey = 'daily_' . md5($group['employee_id'] . '_' . $group['employee_name']); @endphp
                        <tr style="border-top:1px solid #e5e7eb;background:#f8fafc;cursor:pointer;" @click="openDailyGroups['{{ $dKey }}'] = !openDailyGroups['{{ $dKey }}']">
                            <td colspan="5" style="padding:10px 16px;font-size:13px;font-weight:800;color:#0f172a;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                                    <span>{{ $group['employee_name'] }}</span>
                                    <span style="display:inline-flex;align-items:center;gap:8px;color:#64748b;font-size:11px;font-weight:700;">
                                        <span>{{ count($group['rows']) }} KPI(s)</span>
                                        <x-filament::icon icon="heroicon-o-chevron-down" class="h-4 w-4" x-show="openDailyGroups['{{ $dKey }}']" />
                                        <x-filament::icon icon="heroicon-o-chevron-right" class="h-4 w-4" x-show="!openDailyGroups['{{ $dKey }}']" />
                                    </span>
                                </div>
                            </td>
                        </tr>
                        @foreach($group['rows'] as $row)
                            @php
                                $canEditActual = ((int) $group['employee_id'] === (int) auth()->id() || (int) ($group['supervisor_id'] ?? 0) === (int) auth()->id());
                                $rowStatus = $this->getCurrentDailyReportStatus();
                                $isTodayDate = ($this->businessDate ?: now()->toDateString()) === now()->toDateString();
                                $isLocked = ($rowStatus === 'final_approved') || (! $isTodayDate);
                                $st = $row['status'] ?? 'Not Submitted';
                                $stBg = $st === 'Approved' ? '#ecfdf5' : ($st === 'Rejected' ? '#fef2f2' : ($st === 'Pending' ? '#fffbeb' : '#f1f5f9'));
                                $stColor = $st === 'Approved' ? '#166534' : ($st === 'Rejected' ? '#b91c1c' : ($st === 'Pending' ? '#b45309' : '#64748b'));
                                $stBorder = $st === 'Approved' ? '#bbf7d0' : ($st === 'Rejected' ? '#fecaca' : ($st === 'Pending' ? '#fde68a' : '#e2e8f0'));
                            @endphp
                            <tr x-show="openDailyGroups['{{ $dKey }}']" style="border-top:1px solid #eef2f7;">
                                <td style="{{ $td }}padding-left:28px;color:#334155;">{{ $row['kpi_name'] }}</td>
                                <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ number_format((float)$row['daily_target'], 4) }}</td>
                                <td style="{{ $td }}">
                                    @if($canEditActual && ! $isLocked)
                                        <input type="number" step="any" wire:model.defer="dailyActualInputs.{{ $row['key'] }}" placeholder="Enter actual" style="width:160px;padding:8px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;background:#fff;" />
                                    @else
                                        <input type="number" value="{{ $dailyActualInputs[$row['key']] ?? '' }}" disabled placeholder="-" style="width:160px;padding:8px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;background:#f9fafb;color:#6b7280;" />
                                    @endif
                                </td>
                                <td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $row['percent'] !== null ? number_format((float)$row['percent'], 1).'%' : '-' }}</td>
                                <td style="{{ $td }}">
                                    <span style="display:inline-flex;padding:5px 10px;border-radius:999px;font-size:11px;font-weight:700;background:{{ $stBg }};color:{{ $stColor }};border:1px solid {{ $stBorder }};">{{ $st }}</span>
                                </td>
                            </tr>
                        @endforeach
                        <tr x-show="openDailyGroups['{{ $dKey }}']" style="border-top:1px solid #eef2f7;background:#fcfcfd;">
                            <td style="{{ $td }}padding-left:28px;color:#64748b;font-weight:600;">Remark</td>
                            <td colspan="4" style="{{ $td }}">
                                @php $isTodayDateRemark = ($this->businessDate ?: now()->toDateString()) === now()->toDateString(); @endphp
                                @if(((int) $group['employee_id'] === (int) auth()->id() || (int) ($group['supervisor_id'] ?? 0) === (int) auth()->id()) && $isTodayDateRemark)
                                    <input type="text" wire:model.defer="dailyRemarks.{{ $group['employee_id'] }}" placeholder="Add remark (optional)" style="width:100%;max-width:420px;padding:8px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;background:#fff;" />
                                @else
                                    <span style="color:#64748b;">{{ $dailyRemarks[$group['employee_id']] ?? '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="padding:30px;text-align:center;color:#64748b;">No employee KPI assignments found for this branch.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="tab==='subbranches'" x-cloak style="{{ $panel }}">
            <div style="{{ $head }}display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-start;">
                <div>
                    <div style="font-size:17px;font-weight:800;color:#0f172a;">Sub-Branches</div>
                    <div style="font-size:12px;color:#64748b;margin-top:4px;">Sub-branches under this main branch</div>
                </div>
                @if(! $this->record->parent_branch_id)
                    <button type="button" wire:click="mountAction('addSubBranch')" style="display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:10px;border:1px solid #2563eb;background:#2563eb;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                        <x-filament::icon icon="heroicon-o-plus" class="h-4 w-4" /> Add Sub-Branch
                    </button>
                @endif
            </div>
            <div style="overflow:auto;"><table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#fff;"><tr>
                <th style="{{ $th }}">Sub-Branch</th><th style="{{ $th }}">Code</th><th style="{{ $th }}">Grade</th>
            </tr></thead><tbody>
            @forelse($this->record->subBranches()->orderBy('name')->get() as $sub)
                <tr style="border-top:1px solid #eef2f7;"><td style="{{ $td }}font-weight:700;color:#0f172a;">{{ $sub->name }}</td><td style="{{ $td }}">{{ $sub->code }}</td><td style="{{ $td }}">{{ $sub->grade ?? '-' }}</td></tr>
            @empty
                <tr><td colspan="3" style="padding:30px;text-align:center;color:#64748b;">No sub-branches found.</td></tr>
            @endforelse
            </tbody></table></div>
        </div>
    </div>
</x-filament-panels::page>
