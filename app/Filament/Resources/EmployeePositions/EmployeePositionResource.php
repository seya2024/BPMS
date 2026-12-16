<?php

namespace App\Filament\Resources\EmployeePositions;

use App\Filament\Resources\EmployeePositions\Pages\ListEmployeePositions;
use App\Filament\Resources\EmployeePositions\Schemas\EmployeePositionForm;
use App\Filament\Resources\EmployeePositions\Tables\EmployeePositionsTable;
use App\Models\EmployeePosition;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmployeePositionResource extends Resource
{
    protected static ?string $model = EmployeePosition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static \UnitEnum|string|null $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Employee Position History';

    protected static ?int $navigationSort = 15;

    public static function form(Schema $schema): Schema
    {
        return EmployeePositionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmployeePositionsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if (! $user) return $query->whereRaw('1=0');
        if ($user->isRoot() || $user->hasAnyRole(['hq_performance_manager', 'manager', 'management'])) return $query;
        if ($user->hasRole('district_manager')) return $query->where('district_id', $user->district_id);
        if ($user->hasRole('employee')) return $query->where('employee_id', $user->id);
        if ($user->working_unit_type === 'Outlet' || $user->outlet_id) {
            return $query->where(function ($query) use ($user) {
                $query->where('outlet_id', $user->outlet_id)->orWhere('employee_id', $user->id);
            });
        }
        if ($user->branch_id) {
            $outletIds = \App\Models\Outlet::query()->forBranch($user->branch_id)->pluck('id');
            return $query->where(function ($query) use ($user, $outletIds) {
                $query->where('branch_id', $user->branch_id)->orWhereIn('outlet_id', $outletIds);
            });
        }

        return $query->where('employee_id', $user->id);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmployeePositions::route('/'),
        ];
    }
}
