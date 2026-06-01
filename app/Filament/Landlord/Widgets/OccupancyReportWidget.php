<?php

namespace App\Filament\Landlord\Widgets;

use App\Models\Unit;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OccupancyReportWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Occupancy';

    protected function getStats(): array
    {
        $query = Unit::query()->whereHas('property', fn ($query) => $query->where('landlord_id', auth()->id()));

        $total = (clone $query)->count();
        $occupied = (clone $query)->where('status', 'occupied')->count();
        $vacant = (clone $query)->where('status', 'vacant')->count();
        $maintenance = (clone $query)->where('status', 'maintenance')->count();

        return [
            Stat::make('Total units', number_format($total))->icon('heroicon-o-home-modern'),
            Stat::make('Occupied', number_format($occupied))->color('success')->icon('heroicon-o-user-group'),
            Stat::make('Vacant', number_format($vacant))->color('warning')->icon('heroicon-o-home'),
            Stat::make('Maintenance', number_format($maintenance))->color('info')->icon('heroicon-o-wrench-screwdriver'),
        ];
    }
}
