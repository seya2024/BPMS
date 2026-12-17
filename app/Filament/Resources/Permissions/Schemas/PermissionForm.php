<?php

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Permission Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Permission Code')
                                    ->helperText('Example: plan.create, plan.edit, plan.view, plan.delete')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->columnSpan(1),

                                TextInput::make('display_name')
                                    ->label('Display Name')
                                    ->helperText('Example: Plan Create, Plan Update, Plan View, Plan Delete')
                                    ->maxLength(255)
                                    ->columnSpan(1),

                                Select::make('guard_name')
                                    ->label('Guard')
                                    ->options([
                                        'web' => 'web',
                                        'api' => 'api',
                                    ])
                                    ->default('web')
                                    ->required()
                                    ->columnSpan(1),
                            ]),
                    ]),
            ]);
    }
}
