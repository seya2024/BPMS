<?php

namespace App\Filament\Resources\EmployeePositions\Pages;

use App\Filament\Resources\EmployeePositions\EmployeePositionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateEmployeePosition extends CreateRecord
{
    protected static string $resource = EmployeePositionResource::class;

    protected function afterCreate(): void
    {
        if ($this->record->is_current) {
            DB::table('employee_positions')
                ->where('employee_id', $this->record->employee_id)
                ->where('id', '!=', $this->record->id)
                ->update(['is_current' => false, 'updated_at' => now()]);
        }
    }
}
