<?php

namespace App\Livewire;

use App\Models\FoodAdd;
use App\Models\FoodExpense;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class FoodOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $avail_food = FoodAdd::query()
            ->sum(DB::raw('price * available_qty'));

        $foodExpense = FoodExpense::query()
            ->sum('total_bill');

        return [
            Stat::make('মোট খাবার আছে', '₹'.number_format($avail_food))
                ->descriptionIcon('heroicon-m-rectangle-stack'),

            Stat::make('মোট খাবার খাওয়ানো হয়েছে', '₹'.number_format($foodExpense))
                ->descriptionIcon('heroicon-m-rectangle-stack'),
        ];
    }
}
