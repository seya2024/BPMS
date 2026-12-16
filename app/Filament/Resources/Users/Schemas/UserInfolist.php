<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Employee Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                ImageEntry::make('photo')
                                    ->label('Photo')
                                    ->circular()
                                    ->defaultImageUrl(null)
                                    ->columnSpanFull(),

                                TextEntry::make('domain')
                                    ->label('Domain')
                                    ->placeholder('-'),

                                TextEntry::make('first_name')
                                    ->label('First Name')
                                    ->placeholder('-'),

                                TextEntry::make('father_name')
                                    ->label('Father Name')
                                    ->placeholder('-'),

                                TextEntry::make('last_name')
                                    ->label('Last Name')
                                    ->placeholder('-'),

                                TextEntry::make('phone')
                                    ->label('Phone')
                                    ->placeholder('-'),

                                TextEntry::make('gender')
                                    ->label('Gender')
                                    ->placeholder('-'),

                                TextEntry::make('education_level')
                                    ->label('Education Level')
                                    ->placeholder('-'),

                                TextEntry::make('date_of_birth')
                                    ->label('Date of Birth')
                                    ->date()
                                    ->placeholder('-'),

                                TextEntry::make('email')
                                    ->label('Email Address')
                                    ->placeholder('-'),
                            ]),
                    ]),

                Section::make('Account Status')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                IconEntry::make('is_active')
                                    ->label('Active')
                                    ->boolean(),

                                IconEntry::make('is_locked')
                                    ->label('Locked')
                                    ->boolean(),

                                IconEntry::make('mfa_enabled')
                                    ->label('MFA')
                                    ->boolean(),

                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(fn ($state) => match ($state) {
                                        'active' => 'success',
                                        'inactive' => 'danger',
                                        'pending' => 'warning',
                                        'locked' => 'danger',
                                        default => 'gray',
                                    }),
                            ]),
                    ]),
            ]);
    }
}
