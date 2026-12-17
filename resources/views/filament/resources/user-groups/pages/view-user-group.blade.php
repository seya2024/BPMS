<x-filament-panels::page>
    <style>
        .ug-wrap{display:grid;gap:16px}
        .ug-hero{background:linear-gradient(135deg,#0f2f6d 0%,#1d4ed8 55%,#3b82f6 100%);border-radius:20px;padding:24px;color:#fff;box-shadow:0 18px 40px rgba(29,78,216,.22);position:relative;overflow:hidden}
        .ug-hero:after{content:"";position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:999px;background:rgba(255,255,255,.08)}
        .ug-hero-grid{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap;position:relative}
        .ug-badge{display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;background:rgba(255,255,255,.14);font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
        .ug-dot{width:10px;height:10px;border-radius:999px;border:2px solid rgba(255,255,255,.7)}
        .ug-title{font-size:28px;font-weight:800;margin:10px 0 6px;line-height:1.1}
        .ug-sub{color:rgba(255,255,255,.86);font-size:14px;max-width:720px}
        .ug-stats{display:grid;grid-template-columns:repeat(3,minmax(120px,1fr));gap:12px;min-width:min(420px,100%)}
        .ug-stat{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.16);border-radius:14px;padding:14px 16px;backdrop-filter:blur(4px)}
        .ug-stat-label{font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:rgba(255,255,255,.75);font-weight:700}
        .ug-stat-value{font-size:24px;font-weight:800;margin-top:6px}
        .ug-card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 8px 24px rgba(15,23,42,.05);overflow:hidden}
        .ug-card-head{padding:18px 20px;border-bottom:1px solid #eef2f7;display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap}
        .ug-card-title{font-size:16px;font-weight:800;color:#0f172a}
        .ug-card-sub{font-size:13px;color:#64748b;margin-top:4px}
        .ug-pill{display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700}
        .ug-table-wrap{overflow:auto}
        .ug-table{width:100%;border-collapse:separate;border-spacing:0}
        .ug-table th{padding:12px 16px;text-align:left;font-size:12px;font-weight:800;color:#475569;text-transform:uppercase;letter-spacing:.04em;background:#f8fafc;border-bottom:1px solid #e5e7eb}
        .ug-table td{padding:14px 16px;font-size:14px;color:#0f172a;border-bottom:1px solid #f1f5f9;vertical-align:middle}
        .ug-table tr:hover td{background:#fafcff}
        .ug-user{display:flex;align-items:center;gap:12px}
        .ug-avatar{width:38px;height:38px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-weight:800;color:#1d4ed8;background:linear-gradient(135deg,#dbeafe,#eff6ff);border:1px solid #bfdbfe;flex:0 0 auto}
        .ug-name{font-weight:700;color:#0f172a}
        .ug-meta{font-size:12px;color:#64748b;margin-top:2px}
        .ug-empty{padding:34px 20px;text-align:center;color:#64748b}
        .ug-empty-title{font-size:15px;font-weight:700;color:#334155;margin-bottom:6px}
        .ug-btn-danger{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:8px;border:1px solid #dc2626;background:transparent;color:#dc2626;font-size:12px;font-weight:600;cursor:pointer;line-height:1.2}
        .ug-btn-danger:hover{background:#fef2f2}
        .ug-muted{color:#64748b}
        @media (max-width: 900px){ .ug-stats{grid-template-columns:repeat(3,1fr);min-width:100%} }
        @media (max-width: 640px){ .ug-stats{grid-template-columns:1fr} .ug-title{font-size:24px} }
    </style>

    <div class="ug-wrap">
        <div class="ug-hero">
            <div class="ug-hero-grid">
                <div>
                    <div class="ug-badge">
                        <span class="ug-dot" style="background: {{ $group->color ?: '#93c5fd' }};"></span>
                        Group Profile
                    </div>
                    <div class="ug-title">{{ $group->name }}</div>
                    <div class="ug-sub">{{ $group->description ?: 'Manage group members, access grouping, and employee assignment from one place.' }}</div>
                </div>
                <div class="ug-stats">
                    <div class="ug-stat">
                        <div class="ug-stat-label">Members</div>
                        <div class="ug-stat-value">{{ $members->count() }}</div>
                    </div>
                    <div class="ug-stat">
                        <div class="ug-stat-label">Status</div>
                        <div class="ug-stat-value" style="font-size:18px;margin-top:10px;">{{ $group->is_active ? 'Active' : 'Inactive' }}</div>
                    </div>
                    <div class="ug-stat">
                        <div class="ug-stat-label">Group Color</div>
                        <div class="ug-stat-value" style="font-size:16px;margin-top:10px;display:flex;align-items:center;gap:8px;">
                            <span style="width:18px;height:18px;border-radius:6px;background:{{ $group->color ?: '#3B82F6' }};border:1px solid rgba(255,255,255,.5);display:inline-block;"></span>
                            {{ $group->color ?: '#3B82F6' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="ug-card" x-data="{ open: false }">
            <div class="ug-card-head" style="cursor:pointer;" @click="open = !open">
                <div>
                    <div class="ug-card-title" style="display:flex;align-items:center;gap:8px;">
                        <span x-text="open ? '▾' : '▸'"></span>
                        Assigned Users
                    </div>
                    <div class="ug-card-sub">List of employees assigned to this group. Use “Add Employee” to add, or remove an employee.</div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="ug-pill">{{ $members->count() }} member(s)</div>
                    <span style="font-size:12px;color:#64748b;font-weight:700;" x-text="open ? 'Hide' : 'Show'"></span>
                </div>
            </div>
            <div x-show="open" x-cloak>

            @if($members->count() > 0)
                <div class="ug-table-wrap">
                    <table class="ug-table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Domain</th>
                                <th>Branch</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th style="text-align:right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($members as $member)
                                @php
                                    $fullName = trim(($member->first_name ?? '') . ' ' . ($member->father_name ?? '') . ' ' . ($member->last_name ?? ''));
                                    $displayName = $fullName !== '' ? $fullName : ($member->name ?? 'Employee');
                                    $initials = collect(preg_split('/\s+/', trim($displayName)))->filter()->take(2)->map(fn($p)=>mb_strtoupper(mb_substr($p,0,1)))->implode('');
                                @endphp
                                <tr wire:key="ug-member-{{ $member->id }}">
                                    <td>
                                        <div class="ug-user">
                                            <div class="ug-avatar">{{ $initials ?: 'U' }}</div>
                                            <div>
                                                <div class="ug-name">{{ $displayName }}</div>
                                                <div class="ug-meta">{{ $member->email ?: 'No email' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="ug-muted">{{ $member->domain ?: '-' }}</td>
                                    <td class="ug-muted">{{ $member->branch?->name ?? '-' }}</td>
                                    <td class="ug-muted">{{ $member->jobPosition?->name ?? ($member->job_title ?? '-') }}</td>
                                    <td>
                                        @if($member->is_active)
                                            <span class="ug-pill" style="background:#ecfdf5;color:#047857;">Active</span>
                                        @else
                                            <span class="ug-pill" style="background:#fef2f2;color:#b91c1c;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="text-align:right;">
                                        <button
                                            type="button"
                                            wire:click="mountAction('removeMember', { userId: {{ $member->id }} })"
                                            class="ug-btn-danger"
                                        >
                                            <x-filament::icon icon="heroicon-m-user-minus" style="width:14px;height:14px;" />
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="ug-empty">
                    <div class="ug-empty-title">No employees in this group yet</div>
                    <div>Click <strong>Add Employee</strong> to assign employees to this group.</div>
                </div>
            @endif
            </div>
        </div>

        <div class="ug-card" x-data="{ open: false }">
            <div class="ug-card-head" style="cursor:pointer;" @click="open = !open">
                <div>
                    <div class="ug-card-title" style="display:flex;align-items:center;gap:8px;">
                        <span x-text="open ? '▾' : '▸'"></span>
                        Assigned Permissions
                    </div>
                    <div class="ug-card-sub">Permissions assigned to this user group.</div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="ug-pill">{{ $permissions->count() }} permission(s)</div>
                    <span style="font-size:12px;color:#64748b;font-weight:700;" x-text="open ? 'Hide' : 'Show'"></span>
                </div>
            </div>
            <div x-show="open" x-cloak>

            @if($permissions->count() > 0)
                <div style="padding:18px 20px;display:grid;gap:16px;">
                    @foreach($permissions->groupBy(fn ($p) => $p->module_label) as $module => $items)
                        <div style="border:1px solid #eef2f7;border-radius:14px;overflow:hidden;">
                            <div style="padding:10px 14px;background:#f8fafc;border-bottom:1px solid #eef2f7;display:flex;justify-content:space-between;align-items:center;gap:10px;">
                                <div style="font-size:13px;font-weight:800;color:#0f172a;">{{ $module }}</div>
                                <div style="font-size:11px;font-weight:700;color:#475569;background:#fff;border:1px solid #e5e7eb;border-radius:999px;padding:3px 8px;">{{ $items->count() }}</div>
                            </div>
                            <div style="padding:14px;display:flex;flex-wrap:wrap;gap:10px;">
                                @foreach($items as $permission)
                                    <span style="display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:999px;background:#eff6ff;border:1px solid #bfdbfe;color:#1e3a8a;font-size:12px;font-weight:700;">
                                        <span>{{ $permission->display_name ?: $permission->name }}</span>
                                        <span style="color:#64748b;font-weight:600;">{{ $permission->name }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="ug-empty">
                    <div class="ug-empty-title">No permissions assigned yet</div>
                    <div>Use <strong>Assign Permissions</strong> to assign permissions to this group.</div>
                </div>
            @endif
            </div>
        </div>
    </div>
</x-filament-panels::page>
