<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MyTeam extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'My Team';
    protected static ?string $title = 'My Team (Assigned Employees)';
    protected static string|\UnitEnum|null $navigationGroup = 'Performance Workflow';
    protected static ?int $navigationSort = 5;
    protected string $view = 'filament.pages.my-team';

    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user && ($user->isRoot() || $user->hasAnyRole(['supervisor', 'branch_manager', 'district_manager', 'hq_performance_manager', 'manager', 'management', 'admin']));
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getQuery())
            ->columns([
                TextColumn::make('employee_number')->label('Employee No.')->searchable()->sortable(),
                TextColumn::make('name')->label('Employee')->searchable()->sortable(),
                TextColumn::make('jobPosition.name')->label('Position')->sortable(),
                TextColumn::make('working_unit_type')->label('Unit')->badge(),
                TextColumn::make('primaryBranch.name')->label('Branch')->sortable(),
                TextColumn::make('district.name')->label('District')->sortable(),
                TextColumn::make('email')->searchable(),
            ])
            ->defaultSort('name');
    }

    protected function getQuery(): Builder
    {
        $user = auth()->user();
        $query = User::query()->whereNotNull('supervisor_id');

        if (! $user) {
            return $query->whereRaw('1=0');
        }

        if ($user->isRoot() || $user->hasAnyRole(['hq_performance_manager', 'manager', 'management'])) {
            return $query; // can see all supervised assignments
        }

        if ($user->hasRole('district_manager')) {
            return $query->where('district_id', $user->district_id);
        }

        // Supervisor/branch manager: only direct reports
        return $query->where('supervisor_id', $user->id);
    }
}
