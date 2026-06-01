<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Property;
use App\Models\SmsMessage;
use App\Models\Unit;
use App\Models\User;
use App\Services\MonthlyInvoiceGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonthlyInvoiceGeneratorTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_one_invoice_per_occupied_unit_and_month(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $tenant = User::factory()->create(['role' => 'tenant', 'status' => 'active', 'phone' => '+256700000001']);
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

        $generator = app(MonthlyInvoiceGenerator::class);

        $this->assertSame(1, $generator->generate('2026-06-01'));
        $this->assertSame(0, $generator->generate('2026-06-01'));
        $this->assertDatabaseHas('invoices', [
            'unit_id' => $unit->id,
            'tenant_id' => $tenant->id,
            'billing_period' => '2026-06-01 00:00:00',
            'amount' => 450000,
            'status' => 'pending',
        ]);
        $this->assertSame(1, Invoice::query()->count());
        $this->assertDatabaseHas('sms_messages', [
            'user_id' => $tenant->id,
            'tag' => 'rent-invoice',
            'status' => 'skipped',
        ]);
        $this->assertSame(1, SmsMessage::query()->count());
    }
}
