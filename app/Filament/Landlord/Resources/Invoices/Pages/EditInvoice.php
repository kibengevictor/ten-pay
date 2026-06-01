<?php

namespace App\Filament\Landlord\Resources\Invoices\Pages;

use App\Filament\Landlord\Resources\Invoices\InvoiceResource;
use App\Models\Unit;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! Unit::query()
            ->whereKey($data['unit_id'])
            ->where('tenant_id', $data['tenant_id'])
            ->whereHas('property', fn ($query) => $query->where('landlord_id', auth()->id()))
            ->exists()) {
            throw ValidationException::withMessages([
                'unit_id' => 'The selected unit is not assigned to the selected tenant.',
            ]);
        }

        return $data;
    }
}
