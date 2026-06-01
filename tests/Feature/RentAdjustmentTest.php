<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentAdjustmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_rent_changes_are_recorded_and_the_tenant_is_notified(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $tenant = User::factory()->create(['role' => 'tenant', 'status' => 'active', 'phone' => '+256700000003']);
        $property = Property::query()->create([
            'landlord_id' => $landlord->id,
            'name' => 'Test Property',
            'type' => 'apartment',
            'address' => 'Kampala',
            'status' => 'active',
        ]);
        $unit = Unit::query()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'name' => 'A1',
            'rent_amount' => 450000,
            'status' => 'occupied',
        ]);

        $this->actingAs($landlord);
        $unit->update(['rent_amount' => 500000]);

        $this->assertDatabaseHas('unit_rent_rates', [
            'unit_id' => $unit->id,
            'old_amount' => null,
            'new_amount' => 450000,
        ]);
        $this->assertDatabaseHas('unit_rent_rates', [
            'unit_id' => $unit->id,
            'changed_by' => $landlord->id,
            'old_amount' => 450000,
            'new_amount' => 500000,
        ]);
        $this->assertSame(2, $unit->rentRates()->count());
        $this->assertDatabaseHas('notices', [
            'tenant_id' => $tenant->id,
            'title' => 'Rent adjustment for A1',
        ]);
        $this->assertDatabaseHas('sms_messages', [
            'user_id' => $tenant->id,
            'tag' => 'rent-adjustment',
            'status' => 'skipped',
        ]);
    }
}
