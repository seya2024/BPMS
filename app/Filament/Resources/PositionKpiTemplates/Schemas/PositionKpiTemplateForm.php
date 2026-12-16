<?php

namespace App\Filament\Resources\PositionKpiTemplates\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PositionKpiTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('job_position_id')
                    ->relationship('jobPosition', 'name')
                    ->required(),
                Select::make('kpi_id')
                    ->relationship('kpi', 'name')
                    ->required(),
                TextInput::make('default_weight_percent')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('default_target_value')
                    ->numeric()
                    ->default(null),
                Select::make('default_period_type')->options(['daily'=>'Daily','weekly'=>'Weekly','monthly'=>'Monthly','quarterly'=>'Quarterly','annual'=>'Annual'])->required()->default('daily'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
