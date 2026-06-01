<?php

namespace App\Filament\Landlord\Widgets;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\Property;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LandlordStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $landlordId = auth()->id();

        $properties = Property::query()->where('landlord_id', $landlordId)->count();
        $activeTenants = User::query()
            ->where('role', 'tenant')
            ->where('status', 'active')
            ->whereHas('rentedUnits.property', fn ($query) => $query->where('landlord_id', $landlordId))
            ->count();
        $outstandingRent = Invoice::query()->whereHas('unit.property', fn ($query) => $query->where('landlord_id', $landlordId))->whereIn('status', ['pending', 'partially_paid', 'overdue'])->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')->value('total');
        $openComplaints = Complaint::query()->whereIn('status', ['open', 'in_progress'])->whereHas('unit.property', fn ($query) => $query->where('landlord_id', $landlordId))->count();

        return [
            Stat::make('Properties', number_format($properties))->icon('heroicon-o-building-office-2'),
            Stat::make('Active Tenants', number_format($activeTenants))->color('success')->icon('heroicon-o-user-group'),
            Stat::make('Outstanding Rent', 'UGX ' . number_format($outstandingRent))->color($outstandingRent > 0 ? 'warning' : 'success')->icon('heroicon-o-document-currency-dollar'),
            Stat::make('Open Complaints', number_format($openComplaints))->color($openComplaints > 0 ? 'danger' : 'success')->icon('heroicon-o-chat-bubble-left-right'),
        ];
    }
}
