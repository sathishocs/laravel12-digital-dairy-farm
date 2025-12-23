<?php

namespace App\Filament\Resources\FoodExpenses\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\FeedMix;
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

class FoodExpensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cow.name')
                    ->label('Animal')
                    ->visible(auth()->user()->can('DetailsTracking:Cow')),

                TextColumn::make('food.name')
                    ->label('Feed Name')
                    ->searchable(),
                TextColumn::make('qty')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('total_bill')
                    ->label('Cost')
                    ->getStateUsing(fn ($record) => number_format($record->total_bill, 2).' Tk')
                    ->summarize(
                        Summarizer::make('total_bill')
                            ->label('Total Cost')
                            ->using(fn ($query) => $query->sum('total_bill'))
                            ->money('bdt')
                    ),
                TextColumn::make('date')
                    ->date()
                    ->sortable(),

            ])
            ->filters([
                SelectFilter::make('cow_id')
                    ->label('Animal')
                    ->relationship('cow', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(auth()->user()->can('DetailsTracking:Cow')),
                SelectFilter::make('feed_mix_id')
                    ->label('Fed Mixing')
                    ->options(FeedMix::query()->pluck('name', 'id'))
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
            // ->filtersFormColumns(2)
            ->filtersFormColumns(2)
            ->recordActions([
                // EditAction::make(),
                DeleteAction::make(),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    FilamentExportBulkAction::make('export')
                        ->defaultFormat('pdf')
                        ->label('Print')
                        ->directDownload(),
                ]),
            ]);
    }
}
