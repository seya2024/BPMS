<?php

namespace App\Filament\Resources\KpiAllocations;

use App\Filament\Resources\KpiAllocations\Pages\ListKpiAllocations;
use App\Filament\Resources\KpiAllocations\Schemas\KpiAllocationForm;
use App\Filament\Resources\KpiAllocations\Tables\KpiAllocationsTable;
use App\Models\KpiAllocation;
use BackedEnum;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KpiAllocationResource extends Resource
{
    protected static ?string $model = KpiAllocation::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;
    protected static \UnitEnum|string|null $navigationGroup = 'KPI & Targets';
    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema { return KpiAllocationForm::configure($schema); }
    public static function table(Table $table): Table { return KpiAllocationsTable::configure($table); }
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();
        if (! $user) return $query->whereRaw('1=0');
        if ($user->isRoot() || $user->hasAnyRole(['hq_performance_manager', 'manager', 'management'])) return $query;
        if ($user->hasRole('district_manager')) return $query->where('district_id', $user->district_id);
        if ($user->working_unit_type === 'Outlet' || $user->outlet_id) {
            return $query->where('outlet_id', $user->outlet_id);
        }
        if ($user->branch_id) {
            $outletIds = \App\Models\Outlet::query()->forBranch($user->branch_id)->pluck('id');
            return $query->where(function ($query) use ($user, $outletIds) {
                $query->where('branch_id', $user->branch_id)->orWhereIn('outlet_id', $outletIds);
            });
        }
        return $query->whereRaw('1=0');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKpiAllocations::route('/'),
        ];
    }
}
