<?php

namespace App\Filament\Landlord\Resources\Tenants\Pages;

use App\Filament\Landlord\Resources\Tenants\TenantResource;
use App\Models\Unit;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTenant extends EditRecord
{
    protected static string $resource = TenantResource::class;

    protected ?int $assignedUnitId = null;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['assigned_unit_id'] = Unit::query()
            ->where('tenant_id', $this->record->id)
            ->whereHas('property', fn ($query) => $query->where('landlord_id', auth()->id()))
            ->value('id');

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->assignedUnitId = $data['assigned_unit_id'] ?? null;
        unset($data['assigned_unit_id']);

        return $data;
    }

    protected function afterSave(): void
    {
        Unit::query()
            ->where('tenant_id', $this->record->id)
            ->whereHas('property', fn ($query) => $query->where('landlord_id', auth()->id()))
            ->update([
                'tenant_id' => null,
                'status' => 'vacant',
            ]);

        if (! $this->assignedUnitId) {
            return;
        }

        Unit::query()
            ->whereKey($this->assignedUnitId)
            ->whereHas('property', fn ($query) => $query->where('landlord_id', auth()->id()))
            ->update([
                'tenant_id' => $this->record->id,
                'status' => 'occupied',
            ]);
    }
}
