<?php

namespace App\Filament\Tenant\Pages;

use App\Filament\Tenant\Widgets\TenantStatsOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            TenantStatsOverview::class,
        ];
    }
}
