<?php

namespace App\Filament\Resources\Outlets\Pages;

use App\Filament\Resources\Outlets\OutletResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOutlet extends CreateRecord
{
    protected static string $resource = OutletResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! empty($data['branch_id'])) {
            $branch = \App\Models\Branch::query()->find($data['branch_id']);
            if ($branch) {
                $data['code'] = $branch->code;
                $data['district_id'] = $branch->district_id;
            }
        }

        return $data;
    }
}
