<x-filament-panels::page>
    <style>
        .ugg-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px}
        @media (max-width:1400px){.ugg-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
        @media (max-width:1024px){.ugg-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
        @media (max-width:768px){.ugg-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media (max-width:520px){.ugg-grid{grid-template-columns:repeat(1,minmax(0,1fr))}}
        .ugg-card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:16px;box-shadow:0 6px 18px rgba(15,23,42,.05);text-decoration:none;display:flex;flex-direction:column;gap:12px;transition:all .18s ease;min-height:150px}
        .ugg-card:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(37,99,235,.12);border-color:#bfdbfe}
        .ugg-top{display:flex;align-items:flex-start;justify-content:space-between;gap:10px}
        .ugg-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:14px;box-shadow:inset 0 0 0 1px rgba(255,255,255,.25)}
        .ugg-status{font-size:10px;font-weight:800;padding:5px 8px;border-radius:999px;text-transform:uppercase;letter-spacing:.04em}
        .ugg-status.on{background:#ecfdf5;color:#047857}
        .ugg-status.off{background:#fef2f2;color:#b91c1c}
        .ugg-name{font-size:14px;font-weight:800;color:#0f172a;line-height:1.3;min-height:36px}
        .ugg-desc{font-size:12px;color:#64748b;line-height:1.45;min-height:34px}
        .ugg-meta{display:flex;gap:8px;flex-wrap:wrap;margin-top:auto}
        .ugg-pill{display:inline-flex;align-items:center;gap:6px;padding:6px 9px;border-radius:999px;font-size:11px;font-weight:700;background:#eff6ff;color:#1d4ed8}
        .ugg-pill.gray{background:#f8fafc;color:#475569;border:1px solid #e5e7eb}
    </style>

    <div class="ugg-grid">
        @foreach($groups as $group)
            @php
                $initials = collect(preg_split('/\s+/', trim($group->name)))->filter()->take(2)->map(fn($p)=>mb_strtoupper(mb_substr($p,0,1)))->implode('');
                $color = $group->color ?: '#3B82F6';
            @endphp
            <a class="ugg-card" href="{{ \App\Filament\Resources\UserGroups\UserGroupResource::getUrl('view', ['record' => $group]) }}">
                <div class="ugg-top">
                    <div class="ugg-icon" style="background: linear-gradient(135deg, {{ $color }}, #1d4ed8);">
                        {{ $initials ?: 'UG' }}
                    </div>
                    <span class="ugg-status {{ $group->is_active ? 'on' : 'off' }}">{{ $group->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
                <div>
                    <div class="ugg-name">{{ $group->name }}</div>
                    <div class="ugg-desc">{{ \Illuminate\Support\Str::limit($group->description ?: 'User group for BPMS access and employee grouping.', 60) }}</div>
                </div>
                <div class="ugg-meta">
                    <span class="ugg-pill">
                        <x-filament::icon icon="heroicon-m-users" style="width:14px;height:14px;" />
                        {{ $group->users_count }} Employees
                    </span>
                    <span class="ugg-pill gray">
                        <x-filament::icon icon="heroicon-m-key" style="width:14px;height:14px;" />
                        {{ $group->permissions_count }} Perms
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</x-filament-panels::page>
