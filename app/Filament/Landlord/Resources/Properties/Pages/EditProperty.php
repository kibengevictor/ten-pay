<?php

namespace App\Filament\Landlord\Resources\Properties\Pages;

use App\Filament\Landlord\Resources\Properties\PropertyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProperty extends EditRecord
{
    protected static string $resource = PropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
