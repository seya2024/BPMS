<?php

namespace App\Filament\Resources\Branches\Schemas;

use App\Filament\Resources\Branches\BranchResource;
use App\Models\Branch;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('parent_branch_id')
                    ->label('Main Branch (for Sub-Branch)')
                    ->relationship('parentBranch', 'name', modifyQueryUsing: fn ($query, $get) => $query->whereNull('parent_branch_id')->when($get('id'), fn ($q, $id) => $q->where('id', '!=', $id)))
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state): void {
                        $parent = $state ? Branch::query()->find($state) : null;
                        if ($parent) {
                            $set('code', $parent->code);
                            $set('district_id', $parent->district_id);
                        }
                    })
                    ->helperText('Leave empty for a main branch. Select a main branch to create a sub-branch (same code).'),

                TextInput::make('code')
                    ->label('Code')
                    ->required()
                    ->maxLength(50)
                    ->disabled(fn (Get $get): bool => filled($get('parent_branch_id')))
                    ->dehydrated(),

                TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255)
                    ->rule(['required', 'string', 'regex:/^[A-Za-z ]+$/']),

                Select::make('grade')
                    ->label('Branch Grade')
                    ->options([
                        'I' => 'I',
                        'II' => 'II',
                        'III' => 'III',
                        'IV' => 'IV',
                        'V' => 'V',
                        'VI' => 'VI',
                        'VIII' => 'VIII',
                    ])
                    ->searchable()
                    ->required(),

                Select::make('banking_type_id')
                    ->label('Banking Type')
                    ->relationship('bankingType', 'name')
                    ->searchable()
                    ->preload(),

                Select::make('district_id')
                    ->label('District Office')
                    ->relationship('district', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->disabled(fn (Get $get): bool => filled($get('parent_branch_id')))
                    ->dehydrated()
                    ->helperText('Auto-set from main branch for sub-branches.'),
            ]);
    }
}
