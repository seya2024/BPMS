<?php

namespace App\Filament\Resources\PerformanceRatingScales;

use App\Filament\Resources\PerformanceRatingScales\Pages\ManagePerformanceRatingScales;
use App\Models\PerformanceRatingScale;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PerformanceRatingScaleResource extends Resource
{
    protected static ?string $model = PerformanceRatingScale::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static UnitEnum|string|null $navigationGroup = 'System Settings';

    protected static ?string $navigationLabel = 'Rating Scales';

    protected static ?int $navigationSort = 90;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')->required()->maxLength(100),
            TextInput::make('min_percent')->numeric()->required(),
            TextInput::make('max_percent')->numeric()->nullable()->helperText('Leave empty for no upper limit (e.g. Outstanding).'),
            ColorPicker::make('color')->label('Text Color')->required(),
            ColorPicker::make('bg_color')->label('Background Color')->required(),
            ColorPicker::make('border_color')->label('Border Color')->required(),
            TextInput::make('sort_order')->numeric()->default(0)->required(),
            Toggle::make('is_active')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')->searchable()->sortable(),
                TextColumn::make('min_percent')->label('Min %')->sortable(),
                TextColumn::make('max_percent')->label('Max %')->sortable(),
                TextColumn::make('sort_order')->sortable(),
                IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make()->modalWidth('2xl'),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePerformanceRatingScales::route('/'),
        ];
    }
}
