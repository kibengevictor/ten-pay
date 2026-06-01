<?php

namespace App\Filament\Landlord\Resources\Units\Pages;

use App\Filament\Landlord\Resources\Units\UnitResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUnit extends CreateRecord
{
    protected static string $resource = UnitResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status'] = filled($data['tenant_id'] ?? null) ? 'occupied' : ($data['status'] ?? 'vacant');

        return $data;
    }
}
