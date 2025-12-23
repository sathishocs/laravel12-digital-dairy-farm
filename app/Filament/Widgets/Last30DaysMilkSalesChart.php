<?php

namespace App\Filament\Widgets;

use App\Models\MilkSale;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class Last30DaysMilkSalesChart extends ChartWidget
{
    protected ?string $heading = 'Milk Sales Chart for the Last 30 Days';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected ?string $pollingInterval = null;

    protected function getData(): array
    {
        $startDate = Carbon::today()->subDays(29);
        $endDate = Carbon::today();

        // Fetch summed quantities per date within the range
        $rows = MilkSale::query()
            ->selectRaw('date as sale_date, SUM(qty) as total_qty')
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('sale_date')
            ->orderBy('sale_date')
            ->get()
            ->keyBy('sale_date');

        $labels = [];
        $data = [];

        // Build a continuous 30-day series with zero fill for missing dates
        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $dateKey = $d->toDateString();
            $labels[] = $d->format('M d');
            $data[] = (float) ($rows[$dateKey]->total_qty ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Milk sold (liters)',
                    'data' => $data,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getMaxHeight(): ?string
    {
        return '20rem';
    }
}
