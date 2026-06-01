<?php

namespace App\Observers;

use App\Models\Notice;
use App\Models\Unit;
use App\Models\UnitRentRate;
use App\Services\AuditLogger;
use App\Services\BrevoSmsService;
use Illuminate\Support\Facades\Schema;

class UnitObserver
{
    public function __construct(
        private readonly BrevoSmsService $sms,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function created(Unit $unit): void
    {
        if (! Schema::hasTable('unit_rent_rates')) {
            return;
        }

        $rate = UnitRentRate::query()->create([
            'unit_id' => $unit->id,
            'changed_by' => auth()->id(),
            'old_amount' => null,
            'new_amount' => $unit->rent_amount,
            'reason' => 'Initial recorded rent',
            'effective_from' => now(),
        ]);

        $this->auditLogger->log('rent.initialized', $rate, newValues: [
            'rent_amount' => $unit->rent_amount,
        ]);
    }

    public function updated(Unit $unit): void
    {
        if (! $unit->wasChanged('rent_amount') || ! Schema::hasTable('unit_rent_rates')) {
            return;
        }

        $oldAmount = $unit->getOriginal('rent_amount');
        $rate = UnitRentRate::query()->create([
            'unit_id' => $unit->id,
            'changed_by' => auth()->id(),
            'old_amount' => $oldAmount,
            'new_amount' => $unit->rent_amount,
            'reason' => 'Rent adjusted from unit management',
            'effective_from' => now(),
        ]);

        $this->auditLogger->log('rent.adjusted', $rate, oldValues: [
            'rent_amount' => $oldAmount,
        ], newValues: [
            'rent_amount' => $unit->rent_amount,
        ]);

        if (! $unit->tenant_id) {
            return;
        }

        $unit->loadMissing('tenant', 'property');
        Notice::query()->create([
            'author_id' => auth()->id() ?? $unit->property->landlord_id,
            'property_id' => $unit->property_id,
            'tenant_id' => $unit->tenant_id,
            'target' => 'tenant',
            'title' => 'Rent adjustment for '.$unit->name,
            'body' => 'Your monthly rent has changed from UGX '.number_format((float) $oldAmount).' to UGX '.number_format((float) $unit->rent_amount).'.',
            'published_at' => now(),
        ]);

        $this->sms->send(
            $unit->tenant,
            'TenPay: rent for '.$unit->name.' changed from UGX '.number_format((float) $oldAmount).' to UGX '.number_format((float) $unit->rent_amount).'.',
            'rent-adjustment',
        );
    }
}
