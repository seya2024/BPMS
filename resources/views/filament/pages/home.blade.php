<x-filament-panels::page>
    @php
        $user = auth()->user();
        $name = $user?->name ?? '-';
        $workingUnit = '-';
        if ($user) {
            $type = $user->working_unit_type ?? null;
            if ($type === 'Branch') {
                $workingUnit = 'Branch' . ($user->branch?->name ? ' - ' . $user->branch->name : '');
            } elseif ($type === 'District') {
                $workingUnit = 'District' . ($user->district?->name ? ' - ' . $user->district->name : '');
            } elseif ($type) {
                $workingUnit = $type;
            } elseif ($user->branch?->name) {
                $workingUnit = 'Branch - ' . $user->branch->name;
            } elseif ($user->district?->name) {
                $workingUnit = 'District - ' . $user->district->name;
            }
        }
    @endphp

    <div style="max-width:760px;">
        <div style="background:#ffffff;border:1px solid #dbe7f5;border-radius:20px;padding:28px 28px;box-shadow:0 10px 28px rgba(37,99,235,.10);">
            <div style="display:inline-flex;align-items:center;gap:8px;padding:7px 12px;border-radius:999px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:12px;font-weight:700;">
                <x-filament::icon icon="heroicon-m-home" class="h-4 w-4" />
                Home
            </div>

            <div style="margin-top:22px;display:grid;gap:14px;">
                <div style="display:flex;gap:12px;align-items:flex-start;padding:14px 16px;background:#f8fbff;border:1px solid #e6eef8;border-radius:14px;">
                    <div style="min-width:140px;font-size:13px;font-weight:800;color:#023E8A;">Welcome</div>
                    <div style="font-size:14px;font-weight:600;color:#0f172a;">{{ $name }}</div>
                </div>
                <div style="display:flex;gap:12px;align-items:flex-start;padding:14px 16px;background:#f8fbff;border:1px solid #e6eef8;border-radius:14px;">
                    <div style="min-width:140px;font-size:13px;font-weight:800;color:#023E8A;">Working Unit</div>
                    <div style="font-size:14px;font-weight:600;color:#0f172a;">{{ $workingUnit }}</div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
