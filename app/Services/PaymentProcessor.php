<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PaymentProcessor
{
    public function __construct(
        private readonly FlutterwaveGateway $gateway,
        private readonly BrevoSmsService $sms,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function initiate(Invoice $invoice, string $method): Payment
    {
        if (! in_array($method, ['mobile_money', 'card'], true)) {
            throw new RuntimeException('Unsupported payment method.');
        }

        $payment = DB::transaction(function () use ($invoice, $method): Payment {
            $invoice = Invoice::query()->lockForUpdate()->findOrFail($invoice->id);
            $balance = round((float) $invoice->amount - (float) $invoice->paid_amount, 2);

            if ($balance <= 0 || $invoice->status === 'paid') {
                throw new RuntimeException('This invoice has already been paid.');
            }

            return Payment::query()->create([
                'invoice_id' => $invoice->id,
                'tenant_id' => $invoice->tenant_id,
                'amount' => $balance,
                'method' => $method,
                'provider' => 'Flutterwave',
                'gateway' => 'flutterwave',
                'reference' => 'TENPAY-'.Str::upper(Str::random(24)),
                'status' => 'pending',
                'initiated_at' => now(),
            ]);
        });

        try {
            $checkoutUrl = $this->gateway->createCheckout($payment);

            $payment->update(['checkout_url' => $checkoutUrl]);
        } catch (Throwable $exception) {
            $payment->update([
                'status' => 'failed',
                'processed_at' => now(),
            ]);

            throw $exception;
        }

        $this->auditLogger->log('payment.initiated', $payment, newValues: [
            'invoice_id' => $payment->invoice_id,
            'amount' => $payment->amount,
            'method' => $payment->method,
            'reference' => $payment->reference,
        ]);

        return $payment->refresh();
    }

    public function processTransaction(string|int $transactionId, ?string $expectedReference = null): ?Payment
    {
        $transaction = $this->gateway->verifyTransaction($transactionId);
        $reference = (string) data_get($transaction, 'tx_ref', $expectedReference);

        if (blank($reference) || ($expectedReference && ! hash_equals($expectedReference, $reference))) {
            throw new RuntimeException('Payment reference verification failed.');
        }

        $payment = Payment::query()->where('reference', $reference)->first();

        if (! $payment) {
            return null;
        }

        if (data_get($transaction, 'status') !== 'successful') {
            $payment->update([
                'gateway_transaction_id' => (string) $transactionId,
                'gateway_payload' => $transaction,
                'status' => in_array(data_get($transaction, 'status'), ['failed', 'cancelled'], true) ? data_get($transaction, 'status') : 'processing',
                'processed_at' => now(),
            ]);

            return $payment->refresh();
        }

        $currency = (string) data_get($transaction, 'currency');
        $amount = (float) data_get($transaction, 'charged_amount', data_get($transaction, 'amount', 0));

        if ($currency !== config('services.flutterwave.currency', 'UGX') || $amount < (float) $payment->amount) {
            throw new RuntimeException('Payment amount or currency verification failed.');
        }

        return $this->complete($payment, (string) $transactionId, $transaction);
    }

    public function reconcilePending(): int
    {
        $processed = 0;

        Payment::query()
            ->whereIn('status', ['pending', 'processing'])
            ->whereNotNull('gateway_transaction_id')
            ->each(function (Payment $payment) use (&$processed): void {
                try {
                    $this->processTransaction($payment->gateway_transaction_id, $payment->reference);
                    $processed++;
                } catch (Throwable $exception) {
                    report($exception);
                }
            });

        return $processed;
    }

    private function complete(Payment $payment, string $transactionId, array $transaction): Payment
    {
        $payment = DB::transaction(function () use ($payment, $transactionId, $transaction): Payment {
            $payment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($payment->status === 'successful') {
                return $payment;
            }

            $payment->update([
                'gateway_transaction_id' => $transactionId,
                'gateway_payload' => $transaction,
                'status' => 'successful',
                'paid_at' => now(),
                'processed_at' => now(),
            ]);

            $invoice = Invoice::query()->lockForUpdate()->findOrFail($payment->invoice_id);
            $paidAmount = (float) $invoice->payments()->where('status', 'successful')->sum('amount');
            $paidAmount = min((float) $invoice->amount, $paidAmount);

            $invoice->update([
                'paid_amount' => $paidAmount,
                'status' => $paidAmount >= (float) $invoice->amount ? 'paid' : 'partially_paid',
            ]);

            Receipt::query()->firstOrCreate(
                ['payment_id' => $payment->id],
                [
                    'receipt_number' => 'RCT-'.now()->format('YmdHis').'-'.$payment->id,
                    'amount' => $payment->amount,
                    'issued_at' => now(),
                ],
            );

            return $payment;
        });

        $payment->loadMissing('tenant', 'invoice');
        $this->sms->send(
            $payment->tenant,
            'TenPay: payment of UGX '.number_format((float) $payment->amount).' for '.$payment->invoice->invoice_number.' was confirmed.',
            'payment-confirmed',
        );
        $this->auditLogger->log('payment.confirmed', $payment, newValues: [
            'invoice_id' => $payment->invoice_id,
            'amount' => $payment->amount,
            'reference' => $payment->reference,
            'gateway_transaction_id' => $payment->gateway_transaction_id,
        ]);

        return $payment->refresh();
    }
}
