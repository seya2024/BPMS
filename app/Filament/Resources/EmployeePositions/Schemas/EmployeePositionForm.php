<?php

namespace App\Filament\Resources\EmployeePositions\Schemas;

use App\Models\Outlet;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmployeePositionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->relationship('employee', 'name')
                    ->searchable()
                    ->preload()
                    ->options(fn (): array => \App\Models\User::query()->orderBy('name')->limit(50)->pluck('name', 'id')->all())
                    ->getSearchResultsUsing(fn (string $search): array => \App\Models\User::query()
                        ->where('name', 'like', "%{$search}%")
                        ->orderBy('name')
                        ->limit(50)
                        ->pluck('name', 'id')
                        ->all())
                    ->getOptionLabelUsing(fn ($value): ?string => \App\Models\User::query()->find($value)?->name)
                    ->required(),

                Select::make('job_position_id')
                    ->label('Job Position')
                    ->relationship('jobPosition', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->searchable()
                    ->preload(),

                Select::make('district_id')
                    ->relationship('district', 'name')
                    ->searchable()
                    ->preload(),

                Select::make('branch_id')
                    ->label('Main Branch')
                    ->relationship('branch', 'name')
                    ->searchable()
                    ->preload(),

                Select::make('outlet_id')
                    ->label('Outlet / Sub-Branch')
                    ->options(fn () => Outlet::query()->with('branch')->get()->mapWithKeys(
                        fn (Outlet $outlet) => [$outlet->id => $outlet->getFilamentName()]
                    ))
                    ->searchable()
                    ->preload(),

                DatePicker::make('effective_from')->required()->default(now()),
                DatePicker::make('effective_to'),

                Toggle::make('is_current')
                    ->label('Current Position')
                    ->default(false)
                    ->helperText('Only one record should be marked current per employee.'),

                Textarea::make('notes')->columnSpanFull(),
            ])
            ->columns(2);
    }
}
