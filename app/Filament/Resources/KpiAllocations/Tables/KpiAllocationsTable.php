<?php

namespace App\Filament\Resources\KpiAllocations\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KpiAllocationsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('kpi.name')->label('KPI')->searchable()->sortable(),
            TextColumn::make('level')->badge()->sortable(),
            TextColumn::make('working_unit_type')->label('Working Unit')->sortable(),
            TextColumn::make('district.name')->label('District')->sortable(),
            TextColumn::make('branch.name')->label('Main Branch')->sortable(),
            TextColumn::make('outlet.name')->label('Outlet / Sub-Branch')->sortable(),
            TextColumn::make('period_type')->label('Period')->sortable(),
            TextColumn::make('target_value')->numeric()->sortable(),
            TextColumn::make('weight_percent')->label('Weight %')->numeric()->sortable(),
            TextColumn::make('status')->badge(),
        ])->recordActions([
            EditAction::make()
                ->using(function (Model $record, array $data): Model {
                    return DB::transaction(function () use ($record, $data) {
                        $parentId = $data['parent_allocation_id'] ?? null;
                        if ($parentId) {
                            $parent = \App\Models\KpiAllocation::query()->lockForUpdate()->findOrFail($parentId);
                            $allocated = (float) $parent->children()->where('id', '!=', $record->id)->sum('target_value');
                            $newTotal = $allocated + (float) ($data['target_value'] ?? 0);
                            if ($newTotal > (float) $parent->target_value) {
                                throw ValidationException::withMessages(['target_value' => "Allocated target ({$newTotal}) exceeds parent target ({$parent->target_value})."]);
                            }
                        }
                        $record->update($data);
                        return $record;
                    });
                }),
            DeleteAction::make(),
        ])->defaultSort('id', 'desc');
    }
}
