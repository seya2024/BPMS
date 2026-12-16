<?php

namespace App\Filament\Resources\KpiAllocations\Pages;

use App\Filament\Resources\KpiAllocations\KpiAllocationResource;
use App\Models\KpiAllocation;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditKpiAllocation extends EditRecord
{
    protected static string $resource = KpiAllocationResource::class;

    protected function getHeaderActions(): array { return [DeleteAction::make()]; }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            $parentId = $data['parent_allocation_id'] ?? null;
            if ($parentId) {
                $parent = KpiAllocation::query()->lockForUpdate()->findOrFail($parentId);
                $allocated = (float) $parent->children()->where('id', '!=', $record->id)->sum('target_value');
                $newTotal = $allocated + (float) ($data['target_value'] ?? 0);
                if ($newTotal > (float) $parent->target_value) {
                    throw ValidationException::withMessages(['target_value' => "Allocated target ({$newTotal}) exceeds parent target ({$parent->target_value})."]);
                }
            }
            $record->update($data);
            return $record;
        });
    }
}
