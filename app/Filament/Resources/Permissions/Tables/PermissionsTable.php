<?php

namespace App\Filament\Resources\Permissions\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PermissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('display_name')
                    ->label('Display Name')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('name')
                    ->label('Permission Code')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('module')
                    ->label('Model')
                    ->state(fn ($record) => $record->module_label)
                    ->badge()
                    ->color('gray')
                    ->searchable(query: function ($query, string $search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->toggleable(),

                TextColumn::make('guard_name')
                    ->label('Guard')
                    ->badge()
                    ->toggleable(),

                TextColumn::make('groups_count')
                    ->label('Groups')
                    ->counts('groups')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->groups([
                Group::make('module')
                    ->label('Model')
                    ->getKeyFromRecordUsing(fn ($record) => $record->module_code)
                    ->getTitleFromRecordUsing(fn ($record) => $record->module_label)
                    ->collapsible(),
            ])
            ->defaultGroup('module')
            ->filters([
                SelectFilter::make('guard_name')
                    ->label('Guard')
                    ->options([
                        'web' => 'Web',
                        'api' => 'API',
                    ]),
            ])
            ->recordActions([
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
