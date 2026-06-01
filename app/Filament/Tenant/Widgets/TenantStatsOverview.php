<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Unit;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TenantStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $tenantId = auth()->id();

        $currentRent = Unit::query()->where('tenant_id', $tenantId)->sum('rent_amount');
        $outstanding = Invoice::query()->where('tenant_id', $tenantId)->whereIn('status', ['pending', 'partially_paid', 'overdue'])->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')->value('total');
        $paidThisMonth = Payment::query()->where('tenant_id', $tenantId)->where('status', 'successful')->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount');
        $openComplaints = Complaint::query()->where('tenant_id', $tenantId)->whereIn('status', ['open', 'in_progress'])->count();

        return [
            Stat::make('Current Rent', 'UGX ' . number_format($currentRent))->icon('heroicon-o-home-modern'),
            Stat::make('Outstanding Balance', 'UGX ' . number_format($outstanding))->color($outstanding > 0 ? 'warning' : 'success')->icon('heroicon-o-document-currency-dollar'),
            Stat::make('Paid This Month', 'UGX ' . number_format($paidThisMonth))->color('success')->icon('heroicon-o-credit-card'),
            Stat::make('Open Complaints', number_format($openComplaints))->color($openComplaints > 0 ? 'danger' : 'success')->icon('heroicon-o-chat-bubble-left-right'),
        ];
    }
}
