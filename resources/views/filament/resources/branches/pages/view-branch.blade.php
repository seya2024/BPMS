<x-filament-panels::page>
    <div class="space-y-6" x-data="{ tab: @js($activeTab) }">
        <div style="border:0.5px solid #e5e7eb;border-radius:24px;background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 45%,#2563eb 100%);padding:28px;color:#fff;box-shadow:0 18px 40px rgba(15,23,42,.18);">
            <div style="display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;align-items:flex-start;">
                <div>
                    <div style="display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;background:rgba(255,255,255,.12);font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;">
                        {{ $this->record->parent_branch_id ? 'Sub-Branch Profile' : 'Branch Profile' }}
                    </div>
                    <div style="margin-top:14px;font-size:34px;line-height:1.1;font-weight:800;">{{ $this->record->name }}</div>
                    <div style="margin-top:10px;font-size:14px;color:rgba(255,255,255,.82);">
                        Code: {{ $this->record->code }} • District: {{ $this->record->district?->name ?? '-' }} • Type: {{ $this->record->bankingType?->name ?? '-' }}
                        @if($this->record->parentBranch) • Main Branch: {{ $this->record->parentBranch->name }} @endif
                    </div>
                </div>
                <div style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:20px;padding:14px;min-width:min(100%,460px);">
                    <div style="display:flex;flex-wrap:wrap;gap:12px;">
                        @foreach([['label'=>'Employees','value'=>\App\Models\User::where('branch_id',$this->record->id)->count()],['label'=>'KPI Assignments','value'=>\App\Models\EmployeeKpiAssignment::where('branch_id',$this->record->id)->count()],['label'=>'Reports','value'=>\App\Models\DailyPerformanceReport::where('branch_id',$this->record->id)->count()]] as $stat)
                            <div style="flex:1 1 120px;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.14);border-radius:16px;padding:14px;backdrop-filter:blur(6px);">
                                <div style="font-size:12px;color:rgba(255,255,255,.75);">{{ $stat['label'] }}</div>
                                <div style="margin-top:8px;font-size:28px;font-weight:800;">{{ $stat['value'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div style="display:inline-flex;gap:6px;flex-wrap:wrap;background:#f8fafc;border:0.5px solid #e5e7eb;border-radius:14px;padding:6px;">
            @foreach(['employees' => ['Employees','heroicon-o-users'], 'kpis' => ['KPI Targets','heroicon-o-flag'], 'achievements' => ['Achievements','heroicon-o-chart-bar'], 'subbranches' => ['Sub-Branches','heroicon-o-building-storefront']] as $key => $meta)
                <button type="button" @click="tab='{{ $key }}'" :style="tab==='{{ $key }}' ? 'background:#fff;color:#0f172a;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #e5e7eb;' : 'background:transparent;color:#64748b;border:1px solid transparent;'" style="display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;">
                    <x-filament::icon :icon="$meta[1]" class="h-4 w-4" /> {{ $meta[0] }}
                </button>
            @endforeach
        </div>

        <div x-show="tab==='employees'" style="border:0.5px solid #e5e7eb;border-radius:18px;background:#fff;overflow:hidden;box-shadow:0 6px 18px rgba(15,23,42,.04);">
            <div style="padding:18px 20px;border-bottom:0.5px solid #e5e7eb;background:#f8fafc;"><div style="font-size:16px;font-weight:800;color:#0f172a;">Employees</div><div style="font-size:12px;color:#64748b;margin-top:4px;">Staff assigned to this branch</div></div>
            <div style="overflow:auto;"><table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#fff;"><tr>
                <th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Name</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Position</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Email</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Phone</th>
            </tr></thead><tbody>
            @forelse($this->getEmployees() as $employee)
                <tr style="border-top:1px solid #eef2f7;"><td style="padding:14px 16px;font-weight:700;color:#0f172a;">{{ $employee->name }}</td><td style="padding:14px 16px;"><span style="display:inline-flex;padding:5px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:600;">{{ $employee->jobPosition?->name ?? $employee->job_title ?? '-' }}</span></td><td style="padding:14px 16px;color:#334155;">{{ $employee->email }}</td><td style="padding:14px 16px;color:#334155;">{{ $employee->phone ?? '-' }}</td></tr>
            @empty
                <tr><td colspan="4" style="padding:28px;text-align:center;color:#64748b;">No employees found.</td></tr>
            @endforelse
            </tbody></table></div>
        </div>

        <div x-show="tab==='kpis'" x-cloak style="border:0.5px solid #e5e7eb;border-radius:18px;background:#fff;overflow:hidden;box-shadow:0 6px 18px rgba(15,23,42,.04);">
            <div style="padding:18px 20px;border-bottom:0.5px solid #e5e7eb;background:#f8fafc;"><div style="font-size:16px;font-weight:800;color:#0f172a;">KPI Targets</div><div style="font-size:12px;color:#64748b;margin-top:4px;">Assigned targets for branch employees</div></div>
            <div style="overflow:auto;"><table style="width:100%;border-collapse:collapse;font-size:14px;"><thead><tr>
                <th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Employee</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">KPI</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Target</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Period</th>
            </tr></thead><tbody>
            @forelse($this->getKpiTargets() as $item)
                <tr style="border-top:1px solid #eef2f7;"><td style="padding:14px 16px;font-weight:700;color:#0f172a;">{{ $item->employee?->name ?? '-' }}</td><td style="padding:14px 16px;color:#334155;">{{ $item->kpi?->name ?? '-' }}</td><td style="padding:14px 16px;font-weight:700;color:#0f172a;">{{ $item->target_value }}</td><td style="padding:14px 16px;color:#64748b;">{{ $item->period_start }} - {{ $item->period_end }}</td></tr>
            @empty
                <tr><td colspan="4" style="padding:28px;text-align:center;color:#64748b;">No KPI targets found.</td></tr>
            @endforelse
            </tbody></table></div>
        </div>

        <div x-show="tab==='achievements'" x-cloak style="border:0.5px solid #e5e7eb;border-radius:18px;background:#fff;overflow:hidden;box-shadow:0 6px 18px rgba(15,23,42,.04);">
            <div style="padding:18px 20px;border-bottom:0.5px solid #e5e7eb;background:#f8fafc;"><div style="font-size:16px;font-weight:800;color:#0f172a;">Achievements</div><div style="font-size:12px;color:#64748b;margin-top:4px;">Recent daily performance results</div></div>
            <div style="overflow:auto;"><table style="width:100%;border-collapse:collapse;font-size:14px;"><thead><tr>
                <th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Date</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Employee</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Score</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Status</th>
            </tr></thead><tbody>
            @forelse($this->getAchievements() as $report)
                <tr style="border-top:1px solid #eef2f7;"><td style="padding:14px 16px;color:#334155;">{{ $report->business_date?->format('Y-m-d') ?? '-' }}</td><td style="padding:14px 16px;font-weight:700;color:#0f172a;">{{ $report->employee?->name ?? '-' }}</td><td style="padding:14px 16px;font-weight:800;color:#0f172a;">{{ $report->overall_score }}%</td><td style="padding:14px 16px;"><span style="display:inline-flex;padding:5px 10px;border-radius:999px;background:#f1f5f9;color:#334155;font-size:12px;font-weight:600;">{{ $report->status }}</span></td></tr>
            @empty
                <tr><td colspan="4" style="padding:28px;text-align:center;color:#64748b;">No performance reports found.</td></tr>
            @endforelse
            </tbody></table></div>
        </div>

        <div x-show="tab==='subbranches'" x-cloak style="border:0.5px solid #e5e7eb;border-radius:18px;background:#fff;overflow:hidden;box-shadow:0 6px 18px rgba(15,23,42,.04);">
            <div style="padding:18px 20px;border-bottom:0.5px solid #e5e7eb;background:#f8fafc;"><div style="font-size:16px;font-weight:800;color:#0f172a;">Sub-Branches</div><div style="font-size:12px;color:#64748b;margin-top:4px;">Sub-branches under this main branch</div></div>
            <div style="overflow:auto;"><table style="width:100%;border-collapse:collapse;font-size:14px;"><thead><tr>
                <th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Sub-Branch</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Code</th><th style="padding:14px 16px;text-align:left;color:#475569;font-weight:700;">Grade</th>
            </tr></thead><tbody>
            @forelse($this->record->subBranches()->orderBy('name')->get() as $sub)
                <tr style="border-top:1px solid #eef2f7;"><td style="padding:14px 16px;font-weight:700;color:#0f172a;">{{ $sub->name }}</td><td style="padding:14px 16px;color:#334155;">{{ $sub->code }}</td><td style="padding:14px 16px;color:#334155;">{{ $sub->grade ?? '-' }}</td></tr>
            @empty
                <tr><td colspan="3" style="padding:28px;text-align:center;color:#64748b;">No sub-branches found.</td></tr>
            @endforelse
            </tbody></table></div>
        </div>
    </div>
</x-filament-panels::page>
