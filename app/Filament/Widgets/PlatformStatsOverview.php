<?php

namespace App\Filament\Widgets;

use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PlatformStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Active landlords', User::query()->where('role', 'landlord')->where('status', 'active')->count()),
            Stat::make('Properties', Property::query()->count()),
            Stat::make('Occupied units', Unit::query()->where('status', 'occupied')->count()),
            Stat::make('Collected', 'UGX '.number_format((float) Payment::query()->where('status', 'successful')->sum('amount')))->color('success'),
            Stat::make('Open complaints', Complaint::query()->whereIn('status', ['open', 'in_progress'])->count())->color('warning'),
        ];
    }
}
