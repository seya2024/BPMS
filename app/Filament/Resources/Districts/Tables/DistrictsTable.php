<?php

namespace App\Filament\Resources\Districts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Helpers\FinancialHelper;

class DistrictsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('District')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->location_type ?? 'Unclassified'),

                TextColumn::make('branches_count')
                    ->label('Branches')
                    ->counts('branches')
                    ->badge(),

                TextColumn::make('location_type')
                    ->label('Classification')
                    ->badge()
                    ->color(fn ($state) => $state === 'City' ? 'info' : 'success')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('location_type')
                    ->label('Classification')
                    ->options([
                        'City' => 'City',
                        'Upcountry' => 'Upcountry',
                    ])
                    ->default(null),
            ])
            ->groups([
                \Filament\Tables\Grouping\Group::make('location_type')
                    ->label('Classification')
                    ->collapsible()->collapsed(),
            ])
            ->defaultGroup('location_type')
            ->defaultSort('name')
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