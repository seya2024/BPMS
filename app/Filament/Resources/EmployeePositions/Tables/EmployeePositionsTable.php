<?php

namespace App\Filament\Resources\EmployeePositions\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EmployeePositionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.name')->label('Employee')->searchable()->sortable(),
                TextColumn::make('jobPosition.name')->label('Job Position')->searchable()->sortable(),
                TextColumn::make('department.name')->label('Department')->sortable(),
                TextColumn::make('branch.name')->label('Main Branch')->sortable(),
                TextColumn::make('outlet.name')->label('Outlet / Sub-Branch')->sortable(),
                TextColumn::make('effective_from')->date()->sortable(),
                TextColumn::make('effective_to')->date()->sortable(),
                IconColumn::make('is_current')->label('Current')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('effective_from', 'desc');
    }
}
