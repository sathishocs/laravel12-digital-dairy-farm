<?php

namespace App\Filament\Resources\MilkAdds\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\Cow;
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

class MilkAddsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cow.name')
                    ->label('Animal')
                    // ->visible(auth()->user()->can('DetailsTracking:Cow')),
                    ,
                TextColumn::make('qty')
                    ->numeric()
                    ->label('Quantity (Liter) ')
                    ->sortable()
                    ->summarize(
                        Summarizer::make('qty')
                            ->label('Total Quantity')
                            ->using(fn ($query) => number_format($query->sum('qty'), 2))
                    ),
                TextColumn::make('added_at')
                    ->dateTime()
                    ->label('Date')
                    ->sortable(),

                TextColumn::make('note')
                    ->searchable(),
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
                SelectFilter::make('cow_id')
                    ->label('Select Animal')
                    ->searchable()
                    ->options(Cow::query()->where('status', 1)->pluck('name', 'id'))
                    ->visible(auth()->user()->can('DetailsTracking:Cow')),

                Filter::make('added_at')
                    ->form([
                        DatePicker::make('from')
                            ->native(false)
                            ->placeholder('Select Start date')
                            ->label('Start date'),
                        DatePicker::make('until')
                            ->native(false)
                            ->placeholder('Select End Date')
                            ->label('End date'),
                    ])
                    ->columns(2)
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn (Builder $q, $date): Builder => $q->whereDate('added_at', '>=', $date))
                            ->when($data['until'] ?? null, fn (Builder $q, $date): Builder => $q->whereDate('added_at', '<=', $date));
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
