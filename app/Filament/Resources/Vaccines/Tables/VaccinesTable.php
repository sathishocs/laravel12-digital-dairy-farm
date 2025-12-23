<?php

namespace App\Filament\Resources\Vaccines\Tables;

use Illuminate\Support\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Forms\Components\DatePicker;

class VaccinesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
               
                TextColumn::make('cow.name')
                    ->formatStateUsing(function ($record) {
                        $cow = $record->cow;
                        if (!$cow) {
                            return '-';
                        }
                        return $cow->name . ' (' . $cow->tag_number . ')';
                    })
                    ->label('Cow'),
                TextColumn::make('name')
                    ->label('Vaccine Name')
                    ->searchable(),


                SelectColumn::make('status')
                    ->options([
                        1 => 'Successful',
                        0 => 'Unsuccessful',
                    ])
                    ->selectablePlaceholder(false)
                    ->afterStateUpdated(function (bool $state, $record) {
                        Notification::make()
                            ->title($state ? 'Vaccine marked as Successful' : 'Vaccine marked as Unsuccessful')
                            ->success()
                            ->send();
                    }),

                TextColumn::make('next_due_date')
                    ->date()
                    ->label('Next scheduled date')
                    ->description(function ($record) {
                        if (! $record->next_due_date) {
                            return null;
                        }

                        $date = Carbon::parse($record->next_due_date);
                        // Ensure we always show whole days as an integer
                        $days = (int) now()->diffInDays($date, false);

                        if ($days > 0) {
                            return $days . ' days left';
                        }

                        if ($days === 0) {
                            return 'Today';
                        }

                        return abs($days) . ' days ago';
                    })
                    ->sortable(),

                TextColumn::make('notes')
                    ->wrap()
                    ->searchable(),
             
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        1 => 'Successful',
                        0 => 'Unsuccessful',
                    ])
                    ->default(0),

                Filter::make('next_due_date')
                    ->form([
                        DatePicker::make('from')
                            ->label('From Date'),
                        DatePicker::make('until')
                            ->label('Until Date'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['from'],
                                fn ($query, $date) => $query->whereDate('next_due_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn ($query, $date) => $query->whereDate('next_due_date', '<=', $date),
                            );
                    })
                    ->label('Next Scheduled Date Range')
                    ->columns(2)
                    ,

                    
            ], layout: FiltersLayout::AboveContent)
                ->filtersFormColumns(2)
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
