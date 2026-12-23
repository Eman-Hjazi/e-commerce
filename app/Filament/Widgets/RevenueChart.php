<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class RevenueChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Revenue';

    protected ?string $description = 'Paid orders only';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days'];
    }

    protected function getData(): array
    {
        $days = in_array($this->filter, ['7', '30', '90'], true) ? (int) $this->filter : 30;
        $start = today()->subDays($days - 1);

        $totals = Order::query()
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, SUM(total) as revenue')
            ->groupBy('day')
            ->pluck('revenue', 'day');

        // Days without sales are shown as zero
        $dates = collect(range(0, $days - 1))->map(fn (int $i) => $start->copy()->addDays($i));

        return [
            'datasets' => [[
                'label' => 'Revenue (USD)',
                'data' => $dates->map(fn ($date) => (float) ($totals[$date->toDateString()] ?? 0))->all(),
                'fill' => true,
            ]],
            'labels' => $dates->map(fn ($date) => $date->format('M j'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
