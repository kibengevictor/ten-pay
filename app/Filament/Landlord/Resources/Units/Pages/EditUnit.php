<?php

namespace App\Filament\Landlord\Resources\Units\Pages;

use App\Filament\Landlord\Resources\Units\UnitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUnit extends EditRecord
{
    protected static string $resource = UnitResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (filled($data['tenant_id'] ?? null)) {
            $data['status'] = 'occupied';
        } elseif (($data['status'] ?? null) === 'occupied') {
            $data['status'] = 'vacant';
        }

        return $data;
    }
}
