<?php

namespace App\Filament\Resources\Outlets\Schemas;

use App\Models\Branch;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class OutletForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('branch_id')
                    ->label('Main Branch')
                    ->relationship('branch', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state): void {
                        $branch = $state ? Branch::query()->find($state) : null;
                        $set('code', $branch?->code);
                        $set('district_id', $branch?->district_id);
                    }),

                TextInput::make('name')
                    ->label('Outlet / Sub-Branch Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('code')
                    ->label('Code')
                    ->disabled()
                    ->dehydrated()
                    ->maxLength(50)
                    ->helperText('Automatically uses the main branch code.'),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ])
            ->columns(2);
    }
}
