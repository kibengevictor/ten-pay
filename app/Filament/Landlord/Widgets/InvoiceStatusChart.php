<?php

namespace App\Filament\Landlord\Widgets;

use App\Models\Invoice;
use Filament\Widgets\ChartWidget;

class InvoiceStatusChart extends ChartWidget
{
    protected ?string $heading = 'Invoice status distribution';

    protected function getData(): array
    {
        $statuses = ['pending', 'partially_paid', 'paid', 'overdue', 'cancelled'];
        $query = Invoice::query()->whereHas('unit.property', fn ($property) => $property->where('landlord_id', auth()->id()));

        return [
            'datasets' => [[
                'label' => 'Invoices',
                'data' => collect($statuses)->map(fn (string $status) => (clone $query)->where('status', $status)->count())->all(),
                'backgroundColor' => ['#f59e0b', '#38bdf8', '#10b981', '#ef4444', '#94a3b8'],
            ]],
            'labels' => collect($statuses)->map(fn (string $status) => str($status)->headline()->toString())->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
