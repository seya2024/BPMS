<?php

namespace App\Filament\Resources\Outlets\Pages;

use App\Filament\Resources\Outlets\OutletResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOutlet extends EditRecord
{
    protected static string $resource = OutletResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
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
