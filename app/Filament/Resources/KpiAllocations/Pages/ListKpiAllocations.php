<?php

namespace App\Filament\Resources\KpiAllocations\Pages;

use App\Filament\Resources\KpiAllocations\KpiAllocationResource;
use App\Models\KpiAllocation;
use App\Services\KpiAllocationService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ListKpiAllocations extends ManageRecords
{
    protected static string $resource = KpiAllocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->using(function (array $data): Model {
                    $data['allocated_by'] = auth()->id();
                    return KpiAllocationService::createAllocation($data);
                }),
        ];
    }
}
