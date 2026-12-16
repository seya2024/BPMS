<x-filament-panels::page>
    <div class="space-y-6" x-data="{ tab: @js($activeTab) }">
        <div style="border:0.5px solid #e5e7eb;border-radius:20px;background:linear-gradient(180deg,#ffffff 0%,#f8fbff 100%);padding:24px;box-shadow:0 10px 25px rgba(15,23,42,.05);">
            <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-start;">
                <div>
                    <div style="font-size:12px;font-weight:700;color:#2563eb;text-transform:uppercase;letter-spacing:.04em;">{{ $this->record->parent_branch_id ? 'Sub-Branch Profile' : 'Branch Profile' }}</div>
                    <div style="margin-top:8px;font-size:28px;font-weight:800;color:#0f172a;">{{ $this->record->name }}</div>
                    <div style="margin-top:6px;font-size:13px;color:#64748b;">
                        Code: {{ $this->record->code }} • District: {{ $this->record->district?->name ?? '-' }} • Type: {{ $this->record->bankingType?->name ?? '-' }}
                        @if($this->record->parentBranch) • Main Branch: {{ $this->record->parentBranch->name }} @endif
                    </div>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:14px;padding:12px 16px;min-width:120px;">
                        <div style="font-size:12px;color:#64748b;">Employees</div>
                        <div style="font-size:24px;font-weight:800;color:#0f172a;">{{ \App\Models\User::where('branch_id',$this->record->id)->count() }}</div>
                    </div>
                    <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:14px;padding:12px 16px;min-width:120px;">
                        <div style="font-size:12px;color:#64748b;">KPI Assignments</div>
                        <div style="font-size:24px;font-weight:800;color:#0f172a;">{{ \App\Models\EmployeeKpiAssignment::where('branch_id',$this->record->id)->count() }}</div>
                    </div>
                    <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:14px;padding:12px 16px;min-width:120px;">
                        <div style="font-size:12px;color:#64748b;">Reports</div>
                        <div style="font-size:24px;font-weight:800;color:#0f172a;">{{ \App\Models\DailyPerformanceReport::where('branch_id',$this->record->id)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @foreach(['employees' => 'Employees', 'kpis' => 'KPI Targets', 'achievements' => 'Achievements', 'subbranches' => 'Sub-Branches'] as $key => $label)
                <button type="button" @click="tab='{{ $key }}'" :style="tab==='{{ $key }}' ? 'background:#2563eb;color:#fff;border:1px solid #2563eb;' : 'background:#fff;color:#374151;border:1px solid #d1d5db;'" style="padding:10px 14px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;">{{ $label }}</button>
            @endforeach
        </div>

        <div x-show="tab==='employees'" style="border:0.5px solid #e5e7eb;border-radius:16px;background:#fff;overflow:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#f8fafc;"><tr><th style="padding:12px 14px;text-align:left;">Name</th><th style="padding:12px 14px;text-align:left;">Position</th><th style="padding:12px 14px;text-align:left;">Email</th><th style="padding:12px 14px;text-align:left;">Phone</th></tr></thead><tbody>
            @forelse($this->getEmployees() as $employee)
                <tr style="border-top:1px solid #eef2f7;"><td style="padding:12px 14px;font-weight:600;color:#0f172a;">{{ $employee->name }}</td><td style="padding:12px 14px;">{{ $employee->jobPosition?->name ?? $employee->job_title ?? '-' }}</td><td style="padding:12px 14px;">{{ $employee->email }}</td><td style="padding:12px 14px;">{{ $employee->phone ?? '-' }}</td></tr>
            @empty
                <tr><td colspan="4" style="padding:24px;text-align:center;color:#64748b;">No employees found.</td></tr>
            @endforelse
            </tbody></table>
        </div>

        <div x-show="tab==='kpis'" x-cloak style="border:0.5px solid #e5e7eb;border-radius:16px;background:#fff;overflow:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#f8fafc;"><tr><th style="padding:12px 14px;text-align:left;">Employee</th><th style="padding:12px 14px;text-align:left;">KPI</th><th style="padding:12px 14px;text-align:left;">Target</th><th style="padding:12px 14px;text-align:left;">Period</th></tr></thead><tbody>
            @forelse($this->getKpiTargets() as $item)
                <tr style="border-top:1px solid #eef2f7;"><td style="padding:12px 14px;font-weight:600;color:#0f172a;">{{ $item->employee?->name ?? '-' }}</td><td style="padding:12px 14px;">{{ $item->kpi?->name ?? '-' }}</td><td style="padding:12px 14px;">{{ $item->target_value }}</td><td style="padding:12px 14px;">{{ $item->period_start }} - {{ $item->period_end }}</td></tr>
            @empty
                <tr><td colspan="4" style="padding:24px;text-align:center;color:#64748b;">No KPI targets found.</td></tr>
            @endforelse
            </tbody></table>
        </div>

        <div x-show="tab==='achievements'" x-cloak style="border:0.5px solid #e5e7eb;border-radius:16px;background:#fff;overflow:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#f8fafc;"><tr><th style="padding:12px 14px;text-align:left;">Date</th><th style="padding:12px 14px;text-align:left;">Employee</th><th style="padding:12px 14px;text-align:left;">Score</th><th style="padding:12px 14px;text-align:left;">Status</th></tr></thead><tbody>
            @forelse($this->getAchievements() as $report)
                <tr style="border-top:1px solid #eef2f7;"><td style="padding:12px 14px;">{{ $report->business_date?->format('Y-m-d') ?? '-' }}</td><td style="padding:12px 14px;font-weight:600;color:#0f172a;">{{ $report->employee?->name ?? '-' }}</td><td style="padding:12px 14px;">{{ $report->overall_score }}%</td><td style="padding:12px 14px;">{{ $report->status }}</td></tr>
            @empty
                <tr><td colspan="4" style="padding:24px;text-align:center;color:#64748b;">No performance reports found.</td></tr>
            @endforelse
            </tbody></table>
        </div>

        <div x-show="tab==='subbranches'" x-cloak style="border:0.5px solid #e5e7eb;border-radius:16px;background:#fff;overflow:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;"><thead style="background:#f8fafc;"><tr><th style="padding:12px 14px;text-align:left;">Sub-Branch</th><th style="padding:12px 14px;text-align:left;">Code</th><th style="padding:12px 14px;text-align:left;">Grade</th></tr></thead><tbody>
            @forelse($this->record->subBranches()->orderBy('name')->get() as $sub)
                <tr style="border-top:1px solid #eef2f7;"><td style="padding:12px 14px;font-weight:600;color:#0f172a;">{{ $sub->name }}</td><td style="padding:12px 14px;">{{ $sub->code }}</td><td style="padding:12px 14px;">{{ $sub->grade ?? '-' }}</td></tr>
            @empty
                <tr><td colspan="3" style="padding:24px;text-align:center;color:#64748b;">No sub-branches found.</td></tr>
            @endforelse
            </tbody></table>
        </div>
    </div>
</x-filament-panels::page>
