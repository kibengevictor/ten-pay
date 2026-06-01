<?php

namespace App\Filament\Landlord\Widgets;

use App\Models\Invoice;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RevenueReportWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Revenue';

    protected function getStats(): array
    {
        $invoiceQuery = Invoice::query()->whereHas('unit.property', fn ($query) => $query->where('landlord_id', auth()->id()));
        $paymentQuery = Payment::query()->where('status', 'successful')->whereHas('invoice.unit.property', fn ($query) => $query->where('landlord_id', auth()->id()));

        $billed = (clone $invoiceQuery)->sum('amount');
        $collected = (clone $paymentQuery)->sum('amount');
        $outstanding = (clone $invoiceQuery)->whereIn('status', ['pending', 'partially_paid', 'overdue'])->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')->value('total');
        $paidThisMonth = (clone $paymentQuery)->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount');

        return [
            Stat::make('Total billed', 'UGX ' . number_format($billed))->icon('heroicon-o-document-currency-dollar'),
            Stat::make('Collected', 'UGX ' . number_format($collected))->color('success')->icon('heroicon-o-banknotes'),
            Stat::make('Outstanding', 'UGX ' . number_format($outstanding))->color($outstanding > 0 ? 'warning' : 'success')->icon('heroicon-o-exclamation-triangle'),
            Stat::make('Paid this month', 'UGX ' . number_format($paidThisMonth))->color('info')->icon('heroicon-o-credit-card'),
        ];
    }
}
