<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Employee Information')
                        ->description('Basic employee details')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('domain')
                                        ->label('Domain')
                                        ->maxLength(255),

                                    TextInput::make('first_name')
                                        ->label('First Name')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('father_name')
                                        ->label('Father Name')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('last_name')
                                        ->label('Last Name')
                                        ->maxLength(255),

                                    TextInput::make('phone')
                                        ->tel()
                                        ->maxLength(20),

                                    Select::make('gender')
                                        ->label('Gender')
                                        ->options([
                                            'male' => 'Male',
                                            'female' => 'Female',
                                        ])
                                        ->native(false),

                                    Select::make('education_level')
                                        ->label('Education Level')
                                        ->options([
                                            'diploma' => 'Diploma',
                                            'bachelor' => "Bachelor's Degree",
                                            'master' => "Master's Degree",
                                            'phd' => 'PhD',
                                            'other' => 'Other',
                                        ])
                                        ->native(false),

                                    DatePicker::make('date_of_birth')
                                        ->label('Date of Birth')
                                        ->native(false),

                                    FileUpload::make('photo')
                                        ->label('Photo')
                                        ->image()
                                        ->directory('employee-photos')
                                        ->imageEditor()
                                        ->columnSpanFull(),

                                    TextInput::make('email')
                                        ->email()
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true),

                                    TextInput::make('password')
                                        ->password()
                                        ->required(fn (string $context): bool => $context === 'create')
                                        ->confirmed()
                                        ->minLength(8),

                                    TextInput::make('password_confirmation')
                                        ->password()
                                        ->label('Confirm Password')
                                        ->required(fn (string $context): bool => $context === 'create')
                                        ->dehydrated(false),
                                ]),
                        ]),

                    Step::make('Account Status')
                        ->description('Account access settings')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Select::make('status')
                                        ->label('Status')
                                        ->options([
                                            'active' => 'Active',
                                            'inactive' => 'Inactive',
                                            'pending' => 'Pending',
                                            'locked' => 'Locked',
                                        ])
                                        ->default('active'),

                                    Toggle::make('is_active')
                                        ->label('Active')
                                        ->default(true),

                                    Toggle::make('is_locked')
                                        ->label('Locked')
                                        ->default(false),

                                    Toggle::make('mfa_enabled')
                                        ->label('MFA')
                                        ->default(false),
                                ]),
                        ]),
                ])->columnSpanFull(),
            ]);
    }
}
