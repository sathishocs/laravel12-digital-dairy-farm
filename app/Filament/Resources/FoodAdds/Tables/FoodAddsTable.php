<?php

namespace App\Filament\Resources\FoodAdds\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\FoodAdd;
use App\Models\Supplier;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FoodAddsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(FoodAdd::query()->with('food.unit'))
            ->columns([
                TextColumn::make('supplier.name')
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('food.name')
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('qty')
                    ->label('Quantity')
                    ->formatStateUsing(fn ($record) => $record->qty.' '.($record->food->unit->name ?? ''))
                    ->sortable(),

                TextColumn::make('price')
                    ->sortable(),

                TextColumn::make('total_bill')
                    ->label('Total')
                    ->sortable()
                    ->summarize(
                        Summarizer::make('total_bill')
                            ->label('Total Amount')
                            ->using(fn ($query) => $query->sum('total_bill'))
                            ->money('bdt')
                    ),
                TextColumn::make('date')
                    ->date()
                    ->sortable(),
                // TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('supplier_id')
                    ->label('Select Supplier')
                    ->options(Supplier::query()->pluck('name', 'id'))
                    ->searchable(),

                Filter::make('date')
                    ->form([
                        DatePicker::make('start_date')
                            ->native(false)
                            ->placeholder('Start Date')
                            ->label('Start Date'),
                        DatePicker::make('end_date')
                            ->native(false)
                            ->placeholder('End Date')
                            ->label('End Date'),
                    ])
                    ->columns(2)
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['start_date'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['end_date'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date', '<=', $date),
                            );
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record, $action) {
                        if ($record->qty != $record->available_qty) {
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
