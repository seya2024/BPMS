<?php

namespace App\Filament\Resources\Branches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Helpers\FinancialHelper;

class BranchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('serial')
                    ->label('#')
                    ->getStateUsing(fn ($record, $column) => $column->getTable()->getRecords()->search($record) + 1)
                    ->sortable(false),

                    TextColumn::make('name')
                    ->label('Branch / Sub-Branch')
                    ->formatStateUsing(fn ($state, $record) => "{$record->name} ({$record->code})")
                    ->searchable()
                    ->sortable(),

                TextColumn::make('parentBranch.name')
                    ->label('Main Branch')
                    ->placeholder('Main Branch')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('grade')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true)
                    ->getStateUsing(fn ($record) => $record->grade ?? '-'),

                TextColumn::make('district.name')
                    ->label('District')->sortable()->searchable()
                      ->getStateUsing(fn ($record) => $record->district?->name ?? '-'),


                 TextColumn::make('bankingType.name')
                    ->label('Banking Type')->sortable()->searchable()
                      ->getStateUsing(fn ($record) => $record->bankingType?->name ?? '-'),

                // ToggleColumn::make('isClosed')
                //     ->label('Branch status')
                //     ->onIcon('heroicon-o-lock-closed')
                //     ->offIcon('heroicon-o-lock-open')
                //     ->onColor('danger')
                //     ->offColor('success')
                //     ->sortable()
                //     ->toggleable(),
                  
            ]) ->defaultSort('name', 'asc')
            ->filters([
                SelectFilter::make('district')
                ->label('Filter by district office')
                ->relationship('district', 'name'),
            ])
            ->recordActions([
                ViewAction::make()->icon('heroicon-o-eye')->label('Details'),
                EditAction::make()->icon('heroicon-o-pencil-square'),
                DeleteAction::make()->icon('heroicon-o-trash'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
