<?php

namespace App\Filament\Resources\Branches\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubBranchesRelationManager extends RelationManager
{
    protected static string $relationship = 'subBranches';
    protected static ?string $title = 'Sub-Branches / Outlets';
    protected static ?string $modelLabel = 'Sub-Branch';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Sub-Branch / Outlet Name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('code')
                    ->label('Code')
                    ->disabled()
                    ->dehydrated()
                    ->default(fn () => $this->getOwnerRecord()->code)
                    ->helperText('Same as main branch code.'),
                Select::make('grade')
                    ->label('Branch Grade')
                    ->options([
                        'I' => 'I','II' => 'II','III' => 'III','IV' => 'IV','V' => 'V','VI' => 'VI','VIII' => 'VIII',
                    ])
                    ->default(fn () => $this->getOwnerRecord()->grade),
                Select::make('banking_type_id')
                    ->label('Banking Type')
                    ->relationship('bankingType', 'name')
                    ->searchable()
                    ->preload(),
            ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('Sub-Branch / Outlet')->searchable(),
                TextColumn::make('code')->label('Code')->badge(),
                TextColumn::make('grade')->label('Grade'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $owner = $this->getOwnerRecord();
                        $data['parent_branch_id'] = $owner->id;
                        $data['district_id'] = $owner->district_id;
                        $data['code'] = $owner->code;
                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $owner = $this->getOwnerRecord();
                        $data['parent_branch_id'] = $owner->id;
                        $data['district_id'] = $owner->district_id;
                        $data['code'] = $owner->code;
                        return $data;
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
