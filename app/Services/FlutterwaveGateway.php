<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FlutterwaveGateway
{
    public function createCheckout(Payment $payment): string
    {
        $this->ensureConfigured();

        $payment->loadMissing('tenant', 'invoice');

        $response = Http::acceptJson()
            ->withToken(config('services.flutterwave.secret_key'))
            ->post($this->endpoint('/v3/payments'), [
                'tx_ref' => $payment->reference,
                'amount' => (float) $payment->amount,
                'currency' => config('services.flutterwave.currency', 'UGX'),
                'redirect_url' => route('payments.return'),
                'payment_options' => $payment->method === 'card' ? 'card' : 'mobilemoneyuganda',
                'customer' => [
                    'email' => $payment->tenant->email,
                    'phonenumber' => $payment->tenant->phone,
                    'name' => $payment->tenant->name,
                ],
                'customizations' => [
                    'title' => config('app.name'),
                    'description' => 'Rent payment for '.$payment->invoice->invoice_number,
                ],
                'meta' => [
                    'payment_id' => $payment->id,
                    'invoice_id' => $payment->invoice_id,
                ],
            ]);

        return (string) $this->successfulData($response, 'link');
    }

    public function verifyTransaction(string|int $transactionId): array
    {
        $this->ensureConfigured();

        $response = Http::acceptJson()
            ->withToken(config('services.flutterwave.secret_key'))
            ->get($this->endpoint('/v3/transactions/'.$transactionId.'/verify'));

        return $this->successfulData($response);
    }

    public function hasValidWebhookSignature(?string $signature, string $payload, ?string $legacySignature = null): bool
    {
        $secretHash = (string) config('services.flutterwave.webhook_secret_hash');

        if (blank($secretHash)) {
            return false;
        }

        if (filled($signature)) {
            $expected = base64_encode(hash_hmac('sha256', $payload, $secretHash, true));

            return hash_equals($expected, $signature);
        }

        return filled($legacySignature) && hash_equals($secretHash, $legacySignature);
    }

    private function successfulData(Response $response, ?string $key = null): mixed
    {
        if (! $response->successful() || $response->json('status') !== 'success') {
            throw new RuntimeException('Flutterwave request failed: '.$response->body());
        }

        $data = $response->json('data');

        if ($key !== null) {
            $data = data_get($data, $key);
        }

        if (blank($data)) {
            throw new RuntimeException('Flutterwave returned an incomplete response.');
        }

        return $data;
    }

    private function ensureConfigured(): void
    {
        if (blank(config('services.flutterwave.secret_key'))) {
            throw new RuntimeException('FLW_SECRET_KEY is not configured.');
        }
    }

    private function endpoint(string $path): string
    {
        return rtrim((string) config('services.flutterwave.base_url'), '/').$path;
    }
}
