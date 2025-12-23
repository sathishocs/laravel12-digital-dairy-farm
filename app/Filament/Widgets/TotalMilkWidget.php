<?php

namespace App\Filament\Widgets;

use App\Models\Cow;
use App\Models\Expense;
use App\Models\Food;
use App\Models\FoodExpense;
use App\Models\MilkAdd;
use App\Models\MilkSale;
use App\Models\Salarie;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalMilkWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $today = today();

        /* ==========================
         | Milk Calculations
         ========================== */
        $totalMilkAdded = MilkAdd::sum('qty');
        $totalMilkSold  = MilkSale::sum('qty');
        $totalMilkRemaining = $totalMilkAdded - $totalMilkSold;

        $todayMilkAdded = MilkAdd::whereDate('added_at', $today)->sum('qty');
        $todayMilkSold  = MilkSale::whereDate('date', $today)->sum('qty');

        /* ==========================
         | Sales Amounts
         ========================== */
        $todaySales = MilkSale::whereDate('date', $today)
            ->selectRaw('SUM(qty * price) as sale_total, SUM(due) as due_total')
            ->first();

        $totalSales = MilkSale::selectRaw('SUM(qty * price) as sale_total, SUM(due) as due_total')
            ->first();

        $todaySaleAmount = (float) ($todaySales->sale_total ?? 0);
        $todaySaleDue    = (float) ($todaySales->due_total ?? 0);

        $totalSaleAmount = (float) ($totalSales->sale_total ?? 0);
        $totalSaleDue    = (float) ($totalSales->due_total ?? 0);

        /* ==========================
         | Livestock
         ========================== */
        $totalCow = Cow::where('status', 1)->count();

        /* ==========================
         | Expenses
         ========================== */
        $foodExpense   = FoodExpense::sum('total_bill');
        $otherExpense  = Expense::sum('amount');
        $salaryExpense = Salarie::sum('net_salary');

        $totalExpense = $foodExpense + $otherExpense + $salaryExpense;

        $todayExpense =
            FoodExpense::whereDate('date', $today)->sum('total_bill')
            + Expense::whereDate('date', $today)->sum('amount')
            + Salarie::whereDate('payment_date', $today)->sum('net_salary');

        /* ==========================
         | Feed Stock
         ========================== */
        $totalFoodStock = Food::count();

        return [
            Stat::make('Available Milk Stock', number_format($totalMilkRemaining, 2) . ' liters')
                ->description('Total milk currently available in stock')
                ->descriptionIcon('heroicon-m-plus-circle')
                ->color('success'),

            Stat::make('Total Milk Sold', number_format($totalMilkSold, 2) . ' liters')
                ->description('Total quantity of milk sold')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('warning'),

            Stat::make('Milk Added Today', number_format($todayMilkAdded, 2) . ' liters')
                ->description('Milk quantity added today')
                ->descriptionIcon('heroicon-m-plus')
                ->color('success'),

            Stat::make('Milk Sold Today', number_format($todayMilkSold, 2) . ' liters')
                ->description('Milk quantity sold today')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('primary'),

            Stat::make('Today’s Sales Amount', 'INR ' . number_format($todaySaleAmount, 2))
                ->description('Total sales amount for today')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),

            Stat::make('Today’s Outstanding Amount', 'INR ' . number_format($todaySaleDue, 2))
                ->description('Outstanding amount from today’s sales')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning'),

            Stat::make('Total Sales Amount', 'INR ' . number_format($totalSaleAmount, 2))
                ->description('Overall total sales amount')
                ->descriptionIcon('heroicon-m-currency-rupee')
                ->color('success'),

            Stat::make('Total Outstanding Amount', 'INR ' . number_format($totalSaleDue, 2))
                ->description('Overall outstanding sales amount')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning'),

            Stat::make('Total Animals', number_format($totalCow))
                ->description('Total number of active animals')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('secondary'),

            Stat::make('Total Expenses', 'INR ' . number_format($totalExpense, 2))
                ->description('Overall total expenses')
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('danger'),

            Stat::make('Today’s Expenses', 'INR ' . number_format($todayExpense, 2))
                ->description('Expenses recorded today')
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('danger'),

            Stat::make('Total Feed Stock Items', number_format($totalFoodStock))
                ->description('Total feed stock items available')
                ->descriptionIcon('heroicon-m-cube')
                ->color('emerald'),
        ];
    }
}