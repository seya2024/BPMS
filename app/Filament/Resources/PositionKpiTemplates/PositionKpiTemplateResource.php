<?php

namespace App\Filament\Resources\PositionKpiTemplates;

use App\Filament\Resources\PositionKpiTemplates\Pages\ListPositionKpiTemplates;
use App\Filament\Resources\PositionKpiTemplates\Schemas\PositionKpiTemplateForm;
use App\Filament\Resources\PositionKpiTemplates\Tables\PositionKpiTemplatesTable;
use App\Models\PositionKpiTemplate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PositionKpiTemplateResource extends Resource
{
    protected static ?string $model = PositionKpiTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;
    protected static \UnitEnum|string|null $navigationGroup = 'KPI & Targets';
    protected static ?string $navigationLabel = 'Position KPI Templates';
    protected static ?int $navigationSort = 40;

    public static function form(Schema $schema): Schema
    {
        return PositionKpiTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PositionKpiTemplatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPositionKpiTemplates::route('/'),
        ];
    }
}
