<?php

namespace App\Filament\Resources\Food\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\CowFood;
use App\Models\Food;
use App\Models\FoodAdd;
use App\Models\FoodExpense;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class FoodTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(
                Food::query()->with('unit')
                    ->withSum('foodAdds', DB::raw('price * available_qty'))
                    ->withSum('foodAdds', 'available_qty')
                    ->withSum('foodExpenses', 'qty')
                    ->withSum('foodExpenses', 'total_bill')

            )
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('available_stock')
                    ->label('Available Stock')
                    ->getStateUsing(function ($record) {
                        return number_format($record->food_adds_sum_available_qty, 1).' '.$record->unit->name.' ('.number_format($record->food_adds_sum_price_available_qty).'₹  )';
                    }),

                TextColumn::make('consumed_stock')
                    ->label('Used')

                    ->getStateUsing(function ($record) {
                        return number_format($record->food_expenses_sum_qty, 1).' '.$record->unit->name.' ('.number_format($record->food_expenses_sum_total_bill).'₹  )';
                    }),

            ])
            ->filters([
                SelectFilter::make('food_category_id')
                    ->label('Feed Category')
                    ->searchable()
                    ->preload()
                    ->relationship('foodcategory', 'name'),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record, $action) {
                        $foodAdd = FoodAdd::where('food_id', $record->id)->exists();
                        $foodExpense = FoodExpense::where('food_id', $record->id)->exists();
                        $cow = CowFood::where('food_id', $record->id)->exists();

                        if ($foodAdd || $foodExpense || $cow) {
                            Notification::make()
                                ->title("You can't delete it ")
                                ->danger()
                                ->send();
                            $action->cancel();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                    FilamentExportBulkAction::make('export')
                        ->defaultFormat('pdf')
                        ->label('Print')
                        ->directDownload(),
                ]),
            ]);
    }
}
