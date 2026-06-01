<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\SystemSetting;
use App\Models\Unit;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class MonthlyInvoiceGenerator
{
    public function __construct(
        private readonly BrevoSmsService $sms,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function generate(CarbonInterface|string|null $month = null): int
    {
        $period = $month instanceof CarbonInterface
            ? CarbonImmutable::instance($month)->startOfMonth()
            : CarbonImmutable::parse($month ?? 'now')->startOfMonth();
        $dueDay = min(max((int) SystemSetting::query()->where('key', 'rent_due_day')->value('value') ?: 10, 1), $period->daysInMonth);
        $created = 0;

        Unit::query()
            ->whereNotNull('tenant_id')
            ->where('status', 'occupied')
            ->with('tenant')
            ->each(function (Unit $unit) use ($period, $dueDay, &$created): void {
                $existingInvoice = Invoice::query()
                    ->where('unit_id', $unit->id)
                    ->whereDate('billing_period', $period->toDateString())
                    ->exists();

                if ($existingInvoice) {
                    return;
                }

                $invoice = Invoice::query()->create([
                    'tenant_id' => $unit->tenant_id,
                    'unit_id' => $unit->id,
                    'billing_period' => $period,
                    'invoice_number' => 'INV-'.$period->format('Ym').'-U'.str_pad((string) $unit->id, 5, '0', STR_PAD_LEFT),
                    'amount' => $unit->rent_amount,
                    'paid_amount' => 0,
                    'due_date' => $period->day($dueDay)->toDateString(),
                    'status' => 'pending',
                    'notes' => 'Monthly rent for '.$period->format('F Y'),
                ]);

                $created++;
                $this->sms->send(
                    $unit->tenant,
                    'TenPay: '.$invoice->invoice_number.' for UGX '.number_format((float) $invoice->amount).' is due on '.$invoice->due_date->format('d M Y').'.',
                    'rent-invoice',
                );
                $this->auditLogger->log('invoice.generated', $invoice, newValues: [
                    'invoice_number' => $invoice->invoice_number,
                    'tenant_id' => $invoice->tenant_id,
                    'unit_id' => $invoice->unit_id,
                    'billing_period' => $invoice->billing_period?->toDateString(),
                    'amount' => $invoice->amount,
                ]);
            });

        return $created;
    }

    public function markOverdue(): int
    {
        return Invoice::query()
            ->whereIn('status', ['pending', 'partially_paid'])
            ->whereDate('due_date', '<', today())
            ->update(['status' => 'overdue']);
    }
}
