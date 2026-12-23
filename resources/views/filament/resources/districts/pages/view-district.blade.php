<x-filament-panels::page>
    <div class="space-y-6" x-data="{ viewMode: @js($this->viewMode) }">
        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:nowrap;">
            <x-filament::button x-on:click="viewMode='grid'" x-bind:color="viewMode==='grid' ? 'primary' : 'gray'" outlined size="sm" icon="heroicon-o-squares-2x2" tag="button" type="button">
                Grid View
            </x-filament::button>
            <x-filament::button x-on:click="viewMode='list'" x-bind:color="viewMode==='list' ? 'primary' : 'gray'" outlined size="sm" icon="heroicon-o-list-bullet" tag="button" type="button">
                List View
            </x-filament::button>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:12px;font-weight:700;color:#2563eb;text-transform:uppercase;letter-spacing:.04em;">{{ $this->record->location_type ?? 'Unclassified' }}</div>
                <div style="margin-top:6px;font-size:28px;font-weight:800;color:#0f172a;">{{ $this->record->name }}</div>
                <div style="margin-top:4px;font-size:13px;color:#64748b;">Branches under this district (grouped by Banking Type)</div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:14px;padding:12px 16px;min-width:120px;">
                    <div style="font-size:12px;color:#64748b;">Branches</div>
                    <div style="font-size:24px;font-weight:800;color:#0f172a;">{{ $this->record->branches()->whereNull('parent_branch_id')->count() }}</div>
                </div>
                <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:14px;padding:12px 16px;min-width:120px;">
                    <div style="font-size:12px;color:#64748b;">Employees</div>
                    <div style="font-size:24px;font-weight:800;color:#0f172a;">{{ \App\Models\User::where('district_id', $this->record->id)->count() }}</div>
                </div>
            </div>
        </div>

        @foreach($this->getBranchGroups() as $type => $branches)
            <details style="border:1px solid #dbe5f1;border-radius:16px;background:#fff;box-shadow:0 4px 14px rgba(15,23,42,.06);overflow:hidden;">
                <summary style="display:flex;align-items:center;justify-content:space-between;gap:12px;cursor:pointer;list-style:none;padding:16px 18px;background:linear-gradient(180deg,#fcfdff 0%,#f8fafc 100%);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:10px;background:#eff6ff;color:#2563eb;display:flex;align-items:center;justify-content:center;">
                            <x-filament::icon icon="heroicon-o-building-office" class="h-4 w-4" />
                        </div>
                        <div>
                            <div style="font-size:16px;font-weight:800;color:#0f172a;">{{ $type }}</div>
                            <div style="font-size:12px;color:#64748b;">Banking type group</div>
                        </div>
                        <div style="font-size:12px;font-weight:700;color:#1e40af;background:#dbeafe;border:1px solid #bfdbfe;border-radius:999px;padding:4px 10px;">{{ $branches->count() }} branches</div>
                    </div>
                    <div style="font-size:12px;font-weight:600;color:#2563eb;">Show / Hide</div>
                </summary>
                <div style="border-top:0.5px solid #e5e7eb;"></div>
                <div style="padding:18px;">

                <div x-show="viewMode === 'grid'">
                    <div style="display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px;" class="district-branch-grid">
                        @foreach($branches as $branch)
                            <div class="branch-card" style="position:relative;border:1px solid #cbd5e1;border-top:2px solid #2563eb;border-radius:16px;background:linear-gradient(180deg,#ffffff 0%,#f8fbff 100%);box-shadow:0 6px 16px rgba(15,23,42,.08);transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease;">
                                <button type="button" wire:click="mountAction('editBranch', { record: {{ $branch->id }} })" title="Edit"
                                    style="position:absolute;top:10px;right:10px;width:28px;height:28px;border-radius:8px;background:#fff;border:1px solid #cbd5e1;color:#2563eb;display:flex;align-items:center;justify-content:center;z-index:5;">
                                    <x-filament::icon icon="heroicon-o-pencil-square" class="h-3.5 w-3.5" />
                                </button>
                                <a href="{{ \App\Filament\Resources\Branches\BranchResource::getUrl('view', ['record' => $branch]) }}"
                                   style="display:block;padding:14px;text-decoration:none;">
                                    <div style="display:flex;justify-content:space-between;gap:8px;align-items:flex-start;padding-right:28px;">
                                        <div style="min-width:0;">
                                            <div style="font-size:10px;font-weight:700;color:#2563eb;text-transform:uppercase;letter-spacing:.04em;">{{ $type }}</div>
                                            <div style="margin-top:6px;font-size:14px;font-weight:800;color:#0f172a;line-height:1.3;">{{ $branch->name }}</div>
                                            <div style="margin-top:4px;font-size:11px;color:#475569;font-weight:500;">Code: {{ $branch->code }}</div>
                                        </div>
                                        <div style="width:30px;height:30px;border-radius:10px;background:#eff6ff;color:#2563eb;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <x-filament::icon icon="heroicon-o-building-storefront" class="h-4 w-4" />
                                        </div>
                                    </div>
                                    <div style="margin-top:12px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;">
                                        <div style="background:#f1f5f9;border:1px solid #e2e8f0;border-radius:10px;padding:8px;">
                                            <div style="font-size:10px;color:#475569;font-weight:600;">Staff</div>
                                            <div style="margin-top:2px;font-size:16px;font-weight:800;color:#0f172a;">{{ $branch->employees_count ?? 0 }}</div>
                                        </div>
                                        <div style="background:#f1f5f9;border:1px solid #e2e8f0;border-radius:10px;padding:8px;">
                                            <div style="font-size:10px;color:#475569;font-weight:600;">Sub</div>
                                            <div style="margin-top:2px;font-size:16px;font-weight:800;color:#0f172a;">{{ $branch->sub_branches_count ?? 0 }}</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div x-show="viewMode === 'list'" x-cloak>
                    <div style="overflow:auto;border:0.5px solid #e5e7eb;border-radius:16px;background:#fff;">
                        <table style="width:100%;border-collapse:collapse;font-size:14px;">
                            <thead style="background:#f8fafc;">
                                <tr>
                                    <th style="padding:12px 14px;text-align:left;color:#475569;font-weight:600;">Branch</th>
                                    <th style="padding:12px 14px;text-align:left;color:#475569;font-weight:600;">Code</th>
                                    <th style="padding:12px 14px;text-align:left;color:#475569;font-weight:600;">Staff</th>
                                    <th style="padding:12px 14px;text-align:left;color:#475569;font-weight:600;">Sub-Branches</th>
                                    <th style="padding:12px 14px;text-align:left;color:#475569;font-weight:600;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($branches as $branch)
                                    <tr style="border-top:1px solid #eef2f7;">
                                        <td style="padding:12px 14px;font-weight:600;color:#0f172a;">{{ $branch->name }}</td>
                                        <td style="padding:12px 14px;color:#334155;">{{ $branch->code }}</td>
                                        <td style="padding:12px 14px;color:#334155;">{{ $branch->employees_count ?? 0 }}</td>
                                        <td style="padding:12px 14px;color:#334155;">{{ $branch->sub_branches_count ?? 0 }}</td>
                                        <td style="padding:12px 14px;"><a href="{{ \App\Filament\Resources\Branches\BranchResource::getUrl('view', ['record' => $branch]) }}" style="color:#2563eb;font-weight:600;text-decoration:none;">Open</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </details>
        @endforeach

        <style>
            .branch-card:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(37,99,235,.22) !important; border-color:#2563eb !important; background: #2563eb !important; }
            .branch-card:hover div, .branch-card:hover span, .branch-card:hover a { color: #fff !important; }
            .branch-card:hover .fi-icon { color: #fff !important; }
            .branch-card:hover button { background: rgba(255,255,255,.2) !important; border-color: rgba(255,255,255,.4) !important; color:#fff !important; }
            .branch-card:hover [style*="background:#f1f5f9"] { background: rgba(255,255,255,.18) !important; border-color: rgba(255,255,255,.28) !important; }
            .branch-card:hover [style*="background:#eff6ff"] { background: rgba(255,255,255,.18) !important; color:#fff !important; border-color: rgba(255,255,255,.28) !important; }
            .branch-card:hover [style*="background:linear-gradient(180deg,#eff6ff"] { background: rgba(255,255,255,.18) !important; border-color: rgba(255,255,255,.28) !important; }
            @media (max-width: 1536px) { .district-branch-grid { grid-template-columns: repeat(4,minmax(0,1fr)) !important; } }
            @media (max-width: 1100px) { .district-branch-grid { grid-template-columns: repeat(3,minmax(0,1fr)) !important; } }
            @media (max-width: 800px) { .district-branch-grid { grid-template-columns: repeat(2,minmax(0,1fr)) !important; } }
            @media (max-width: 520px) { .district-branch-grid { grid-template-columns: repeat(1,minmax(0,1fr)) !important; } }
        </style>
    </div>
</x-filament-panels::page>
