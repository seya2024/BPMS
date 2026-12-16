<?php

namespace App\Filament\Resources\DailyPerformanceReports;

use App\Filament\Resources\DailyPerformanceReports\Pages\ListDailyPerformanceReports;
use App\Filament\Resources\DailyPerformanceReports\Pages\ViewDailyPerformanceReport;
use App\Filament\Resources\DailyPerformanceReports\Schemas\DailyPerformanceReportForm;
use App\Filament\Resources\DailyPerformanceReports\Tables\DailyPerformanceReportsTable;
use App\Models\DailyPerformanceReport;
use BackedEnum;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DailyPerformanceReportResource extends Resource
{
    protected static ?string $model = DailyPerformanceReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static \UnitEnum|string|null $navigationGroup = 'Performance Workflow';

    protected static ?string $navigationLabel = 'Daily Performance Reports';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return DailyPerformanceReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DailyPerformanceReportsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();
        if (! $user) return $query->whereRaw('1=0');
        if ($user->isRoot() || $user->hasAnyRole(['hq_performance_manager', 'manager', 'management'])) return $query;
        if ($user->hasRole('district_manager')) return $query->where('district_id', $user->district_id);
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
            'index' => ListDailyPerformanceReports::route('/'),
            'view' => ViewDailyPerformanceReport::route('/{record}'),
        ];
    }
}
