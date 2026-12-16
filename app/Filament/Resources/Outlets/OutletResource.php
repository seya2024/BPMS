<?php

namespace App\Filament\Resources\Outlets;

use App\Filament\Resources\Outlets\Pages\ListOutlets;
use App\Filament\Resources\Outlets\Schemas\OutletForm;
use App\Filament\Resources\Outlets\Tables\OutletsTable;
use App\Models\Outlet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OutletResource extends Resource
{
    protected static ?string $model = Outlet::class;
    protected static bool $shouldRegisterNavigation = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;

    protected static \UnitEnum|string|null $navigationGroup = 'Organization';

    protected static ?string $navigationLabel = 'Outlets (Sub-Branches)';

    protected static ?int $navigationSort = 35;

    public static function form(Schema $schema): Schema
    {
        return OutletForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OutletsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if (! $user || $user->isRoot() || $user->hasAnyRole(['hq_performance_manager', 'manager', 'management', 'district_manager'])) {
            return $user ? $query : $query->whereRaw('1=0');
        }

        if ($user->branch_id || $user->outlet_id) {
            return $query->where(function ($query) use ($user) {
                if ($user->outlet_id) {
                    $query->whereKey($user->outlet_id);
                }
                if ($user->branch_id) {
                    $query->orWhere('branch_id', $user->branch_id);
                }
            });
        }

        return $query->whereRaw('1=0');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOutlets::route('/'),
        ];
    }
}
