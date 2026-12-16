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
        .ep-main { padding:24px; min-width:0; }
        .ep-section-title { font-size:1.05rem; font-weight:800; color:#0f172a; margin-bottom:4px; }
        .ep-section-sub { color:#64748b; font-size:.875rem; margin-bottom:18px; }
        .ep-fields { display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:14px; }
        .ep-field { padding:14px 16px; background:#f8fbff; border:1px solid #e6eef8; border-radius:14px; }
        .ep-field-k { font-size:12px; font-weight:700; color:#64748b; margin-bottom:6px; text-transform:uppercase; letter-spacing:.02em; }
        .ep-field-v { font-size:14px; font-weight:600; color:#0f172a; word-break:break-word; }
        .dark .ep-card { background: linear-gradient(180deg, rgb(24 24 27) 0%, rgb(20 20 23) 100%) !important; border-color: rgba(63,63,70,.9); border-top-color: #2563EB; color: #e4e4e7; }
        .dark .ep-name, .dark .ep-meta-v, .dark .ep-section-title, .dark .ep-field-v { color: #f8fafc; }
        .dark .ep-muted, .dark .ep-meta-k, .dark .ep-section-sub, .dark .ep-field-k { color: #a1a1aa; }
        .dark .ep-field { background: rgb(39 39 42); border-color: rgba(63,63,70,.9); }
        @media (max-width: 1024px) { .ep-grid { grid-template-columns: 1fr; } .ep-side{position:static;} }
        @media (max-width: 640px) { .ep-fields { grid-template-columns: 1fr; } .ep-main, .ep-side { padding:16px; } }
    </style>

    <div class="ep-wrap" x-data="{ tab: 'profile' }">
        <div class="ep-grid">
            <aside class="ep-card ep-side">
                <div class="ep-avatar">
                    <img src="{{ $photo }}" alt="{{ $fullName }}">
                    <div class="ep-name">{{ $fullName }}</div>
                    <div class="ep-muted">{{ $r->email ?? '-' }}</div>
                </div>
                <div class="ep-meta">
                    <div class="ep-meta-row"><span class="ep-meta-k">Domain</span><span class="ep-meta-v">{{ $r->domain ?: '-' }}</span></div>
                    <div class="ep-meta-row"><span class="ep-meta-k">Phone</span><span class="ep-meta-v">{{ $r->phone ?: '-' }}</span></div>
                    <div class="ep-meta-row"><span class="ep-meta-k">Status</span><span class="ep-meta-v"><span class="ep-badge" style="background:{{ $statusColor[0] }};color:{{ $statusColor[1] }};">{{ ucfirst($status) }}</span></span></div>
                    <div class="ep-meta-row"><span class="ep-meta-k">Account Status</span><span class="ep-meta-v">@if($r->is_active)<span class="ep-badge ep-badge-ok">Active</span>@else<span class="ep-badge ep-badge-no">Inactive</span>@endif</span></div>
                </div>
            </aside>

            <section class="ep-card ep-main">
                <x-filament::tabs label="Profile sections">
                    <x-filament::tabs.item alpine-active="tab === 'profile'" icon="heroicon-o-user" x-on:click="tab = 'profile'">Profile</x-filament::tabs.item>
                    <x-filament::tabs.item alpine-active="tab === 'account'" icon="heroicon-o-identification" x-on:click="tab = 'account'">Account</x-filament::tabs.item>
                    <x-filament::tabs.item alpine-active="tab === 'security'" icon="heroicon-o-lock-closed" x-on:click="tab = 'security'">Security</x-filament::tabs.item>
                    <x-filament::tabs.item alpine-active="tab === 'status'" icon="heroicon-o-shield-check" x-on:click="tab = 'status'">Status</x-filament::tabs.item>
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
                </div>

                <div x-show="tab === 'account'" x-cloak>
                    <div class="ep-section-title">Account</div>
                    <div class="ep-section-sub">Account identity and contact details.</div>
                    <div class="ep-fields">
                        <div class="ep-field"><div class="ep-field-k">Email Address</div><div class="ep-field-v">{{ $r->email ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Phone</div><div class="ep-field-v">{{ $r->phone ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Domain</div><div class="ep-field-v">{{ $r->domain ?: '-' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Employee ID</div><div class="ep-field-v">{{ $r->employee_number ?: '-' }}</div></div>
                    </div>
                </div>

                <div x-show="tab === 'security'" x-cloak>
                    <div class="ep-section-title">Security</div>
                    <div class="ep-section-sub">Security and access controls.</div>
                    <div class="ep-fields">
                        <div class="ep-field"><div class="ep-field-k">MFA</div><div class="ep-field-v">{{ $r->mfa_enabled ? 'Enabled' : 'Disabled' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Locked</div><div class="ep-field-v">{{ $r->is_locked ? 'Yes' : 'No' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Must Change Password</div><div class="ep-field-v">{{ $r->must_change_password ? 'Yes' : 'No' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Last Login</div><div class="ep-field-v">{{ $r->last_login_at ? \Illuminate\Support\Carbon::parse($r->last_login_at)->format('M d, Y H:i') : 'Never' }}</div></div>
                    </div>
                </div>

                <div x-show="tab === 'status'" x-cloak>
                    <div class="ep-section-title">Status</div>
                    <div class="ep-section-sub">Current account state.</div>
                    <div class="ep-fields">
                        <div class="ep-field"><div class="ep-field-k">Status</div><div class="ep-field-v">{{ ucfirst($status) }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Active</div><div class="ep-field-v">{{ $r->is_active ? 'Yes' : 'No' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">Locked</div><div class="ep-field-v">{{ $r->is_locked ? 'Yes' : 'No' }}</div></div>
                        <div class="ep-field"><div class="ep-field-k">MFA</div><div class="ep-field-v">{{ $r->mfa_enabled ? 'Enabled' : 'Disabled' }}</div></div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-filament-panels::page>
