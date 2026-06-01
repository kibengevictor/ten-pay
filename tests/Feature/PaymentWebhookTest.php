<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use App\Services\PaymentProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_flutterwave_webhook_verifies_and_credits_a_payment(): void
    {
        config([
            'services.flutterwave.secret_key' => 'test-secret',
            'services.flutterwave.webhook_secret_hash' => 'webhook-hash',
        ]);
        Http::fake([
            'https://api.flutterwave.com/v3/payments' => Http::response([
                'status' => 'success',
                'data' => ['link' => 'https://checkout.flutterwave.test/payment'],
            ]),
        ]);

        $tenant = User::factory()->create(['role' => 'tenant', 'status' => 'active', 'phone' => '+256700000002']);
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
            'paid_amount' => 0,
            'due_date' => '2026-06-10',
            'status' => 'pending',
        ]);

        $this->actingAs($tenant);
        $payment = app(PaymentProcessor::class)->initiate($invoice, 'card');

        Http::fake([
            'https://api.flutterwave.com/v3/transactions/123/verify' => Http::response([
                'status' => 'success',
                'data' => [
                    'id' => 123,
                    'tx_ref' => $payment->reference,
                    'status' => 'successful',
                    'currency' => 'UGX',
                    'charged_amount' => 450000,
                ],
            ]),
        ]);

        $payload = [
            'event' => 'charge.completed',
            'data' => [
                'id' => 123,
                'tx_ref' => $payment->reference,
            ],
        ];
        $encodedPayload = json_encode($payload, JSON_THROW_ON_ERROR);
        $signature = base64_encode(hash_hmac('sha256', $encodedPayload, 'webhook-hash', true));

        $this->call('POST', '/api/webhooks/flutterwave', server: [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ], content: $encodedPayload)->assertOk();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'gateway_transaction_id' => '123',
            'status' => 'successful',
        ]);
        $this->assertDatabaseHas('receipts', ['payment_id' => $payment->id]);
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'paid_amount' => 450000,
            'status' => 'paid',
        ]);
    }

    public function test_flutterwave_webhook_rejects_an_invalid_signature(): void
    {
        config(['services.flutterwave.webhook_secret_hash' => 'expected-hash']);

        $this->postJson('/api/webhooks/flutterwave', [], ['verif-hash' => 'wrong-hash'])
            ->assertUnauthorized();
    }
}
