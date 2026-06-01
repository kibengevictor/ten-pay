<?php

namespace App\Filament\Landlord\Resources\Properties\Pages;

use App\Filament\Landlord\Resources\Properties\PropertyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProperty extends CreateRecord
{
    protected static string $resource = PropertyResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['landlord_id'] = auth()->id();

        return $data;
    }
}
