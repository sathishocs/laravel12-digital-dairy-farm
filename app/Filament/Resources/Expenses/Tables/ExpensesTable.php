<?php

namespace App\Filament\Resources\Expenses\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExpensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->date()
                    ->sortable(),
                TextColumn::make('expensecategory.name')
                    ->numeric()
                    ->label('Expense Category')
                    ->sortable(),
                TextColumn::make('amount')
                    ->numeric()
                    ->sortable()
                    ->summarize(
                        Summarizer::make('amount')
                            ->label('Total Amount')
                            ->using(fn ($query) => $query->sum('amount'))
                            ->money('bdt')
                    ),

            ])
            ->filters([
                SelectFilter::make('expense_category_id')
                    ->label('Expense Category')
                    ->relationship('expensecategory', 'name')
                    ->searchable()
                    ->preload(),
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
                DeleteAction::make(),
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
