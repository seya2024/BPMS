<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('Photo')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode(trim(($record->first_name ?? '') . ' ' . ($record->father_name ?? ''))) . '&background=2563EB&color=fff'),

                TextColumn::make('domain')
                    ->label('Domain')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('full_name')
                    ->label('Full Name')
                    ->state(fn ($record) => trim(collect([$record->first_name, $record->father_name, $record->last_name])->filter()->implode(' ')))
                    ->searchable(query: function ($query, string $search): void {
                        $query->where(function ($q) use ($search) {
                            $q->where('first_name', 'like', "%{$search}%")
                              ->orWhere('father_name', 'like', "%{$search}%")
                              ->orWhere('last_name', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function ($query, string $direction): void {
                        $query->orderBy('first_name', $direction)->orderBy('father_name', $direction)->orderBy('last_name', $direction);
                    }),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('gender')
                    ->label('Gender')
                    ->badge()
                    ->toggleable(),

                TextColumn::make('education_level')
                    ->label('Education Level')
                    ->toggleable(),

                TextColumn::make('date_of_birth')
                    ->label('Date of Birth')
                    ->date()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('is_locked')
                    ->label('Locked')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('mfa_enabled')
                    ->label('MFA')
                    ->boolean()
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        'pending' => 'warning',
                        'locked' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->defaultSort('first_name', 'asc')
            ->groups([
                \Filament\Tables\Grouping\Group::make('district.name')
                    ->label('District')
                    ->collapsible(),
            ])
            ->defaultGroup('district.name')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'pending' => 'Pending',
                        'locked' => 'Locked',
                    ]),
                TernaryFilter::make('is_active')->label('Active'),
                TernaryFilter::make('is_locked')->label('Locked'),
                TernaryFilter::make('mfa_enabled')->label('MFA Enabled'),
            ])
            ->recordActions([
                ViewAction::make()->label('Profile'),
                EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
