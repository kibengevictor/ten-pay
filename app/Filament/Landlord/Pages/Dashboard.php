<?php

namespace App\Filament\Landlord\Pages;

use App\Filament\Landlord\Widgets\LandlordStatsOverview;
use App\Filament\Landlord\Widgets\LandlordRevenueTrendChart;
use App\Filament\Landlord\Widgets\InvoiceStatusChart;
use App\Filament\Landlord\Widgets\OccupancyReportWidget;
use App\Filament\Landlord\Widgets\RevenueReportWidget;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.landlord.pages.dashboard';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static UnitEnum|string|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Reports';

    protected static ?int $navigationSort = 1;

    public function getWidgets(): array
    {
        if (auth()->user()?->status !== 'active') {
            return [];
        }

        return [
            LandlordStatsOverview::class,
            OccupancyReportWidget::class,
            RevenueReportWidget::class,
            LandlordRevenueTrendChart::class,
            InvoiceStatusChart::class,
        ];
    }
}
