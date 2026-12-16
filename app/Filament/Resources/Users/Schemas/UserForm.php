<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section as SchemaSection;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                SchemaSection::make('User Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(1),

                                TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->columnSpan(1),

                                TextInput::make('password')
                                    ->password()
                                    ->required(fn (string $context): bool => $context === 'create')
                                    ->confirmed()
                                    ->minLength(8)
                                    ->columnSpan(1),

                                TextInput::make('phone')
                                    ->tel()
                                    ->maxLength(20)
                                    ->columnSpan(1),

                                TextInput::make('employee_number')
                                    ->label('Employee Number')
                                    ->maxLength(50)
                                    ->columnSpan(1),

                                TextInput::make('job_title')
                                    ->label('Job Title (Free text)')
                                    ->maxLength(255)
                                    ->columnSpan(1),
                            ]),
                    ]),

                SchemaSection::make('Group & Role Assignment')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('group_id')
                                    ->label('Primary Group')
                                    ->relationship('group', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(1),

                                Select::make('groups')
                                    ->label('Additional Groups')
                                    ->relationship('groups', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->multiple()
                                    ->columnSpan(1),
                            ]),
                    ]),

                SchemaSection::make('Organizational Assignment')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('working_unit_type')
                                    ->label('Working Unit')
                                    ->options([
                                        'HQ' => 'HQ',
                                        'District' => 'District',
                                        'Branch' => 'Branch',
                                        'Outlet' => 'Outlet (Sub-Branch)',
                                    ])
                                    ->default('Branch')
                                    ->live()
                                    ->afterStateUpdated(function (\Filament\Schemas\Components\Utilities\Set $set, $state): void {
                                        if ($state !== 'Outlet') {
                                            $set('outlet_id', null);
                                        }
                                    })
                                    ->columnSpan(1),

                                Select::make('outlet_id')
                                    ->label('Outlet / Sub-Branch')
                                    ->options(fn () => \App\Models\Outlet::query()->with('branch')->get()->mapWithKeys(
                                        fn (\App\Models\Outlet $outlet) => [$outlet->id => $outlet->getFilamentName()]
                                    ))
                                    ->searchable()
                                    ->preload()
                                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get): bool => $get('working_unit_type') === 'Outlet')
                                    ->required(fn (\Filament\Schemas\Components\Utilities\Get $get): bool => $get('working_unit_type') === 'Outlet')
                                    ->live()
                                    ->afterStateUpdated(function (\Filament\Schemas\Components\Utilities\Set $set, $state): void {
                                        $outlet = $state ? \App\Models\Outlet::query()->with('branch')->find($state) : null;
                                        if ($outlet) {
                                            $set('branch_id', $outlet->branch_id);
                                            $set('district_id', $outlet->district_id ?? $outlet->branch?->district_id);
                                        }
                                    })
                                    ->columnSpan(1),

                                Select::make('branch_id')
                                    ->label('Main Branch')
                                    ->relationship('primaryBranch', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (\Filament\Schemas\Components\Utilities\Set $set, $state): void {
                                        $branch = $state ? \App\Models\Branch::query()->find($state) : null;
                                        $set('district_id', $branch?->district_id);
                                    })
                                    ->columnSpan(1),

                                Select::make('district_id')
                                    ->label('District')
                                    ->relationship('district', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get): bool => ! filled($get('branch_id')) && ! filled($get('outlet_id')))
                                    ->dehydrated()
                                    ->helperText('Select district only for District/HQ users without a branch/outlet.')
                                    ->columnSpan(1),

                                Select::make('job_position_id')
                                    ->label('Job Position')
                                    ->relationship('jobPosition', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(1),

                                Select::make('department_id')
                                    ->label('Department')
                                    ->relationship('departmentModel', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(1),

                                Select::make('supervisor_id')
                                    ->label('Immediate Supervisor')
                                    ->relationship('supervisor', 'name')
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
                                    ->helperText('Search by employee name (required for workflow approvals)')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                SchemaSection::make('Account Settings')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'active' => 'Active',
                                        'inactive' => 'Inactive',
                                        'pending' => 'Pending',
                                        'locked' => 'Locked',
                                    ])
                                    ->default('active')
                                    ->columnSpan(1),

                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->columnSpan(1),

                                Toggle::make('must_change_password')
                                    ->label('Force Password Change')
                                    ->default(false)
                                    ->columnSpan(1),
                            ]),
                    ]),
            ]);
    }
}
