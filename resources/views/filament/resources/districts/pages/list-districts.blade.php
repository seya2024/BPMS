<x-filament-panels::page>
    <div class="space-y-6" x-data="{ viewMode: @js($viewMode), classification: @js($classification) }">
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
            <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                @foreach(['all' => 'All Districts', 'City' => 'City', 'Upcountry' => 'Upcountry'] as $value => $label)
                    <x-filament::button
                        wire:click="setClassification('{{ $value }}')"
                        :color="$classification === $value ? 'primary' : 'gray'"
                        :outlined="$classification !== $value"
                        size="sm"
                    >
                        {{ $label }}
                    </x-filament::button>
                @endforeach
            </div>
            <div style="display:flex;gap:8px;align-items:center;justify-content:flex-end;margin-left:auto;flex-wrap:nowrap;">
                <x-filament::button wire:click="mountAction('createDistrict')" color="primary" outlined size="sm" icon="heroicon-o-plus" tag="button" type="button">
                    Add New District
                </x-filament::button>
                <x-filament::button x-on:click="viewMode='grid'" x-bind:color="viewMode==='grid' ? 'primary' : 'gray'" outlined size="sm" icon="heroicon-o-squares-2x2" tag="button" type="button">
                    Grid View
                </x-filament::button>
                <x-filament::button x-on:click="viewMode='list'" x-bind:color="viewMode==='list' ? 'primary' : 'gray'" outlined size="sm" icon="heroicon-o-list-bullet" tag="button" type="button">
                    List View
                </x-filament::button>
                <div style="font-size:13px;color:#6b7280;margin-left:4px;">{{ $this->getDistrictCards()->count() }} districts</div>
            </div>
        </div>

        <div x-show="viewMode === 'grid'">
            <div style="border:0.5px solid #e5e7eb;border-radius:20px;background:#fff;padding:20px;box-shadow:0 4px 14px rgba(15,23,42,.04);">
            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px;" class="district-grid-cards">
                @foreach($this->getDistrictCards() as $district)
                    <div class="district-card" style="display:block;position:relative;overflow:hidden;border:1px solid #cbd5e1;border-radius:20px;background:linear-gradient(180deg,#ffffff 0%,#f8fbff 100%);padding:0;box-shadow:0 10px 25px rgba(15,23,42,.06);transition:transform .22s ease, box-shadow .22s ease, border-color .22s ease, background .18s ease;">
                        <div style="height:3px;background:linear-gradient(90deg,#2563eb 0%,#0ea5e9 100%);"></div>
                        <button type="button" wire:click="mountAction('editDistrict', { record: '{{ $district->id }}' })"
                           title="Edit"
                           style="position:absolute;top:14px;right:14px;width:32px;height:32px;border-radius:10px;background:#ffffff;border:1px solid #cbd5e1;color:#2563eb;display:flex;align-items:center;justify-content:center;z-index:5;box-shadow:0 2px 6px rgba(15,23,42,.08);">
                            <x-filament::icon icon="heroicon-o-pencil-square" class="h-4 w-4" />
                        </button>
                        <a href="{{ \App\Filament\Resources\Districts\DistrictResource::getUrl('view', ['record' => $district]) }}" style="display:block;padding:18px;text-decoration:none;">
                            <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;padding-right:34px;">
                                <div>
                                    <div style="display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:10px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;">
                                        {{ $district->location_type ?? 'Unclassified' }}
                                    </div>
                                    <div style="margin-top:10px;font-size:18px;line-height:1.2;font-weight:800;color:#0f172a;">{{ $district->name }}</div>
                                    <div style="margin-top:6px;font-size:12px;color:#64748b;">District performance overview</div>
                                </div>
                                <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#2563eb,#38bdf8);color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 16px rgba(37,99,235,.25);flex-shrink:0;">
                                    <x-filament::icon icon="heroicon-o-building-office-2" class="h-5 w-5" />
                                </div>
                            </div>

                            <div style="margin-top:16px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                                <div style="background:#ffffff;border:0.5px solid #eef2f7;border-radius:16px;padding:12px;">
                                    <div style="font-size:11px;color:#64748b;font-weight:600;">Branches</div>
                                    <div style="margin-top:8px;font-size:22px;line-height:1;font-weight:800;color:#0f172a;">{{ $district->branches_count }}</div>
                                </div>
                                <div style="background:#ffffff;border:0.5px solid #eef2f7;border-radius:16px;padding:12px;">
                                    <div style="font-size:11px;color:#64748b;font-weight:600;">No. of Employees</div>
                                    <div style="margin-top:8px;font-size:22px;line-height:1;font-weight:800;color:#0f172a;">{{ $district->employees_count ?? 0 }}</div>
                                </div>
                            </div>

                            <div style="margin-top:14px;display:flex;align-items:center;justify-content:space-between;gap:10px;">
                                <div style="font-size:11px;color:#64748b;">Click to view branches & details</div>
                                <div class="district-open-cta" style="font-size:12px;font-weight:700;color:#2563eb;">Open →</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            </div>
            <style>
                .district-card:hover { transform: translateY(-4px); box-shadow: 0 18px 32px rgba(37,99,235,.22) !important; border-color:#2563eb !important; background: #2563eb !important; }
                .district-card:hover div, .district-card:hover span, .district-card:hover a { color: #fff !important; }
                .district-card:hover .fi-icon { color: #fff !important; }
                .district-card:hover button { background: rgba(255,255,255,.2) !important; border-color: rgba(255,255,255,.4) !important; color:#fff !important; }
                .district-card:hover [style*="background:#ffffff"] { background: rgba(255,255,255,.18) !important; border-color: rgba(255,255,255,.28) !important; }
                .district-card:hover [style*="background:#eff6ff"] { background: rgba(255,255,255,.18) !important; border-color: rgba(255,255,255,.28) !important; }
                .district-card:hover [style*="background:linear-gradient(135deg,#2563eb"] { background: rgba(255,255,255,.2) !important; box-shadow:none !important; }
                .district-card:hover .district-open-cta { transform: translateX(4px); color:#fff !important; }
                .district-open-cta { transition: transform .2s ease; display:inline-block; }
                @media (max-width: 1400px) { .district-grid-cards { grid-template-columns: repeat(3,minmax(0,1fr)) !important; } }
                @media (max-width: 1024px) { .district-grid-cards { grid-template-columns: repeat(2,minmax(0,1fr)) !important; } }
                @media (max-width: 640px) { .district-grid-cards { grid-template-columns: repeat(1,minmax(0,1fr)) !important; } }
            </style>
        </div>

        <div x-show="viewMode === 'list'" x-cloak>
            {{ $this->table }}
        </div>
    </div>
</x-filament-panels::page>
