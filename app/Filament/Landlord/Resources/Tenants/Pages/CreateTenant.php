<?php

namespace App\Filament\Landlord\Resources\Tenants\Pages;

use App\Filament\Landlord\Resources\Tenants\TenantResource;
use App\Mail\TenantInvitationMail;
use App\Models\Unit;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    protected ?int $assignedUnitId = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->assignedUnitId = filled($data['assigned_unit_id'] ?? null) ? (int) $data['assigned_unit_id'] : null;
        unset($data['assigned_unit_id']);

        $data['role'] = 'tenant';
        $data['status'] ??= 'active';
        $data['password'] = Hash::make(Str::password(32));

        return $data;
    }

    protected function afterCreate(): void
    {
        if (! $this->assignedUnitId) {
            return;
        }

        $unit = Unit::query()
            ->whereKey($this->assignedUnitId)
            ->whereHas('property', fn ($query) => $query->where('landlord_id', auth()->id()))
            ->first();

        if (! $unit) {
            return;
        }

        $unit->update([
                'tenant_id' => $this->record->id,
                'status' => 'occupied',
            ]);

        $token = Password::broker()->createToken($this->record);
        $invitationUrl = route('tenant.invitation.accept', [
            'token' => $token,
            'email' => $this->record->email,
        ]);

        Mail::to($this->record->email)->send(new TenantInvitationMail(
            tenant: $this->record,
            landlord: auth()->user(),
            unit: $unit->load('property'),
            invitationUrl: $invitationUrl,
        ));
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
