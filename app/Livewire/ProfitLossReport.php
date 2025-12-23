<?php

namespace App\Livewire;

use App\Models\Expense;
use App\Models\FoodExpense;
use App\Models\Income;
use App\Models\MilkSale;
use App\Models\Salarie;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Livewire\Component;

class ProfitLossReport extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public ?string $startDate = null;

    public ?string $endDate = null;

    public ?string $start_date = null;

    public ?string $end_date = null;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    DatePicker::make('start_date')
                        ->placeholder('Enter start Date')
                        ->native(false),
                    DatePicker::make('end_date')
                        ->placeholder('Enter end Date')
                        ->native(false),
                ])->columns(2),

            ]);
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function filter(): void
    {
        $state = $this->form->getState();
        $this->startDate = $state['start_date'] ?? null;
        $this->endDate = $state['end_date'] ?? null;
    }

    public function submit(): void
    {
        $this->filter();
    }

    public function render()
    {
        $foodExpense = FoodExpense::when($this->startDate, function ($query) {
            $query->whereDate('date', '>=', $this->startDate);
        })
            ->when($this->endDate, function ($query) {
                $query->whereDate('date', '<=', $this->endDate);
            })
            ->sum('total_bill');

        $expense = Expense::when($this->startDate, function ($query) {
            $query->whereDate('date', '>=', $this->startDate);
        })
            ->when($this->endDate, function ($query) {
                $query->whereDate('date', '<=', $this->endDate);
            })
            ->sum('amount');

        $expenseHR = Salarie::when($this->startDate, function ($query) {
            $query->whereDate('payment_date', '>=', $this->startDate);
        })
            ->when($this->endDate, function ($query) {
                $query->whereDate('payment_date', '<=', $this->endDate);
            })
            ->sum('net_salary');

        $milkSale = MilkSale::when($this->startDate, function ($query) {
            $query->whereDate('date', '>=', $this->startDate);
        })
            ->when($this->endDate, function ($query) {
                $query->whereDate('date', '<=', $this->endDate);
            })
            ->sum('total_bill');

        $income = Income::when($this->startDate, function ($query) {
            $query->whereDate('date', '>=', $this->startDate);
        })
            ->when($this->endDate, function ($query) {
                $query->whereDate('date', '<=', $this->endDate);
            })
            ->sum('amount');

        $revenue = $milkSale + $income;

        $totalExpense = $foodExpense + $expense + $expenseHR;

        $netProfit = $revenue - $totalExpense;

        $reports = [
            [
                'type' => 'Milk Sales',
                'amount' => number_format($milkSale, 2),
                'symble' => '+',
            ],
            [
                'type' => 'Other Income',
                'amount' => number_format($income, 2),
                'symble' => '+',
            ],
            [
                'type' => 'Feed Expense',
                'amount' => number_format($foodExpense, 2),
                'symble' => '-',
            ],
            [
                'type' => 'Other Expenses',
                'amount' => number_format($expense, 2),
                'symble' => '-',
            ],
            [
                'type' => 'Human Resource Expense',
                'amount' => number_format($expenseHR, 2),
                'symble' => '-',
            ],
        ];

        return view('livewire.profit-loss-report', compact('totalExpense', 'revenue', 'netProfit', 'reports'));
    }
}
