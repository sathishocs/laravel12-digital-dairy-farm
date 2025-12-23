<?php

namespace App\Livewire;

use App\Models\FoodExpense;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProfitLossOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {

        $foodExpense = FoodExpense::query()
            ->sum('total_bill');

        return [

            Stat::make('মোট খাবার খাওয়ানো হয়েছে', '₹'.number_format($foodExpense))
                ->descriptionIcon('heroicon-m-rectangle-stack'),
        ];
    }
}
