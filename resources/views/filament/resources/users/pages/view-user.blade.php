<x-filament-panels::page>
    @php
        $r = $this->record;
        $fullName = trim(collect([$r->first_name, $r->father_name, $r->last_name])->filter()->implode(' ')) ?: ($r->name ?? '-');
        $photo = $r->photo ? \Illuminate\Support\Facades\Storage::url($r->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(trim(($r->first_name ?? '') . ' ' . ($r->father_name ?? ''))) . '&background=2563EB&color=fff&size=256';
        $status = $r->status ?? '-';
        $statusColor = match($status) {
            'active' => ['#ecfdf5','#047857'],
            'locked', 'inactive' => ['#fef2f2','#b91c1c'],
            'pending' => ['#fffbeb','#b45309'],
            default => ['#f1f5f9','#475569'],
        };
        $assignments = \App\Models\EmployeeKpiAssignment::query()->where('employee_id', $r->id)->with('kpi')->latest('id')->limit(20)->get();
        $reportsCount = \App\Models\DailyPerformanceReport::query()->where('employee_id', $r->id)->count();
        $approvedCount = \App\Models\DailyPerformanceReport::query()->where('employee_id', $r->id)->where('status','final_approved')->count();
    @endphp

    <style>
        .ep-wrap { width:100%; }
        .ep-grid { display:grid; grid-template-columns: 320px minmax(0,1fr); gap:24px; align-items:start; }
        .ep-card { background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%); border:1px solid #DCE5F2; border-top:4px solid #2563EB; border-radius:24px; box-shadow:0 10px 30px rgba(15,23,42,.06), 0 1px 2px rgba(15,23,42,.04); box-sizing:border-box; }
        .ep-side { padding:28px; position:sticky; top:1rem; }
        .ep-avatar { display:flex; flex-direction:column; align-items:center; gap:10px; text-align:center; padding-bottom:18px; margin-bottom:6px; border-bottom:1px solid rgba(148,163,184,.18); }
        .ep-avatar img { width:140px; height:140px; border-radius:999px; object-fit:cover; border:4px solid #eff6ff; box-shadow:0 8px 20px rgba(37,99,235,.15); background:#fff; }
        .ep-name { font-size:1.2rem; font-weight:800; color:#0f172a; margin-top:6px; }
        .ep-muted { color:#64748b; font-size:.875rem; word-break:break-word; }
        .ep-meta { margin-top:14px; display:flex; flex-direction:column; }
        .ep-meta-row { display:flex; justify-content:space-between; gap:12px; font-size:.875rem; padding:11px 0; border-bottom:1px dashed rgba(148,163,184,.35); }
        .ep-meta-row:last-child { border-bottom:0; padding-bottom:0; }
        .ep-meta-k { color:#64748b; font-weight:500; }
        .ep-meta-v { color:#0f172a; font-weight:700; text-align:right; word-break:break-word; }
        .ep-badge { display:inline-flex; align-items:center; padding:3px 12px; border-radius:999px; font-size:.72rem; font-weight:700; }
        .ep-badge-ok { background:#ecfdf5; color:#047857; }
        .ep-badge-no { background:#fef2f2; color:#b91c1c; }
        .ep-main { padding:24px; min-width:0; border-top:1px solid #DCE5F2; }
        .ep-section-title { font-size:1.05rem; font-weight:800; color:#0f172a; margin-bottom:4px; }
        .ep-section-sub { color:#64748b; font-size:.875rem; margin-bottom:18px; }
        .ep-fields { display:grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap:14px; }
        .ep-field { padding:14px 16px; background:#f8fbff; border:1px solid #e6eef8; border-radius:14px; }
        .ep-field-k { font-size:12px; font-weight:700; color:#64748b; margin-bottom:6px; text-transform:uppercase; letter-spacing:.02em; }
        .ep-field-v { font-size:14px; font-weight:600; color:#0f172a; word-break:break-word; }
        .ep-divider { margin:24px 0 18px; border:0; border-top:1px solid #e6eef8; }
        .ep-table { width:100%; border-collapse:collapse; font-size:13px; }
        .ep-table th { text-align:left; padding:10px 12px; background:#f8fafc; border-bottom:1px solid #e5e7eb; color:#64748b; font-weight:700; }
        .ep-table td { padding:10px 12px; border-bottom:1px solid #f1f5f9; color:#0f172a; }
        .dark .ep-card { background: linear-gradient(180deg, rgb(24 24 27) 0%, rgb(20 20 23) 100%) !important; border-color: rgba(63,63,70,.9); border-top-color: #2563EB; color: #e4e4e7; }
        .dark .ep-main { border-top-color: rgba(63,63,70,.9); }
        .dark .ep-name, .dark .ep-meta-v, .dark .ep-section-title, .dark .ep-field-v { color: #f8fafc; }
        .dark .ep-muted, .dark .ep-meta-k, .dark .ep-section-sub, .dark .ep-field-k { color: #a1a1aa; }
        .dark .ep-field { background: rgb(39 39 42); border-color: rgba(63,63,70,.9); }
        .dark .ep-divider { border-top-color: rgba(63,63,70,.9); }
        .dark .ep-table th { background: rgb(39 39 42); color:#a1a1aa; border-bottom-color: rgba(63,63,70,.9); }
        .dark .ep-table td { color:#f8fafc; border-bottom-color: rgba(63,63,70,.5); }
        @media (max-width: 1024px) { .ep-grid { grid-template-columns: 1fr; } .ep-side{position:static;} }
        @media (max-width: 900px) { .ep-fields { grid-template-columns: repeat(2, minmax(0,1fr)); } } @media (max-width: 640px) { .ep-fields { grid-template-columns: 1fr; } .ep-main, .ep-side { padding:16px; } }
    </style>

    <div class="ep-wrap" x-data="{ tab: 'profile' }">
        <div class="ep-grid">
            <aside class="ep-card ep-side">
                <div class="ep-avatar">
                    <label for="photoUploadInput" style="cursor:pointer;display:inline-block;">
                        <img src="{{ $photo }}" alt="{{ $fullName }}" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode(trim(($r->first_name ?? '') . ' ' . ($r->father_name ?? ''))) }}&background=2563EB&color=fff&size=256';">
                    </label>
                    <input id="photoUploadInput" type="file" wire:model="photoUpload" accept="image/*" style="display:none;">
                    <div wire:loading wire:target="photoUpload" style="font-size:12px;color:#2563EB;">Uploading...</div>
                    @error('photoUpload') <div style="font-size:12px;color:#dc2626;">{{ $message }}</div> @enderror
                    <div class="ep-name">{{ $fullName }}</div>
                    <div class="ep-muted">{{ $r->email ?? '-' }}</div>
                    <div style="font-size:11px;color:#64748b;">Click photo to upload</div>
                </div>
                <div class="ep-meta">
                    <div class="ep-meta-row"><span class="ep-meta-k">Domain</span><span class="ep-meta-v">{{ $r->domain ?: '-' }}</span></div>
                    <div class="ep-meta-row"><span class="ep-meta-k">Phone</span><span class="ep-meta-v">{{ $r->phone ?: '-' }}</span></div>
                    <div class="ep-meta-row"><span class="ep-meta-k">Status</span><span class="ep-meta-v"><span class="ep-badge" style="background:{{ $statusColor[0] }};color:{{ $statusColor[1] }};">{{ ucfirst($status) }}</span></span></div>
                </div>
            </aside>

            <section class="ep-card ep-main">
                <x-filament::tabs label="Profile sections">
                    <x-filament::tabs.item alpine-active="tab === 'profile'" icon="heroicon-o-user" x-on:click="tab = 'profile'">Profile</x-filament::tabs.item>
                    <x-filament::tabs.item alpine-active="tab === 'assignment'" icon="heroicon-o-briefcase" x-on:click="tab = 'assignment'">Assignment</x-filament::tabs.item>
                    <x-filament::tabs.item alpine-active="tab === 'performance'" icon="heroicon-o-chart-bar" x-on:click="tab = 'performance'">Performance</x-filament::tabs.item>
                    <x-filament::tabs.item alpine-active="tab === 'credential'" icon="heroicon-o-key" x-on:click="tab = 'credential'">Credential</x-filament::tabs.item>
                    <x-filament::tabs.item alpine-active="tab === 'assign_kpi'" icon="heroicon-o-clipboard-document-check" x-on:click="tab = 'assign_kpi'">Assign KPI</x-filament::tabs.item>
                </x-filament::tabs>
                <div style="height:18px"></div>

                <div x-show="tab === 'profile'" x-cloak>
                    <div class="ep-section-title">Profile Information</div>
                    <div class="ep-section-sub">Permanent employee information.</div>
                    <div class="ep-fields">
                        <div class="ep-field"><div class="ep-field-k">Full Name</div><div class="ep-field-v">{{ $fullName }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Domain</div><div class="ep-field-v">{{ $r->domain ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">First Name</div><div class="ep-field-v">{{ $r->first_name ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Father Name</div><div class="ep-field-v">{{ $r->father_name ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Last Name</div><div class="ep-field-v">{{ $r->last_name ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Gender</div><div class="ep-field-v">{{ $r->gender ? ucfirst($r->gender) : '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Education Level</div><div class="ep-field-v">{{ $r->education_level ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Date of Birth</div><div class="ep-field-v">{{ $r->date_of_birth ? \Illuminate\Support\Carbon::parse($r->date_of_birth)->format('M d, Y') : '-' }}</div></div>
                    </div>

                    <hr class="ep-divider">
                    <div class="ep-section-title">Account</div>
                    <div class="ep-section-sub">Account identity and contact details.</div>
                    <div class="ep-fields">
                        <div class="ep-field"><div class="ep-field-k">Email Address</div><div class="ep-field-v">{{ $r->email ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Phone</div><div class="ep-field-v">{{ $r->phone ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Domain</div><div class="ep-field-v">{{ $r->domain ?: '-' }}</div></div>
                    </div>

                    <hr class="ep-divider">
                    <div class="ep-section-title">Security</div>
                    <div class="ep-section-sub">Security and access controls.</div>
                    <div class="ep-fields">
                        <div class="ep-field"><div class="ep-field-k">MFA</div><div class="ep-field-v">{{ $r->mfa_enabled ? 'Enabled' : 'Disabled' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Locked</div><div class="ep-field-v">{{ $r->is_locked ? 'Yes' : 'No' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Must Change Password</div><div class="ep-field-v">{{ $r->must_change_password ? 'Yes' : 'No' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Last Login</div><div class="ep-field-v">{{ $r->last_login_at ? \Illuminate\Support\Carbon::parse($r->last_login_at)->format('M d, Y H:i') : 'Never' }}</div></div>
                    </div>

                    <hr class="ep-divider">
                    <div class="ep-section-title">Status</div>
                    <div class="ep-section-sub">Current account state.</div>
                    <div class="ep-fields">
                        <div class="ep-field"><div class="ep-field-k">Status</div><div class="ep-field-v">{{ ucfirst($status) }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Active</div><div class="ep-field-v">{{ $r->is_active ? 'Yes' : 'No' }}</div></div>
                    </div>
                </div>

                <div x-show="tab === 'assignment'" x-cloak>
                    <div class="ep-section-title">Assignment</div>
                    <div class="ep-section-sub">Organizational and role assignment (latest assignment displayed).</div>
                    @php
                        $districts = \App\Models\District::orderBy('name')->get(['id','name']);
                        $branchesQuery = \App\Models\Branch::query()->orderBy('name');
                        if (!empty($this->assignment_district_id)) {
                            $branchesQuery->where('district_id', $this->assignment_district_id);
                        }
                        $branches = $branchesQuery->get(['id','name']);
                        $positions = \App\Models\JobPosition::orderBy('name')->get(['id','name']);
                        $usersList = \App\Models\User::orderBy('name')->limit(200)->get(['id','name']);
                    @endphp

                    <form wire:submit.prevent="saveAssignment" style="margin-bottom:20px;overflow:auto;">
                        <table class="ep-table">
                            <thead>
                                <tr>
                                    <th>District</th>
                                    <th>Branch</th>
                                    <th>Grade</th>
                                    <th>Position</th>
                                    <th>Effective Date</th>
                                    <th>Assigned By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <select wire:model.live="assignment_district_id" style="width:100%;min-width:140px;padding:8px 10px;border:1px solid #d1d5db;border-radius:8px;background:#fff;">
                                            <option value="">Select district</option>
                                            @foreach($districts as $d)
                                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select wire:model="assignment_branch_id" style="width:100%;min-width:140px;padding:8px 10px;border:1px solid #d1d5db;border-radius:8px;background:#fff;">
                                            <option value="">Select branch</option>
                                            @foreach($branches as $b)
                                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select wire:model="assignment_grade" style="width:100%;min-width:90px;padding:8px 10px;border:1px solid #d1d5db;border-radius:8px;background:#fff;">
                                            <option value="">Grade</option>
                                            @foreach(['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII','XIII','XIV','XV'] as $g)
                                                <option value="{{ $g }}">{{ $g }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select wire:model="assignment_position_id" style="width:100%;min-width:160px;padding:8px 10px;border:1px solid #d1d5db;border-radius:8px;background:#fff;">
                                            <option value="">Select position</option>
                                            @foreach($positions as $p)
                                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="date" wire:model="assignment_effective_date" min="{{ now()->toDateString() }}" style="width:100%;min-width:140px;padding:8px 10px;border:1px solid #d1d5db;border-radius:8px;background:#fff;">
                                    </td>
                                    <td style="color:#64748b;">{{ auth()->user()?->name ?? '-' }}</td>
                                    <td>
                                        <button type="submit" style="padding:8px 14px;border-radius:8px;border:1px solid #2563EB;background:#2563EB;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">Save</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </form>

                    <hr class="ep-divider">
                    <div class="ep-section-title" style="font-size:.95rem;">Assignment History</div>
                    @php
                        $history = \App\Models\EmployeeAssignment::query()
                            ->where('user_id', $r->id)
                            ->with(['district','branch','jobPosition','assignedBy'])
                            ->latest('id')
                            ->limit(50)
                            ->get();
                    @endphp
                    <div style="overflow:auto;max-height:320px;">
                        <table class="ep-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>District</th>
                                    <th>Branch</th>
                                    <th>Grade</th>
                                    <th>Position</th>
                                    <th>Effective Date</th>
                                    <th>Assigned By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($history as $i => $h)
                                    <tr style="{{ $i === 0 ? 'background:#f8fbff;' : '' }}">
                                        <td>{{ $i + 1 }} @if($i === 0)<span style="margin-left:6px;font-size:10px;font-weight:700;color:#2563EB;">Latest</span>@endif</td>
                                        <td>{{ $h->district?->name ?? '-' }}</td>
                                        <td>{{ $h->branch?->name ?? '-' }}</td>
                                        <td>{{ $h->grade ?: '-' }}</td>
                                        <td>{{ $h->jobPosition?->name ?? '-' }}</td>
                                        <td>{{ $h->effective_date ? \Illuminate\Support\Carbon::parse($h->effective_date)->format('M d, Y') : '-' }}</td>
                                        <td>{{ $h->assignedBy?->name ?? '-' }}</td>
                                        <td>
                                            @if($i === 0)
                                                <button type="button" wire:click="editAssignment({{ $h->id }})" style="padding:6px 10px;border-radius:8px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;">Edit</button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" style="padding:18px;color:#64748b;text-align:center;">No assignment history found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="tab === 'performance'" x-cloak>
                    <div class="ep-section-title">Performance</div>
                    <div class="ep-section-sub">KPI assignments and performance summary.</div>
                    <div class="ep-fields" style="margin-bottom:18px;">
                        <div class="ep-field"><div class="ep-field-k">KPI Assignments</div><div class="ep-field-v">{{ $assignments->count() }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Daily Reports</div><div class="ep-field-v">{{ $reportsCount }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Approved Reports</div><div class="ep-field-v">{{ $approvedCount }}</div></div>
                    </div>

                    <div style="overflow:auto;">
                        <table class="ep-table">
                            <thead>
                                <tr>
                                    <th>KPI</th>
                                    <th>Target</th>
                                    <th>Period Start</th>
                                    <th>Period End</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assignments as $a)
                                    <tr>
                                        <td>{{ $a->kpi?->name ?? '-' }}</td>
                                        <td>{{ $a->target_value ?? '-' }}</td>
                                        <td>{{ $a->period_start ? \Illuminate\Support\Carbon::parse($a->period_start)->format('M d, Y') : '-' }}</td>
                                        <td>{{ $a->period_end ? \Illuminate\Support\Carbon::parse($a->period_end)->format('M d, Y') : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" style="padding:18px;color:#64748b;text-align:center;">No KPI assignments found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="tab === 'credential'" x-cloak>
                    <div class="ep-section-title">Credential</div>
                    <div class="ep-section-sub">Login and credential information.</div>
                    <div class="ep-fields" style="margin-bottom:20px;">
                        <div class="ep-field"><div class="ep-field-k">Domain</div><div class="ep-field-v">{{ $r->domain ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Email Address</div><div class="ep-field-v">{{ $r->email ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Password</div><div class="ep-field-v">{{ $r->password ? 'Set' : 'Not Set' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Must Change Password</div><div class="ep-field-v">{{ $r->must_change_password ? 'Yes' : 'No' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Last Login</div><div class="ep-field-v">{{ $r->last_login_at ? \Illuminate\Support\Carbon::parse($r->last_login_at)->format('M d, Y H:i') : 'Never' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">MFA</div><div class="ep-field-v">{{ $r->mfa_enabled ? 'Enabled' : 'Disabled' }}</div></div>
                    </div>

                    <hr class="ep-divider">
                    <div class="ep-section-title" style="font-size:.95rem;">Create / Update Account</div>
                    <div class="ep-section-sub">Set login email and password for this employee.</div>
                    <form wire:submit.prevent="saveCredential">
                        <div class="ep-fields">
                            <div class="ep-field">
                                <div class="ep-field-k">Email Address</div>
                                <input type="email" wire:model="credential_email" placeholder="Enter email" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;">
                                @error('credential_email') <div style="margin-top:6px;font-size:12px;color:#dc2626;">{{ $message }}</div> @enderror
                            </div>
                            <div class="ep-field">
                                <div class="ep-field-k">Password</div>
                                <input type="text" value="Auto generated OTP" disabled style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:10px;background:#f9fafb;color:#6b7280;">
                            </div>
                        </div>
                        <div style="margin-top:14px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                            <button type="submit" style="padding:10px 16px;border-radius:10px;border:1px solid #2563EB;background:#2563EB;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">Generate OTP / Create Account</button>
                            @if($this->generated_password)
                                <div style="padding:10px 14px;border-radius:10px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:13px;">
                                    Generated OTP: <strong>{{ $this->generated_password }}</strong>
                                </div>
                            @endif
                        </div>
                    </form>
                </div>

                <div x-show="tab === 'assign_kpi'" x-cloak>
                    <div class="ep-section-title">Assign KPI</div>
                    <div class="ep-section-sub">Assign KPI to this employee based on current job position.</div>
                    <div style="margin-bottom:14px;font-size:13px;color:#475569;">
                        <strong>Current Position:</strong> {{ $r->jobPosition?->name ?? 'Not assigned' }}
                    </div>
                    @if(! $r->job_position_id)
                        <div style="margin-bottom:14px;padding:10px 12px;border-radius:10px;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;font-size:13px;">
                            Assign a job position first (Assignment tab) to see position KPIs.
                        </div>
                    @endif
                    @php
                        $currentPositionId = $r->job_position_id;
                        $kpis = collect();
                        if ($currentPositionId) {
                            $kpiIds = \App\Models\PositionKpiTemplate::where('job_position_id', $currentPositionId)->pluck('kpi_id');
                            $kpis = \App\Models\Kpi::whereIn('id', $kpiIds)->orderBy('name')->get(['id','name']);
                        }
                    @endphp
                    <form wire:submit.prevent="saveKpiAssignment" style="margin-bottom:18px;">
                        <div class="ep-fields">
                            <div class="ep-field">
                                <div class="ep-field-k">KPI</div>
                                <select wire:model="assign_kpi_id" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;">
                                    <option value="">Select KPI</option>
                                    @foreach($kpis as $k)
                                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                                    @endforeach
                                </select>
                                @error('assign_kpi_id') <div style="margin-top:6px;font-size:12px;color:#dc2626;">{{ $message }}</div> @enderror
                            </div>
                            <div class="ep-field">
                                <div class="ep-field-k">Target</div>
                                <input type="number" step="any" wire:model="assign_kpi_target" placeholder="Target value" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;">
                            </div>
                            <div class="ep-field">
                                <div class="ep-field-k">Period Start</div>
                                <input type="date" wire:model="assign_kpi_period_start" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;">
                            </div>
                            <div class="ep-field">
                                <div class="ep-field-k">Period End</div>
                                <input type="date" wire:model="assign_kpi_period_end" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;">
                                @error('assign_kpi_period_end') <div style="margin-top:6px;font-size:12px;color:#dc2626;">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div style="margin-top:14px;">
                            <button type="submit" style="padding:10px 16px;border-radius:10px;border:1px solid #2563EB;background:#2563EB;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">Assign KPI</button>
                        </div>
                    </form>

                    <hr class="ep-divider">
                    <div class="ep-section-title" style="font-size:.95rem;">Assigned KPIs</div>
                    <div style="overflow:auto;max-height:320px;">
                        <table class="ep-table">
                            <thead><tr><th>KPI</th><th>Target</th><th>Period Start</th><th>Period End</th></tr></thead>
                            <tbody>
                                @forelse($assignments as $a)
                                    <tr>
                                        <td>{{ $a->kpi?->name ?? '-' }}</td>
                                        <td>{{ $a->target_value ?? '-' }}</td>
                                        <td>{{ $a->period_start ? \Illuminate\Support\Carbon::parse($a->period_start)->format('M d, Y') : '-' }}</td>
                                        <td>{{ $a->period_end ? \Illuminate\Support\Carbon::parse($a->period_end)->format('M d, Y') : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" style="padding:18px;color:#64748b;text-align:center;">No KPI assignments found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-filament-panels::page>
