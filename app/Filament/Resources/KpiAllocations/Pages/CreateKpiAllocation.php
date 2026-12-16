<?php

namespace App\Filament\Resources\KpiAllocations\Pages;

use App\Filament\Resources\KpiAllocations\KpiAllocationResource;
use App\Services\KpiAllocationService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateKpiAllocation extends CreateRecord
{
    protected static string $resource = KpiAllocationResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $data['allocated_by'] = auth()->id();
        return KpiAllocationService::createAllocation($data);
    }
}
