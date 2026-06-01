<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Receipt;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceiptPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tenant_can_download_their_receipt_as_a_pdf(): void
    {
        $tenant = User::factory()->create(['role' => 'tenant', 'status' => 'active']);
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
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
        $invoice = Invoice::query()->create([
            'tenant_id' => $tenant->id,
            'unit_id' => $unit->id,
            'billing_period' => '2026-06-01',
            'invoice_number' => 'INV-202606-U00001',
            'amount' => 450000,
            'paid_amount' => 450000,
            'due_date' => '2026-06-10',
            'status' => 'paid',
        ]);
        $payment = Payment::query()->create([
            'invoice_id' => $invoice->id,
            'tenant_id' => $tenant->id,
            'amount' => 450000,
            'method' => 'card',
            'provider' => 'Flutterwave',
            'reference' => 'TENPAY-TEST',
            'status' => 'successful',
            'paid_at' => now(),
        ]);
        $receipt = Receipt::query()->create([
            'payment_id' => $payment->id,
            'receipt_number' => 'RCT-TEST',
            'amount' => 450000,
            'issued_at' => now(),
        ]);

        $response = $this->actingAs($tenant)->get(route('tenant.receipts.pdf', $receipt));

        $response->assertOk()
            ->assertDownload('RCT-TEST.pdf')
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $response->getContent());
    }
}
