<?php

namespace App\Filament\Resources\UserGroups\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UserGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->contentGrid([
                'sm' => 2,
                'md' => 3,
                'lg' => 4,
                'xl' => 6,
            ])
            ->columns([
                Stack::make([
                    Split::make([
                        ColorColumn::make('color')
                            ->label('')
                            ->grow(false),
                        TextColumn::make('name')
                            ->searchable()
                            ->sortable()
                            ->weight(FontWeight::Bold)
                            ->size('lg')
                            ->description(fn ($record) => $record->description ?: 'No description'),
                        IconColumn::make('is_active')
                            ->label('Active')
                            ->boolean()
                            ->grow(false),
                    ]),
                    Split::make([
                        TextColumn::make('users_count')
                            ->label('Employees')
                            ->counts('users')
                            ->badge()
                            ->color('primary')
                            ->icon('heroicon-m-users')
                            ->sortable(),
                        TextColumn::make('permissions_count')
                            ->label('Permissions')
                            ->counts('permissions')
                            ->badge()
                            ->color('gray')
                            ->icon('heroicon-m-key')
                            ->sortable(),
                    ]),
                ])->space(3),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name');
    }
}
