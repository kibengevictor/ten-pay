<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Carbon\CarbonImmutable;
use Filament\Widgets\ChartWidget;

class PlatformRevenueTrendChart extends ChartWidget
{
    protected ?string $heading = 'Platform collections: last 6 months';

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn (int $offset) => CarbonImmutable::now()->startOfMonth()->subMonths($offset));

        return [
            'datasets' => [[
                'label' => 'Successful payments (UGX)',
                'data' => $months->map(fn (CarbonImmutable $month) => Payment::query()
                    ->where('status', 'successful')
                    ->whereBetween('paid_at', [$month, $month->endOfMonth()])
                    ->sum('amount'))
                    ->all(),
            ]],
            'labels' => $months->map->format('M Y')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
