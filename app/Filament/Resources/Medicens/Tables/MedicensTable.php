<?php

namespace App\Filament\Resources\Medicens\Tables;

use App\Models\MedicenAdd;
use App\Models\MedicenExpense;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MedicensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query
                    ->withSum('medicenAdds', 'qty')
                    ->withSum('medicenExpenses', 'qty');
            })
            ->columns([
                TextColumn::make('name')
                    ->searchable(),

                TextColumn::make('stock')
                    ->label('Stock')
                    ->state(function ($record) {
                        $adds = $record->medicen_adds_sum_qty ?? 0;
                        $expenses = $record->medicen_expenses_sum_qty ?? 0;

                        return $adds - $expenses;
                    })
                    ->sortable(),

                TextColumn::make('unit.name')
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record, $action) {
                        $medicenAdd = MedicenAdd::where('medicen_id', $record->id)->exists();
                        $medicenExpense = MedicenExpense::where('medicen_id', $record->id)->exists();

                        if ($medicenAdd || $medicenExpense) {
                            Notification::make()
                                ->title("You can't delete it ")
                                ->danger()
                                ->send();
                            $action->cancel();
                        }
                    }),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
