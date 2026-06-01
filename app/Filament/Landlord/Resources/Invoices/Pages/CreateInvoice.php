<?php

namespace App\Filament\Landlord\Resources\Invoices\Pages;

use App\Filament\Landlord\Resources\Invoices\InvoiceResource;
use App\Models\Invoice;
use App\Models\Unit;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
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

        if (blank($data['invoice_number'] ?? null)) {
            $data['invoice_number'] = 'INV-' . now()->format('Ym') . '-' . str_pad((string) (Invoice::query()->count() + 1), 5, '0', STR_PAD_LEFT);
        }

        return $data;
    }
}
