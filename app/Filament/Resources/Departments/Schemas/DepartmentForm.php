<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('code')->maxLength(50),
                Select::make('district_id')->relationship('district', 'name')->searchable()->preload(),
                Select::make('branch_id')->relationship('branch', 'name')->searchable()->preload(),
                Toggle::make('is_active')->default(true),
            ]);
    }
}
