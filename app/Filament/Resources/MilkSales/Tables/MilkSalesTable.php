<?php

namespace App\Filament\Resources\MilkSales\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\MilkSale;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MilkSalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('date')
                    ->date()
                    ->sortable(),

                TextColumn::make('qty')
                    ->label('Letter')
                    ->summarize([
                        Summarizer::make('qty')
                            ->label('Total Liter')
                            ->using(fn ($query) => $query->sum('qty'))
                            ->money('ltrs'),
                    ]),

                TextColumn::make('total_bill')
                    ->label('Amount')

                    ->summarize([
                        Summarizer::make('total_bill')
                            ->label('Total Amount')
                            ->using(fn ($query) => $query->sum('total_bill'))
                            ->money('BDT'),
                    ]),

                TextColumn::make('due')
                    ->numeric()
                    ->sortable()
                    ->summarize([
                        Summarizer::make('total_due')
                            ->label('Total Due')
                            ->using(fn ($query) => $query->sum('due'))
                            ->money('BDT'),
                    ]),

                // Summarizer::make('due')
            ])
            ->filters([
                SelectFilter::make('customer_id')
                    ->label('Customer')
                    ->relationship('customer', 'name')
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
                // EditAction::make(),
                DeleteAction::make(),
                Action::make('addPayment')
                    ->label('Add Payment')
                    ->form([
                        TextInput::make('amount')
                            ->label('Amount')
                            ->numeric()
                            ->default(fn (MilkSale $record) => (float) $record->due)
                            ->required(),
                        DatePicker::make('date')
                            ->label('Date')
                            ->default(today())
                            ->native(false)
                            ->required(),

                    ])
                    ->action(function (MilkSale $record, array $data): void {
                        $amount = (float) ($data['amount'] ?? 0);

                        if ($amount <= 0) {
                            Notification::make()
                                ->title('Please enter a valid amount greater than 0')
                                ->danger()
                                ->send();

                            return;
                        }

                        if ($amount > (float) $record->due) {
                            Notification::make()
                                ->title('Amount exceeds due balance')
                                ->danger()
                                ->send();

                            return;
                        }

                        $record->payment = (float) $record->payment + $amount;
                        $record->due = max(0, (float) $record->total_bill - (float) $record->payment);

                        // Optionally store note if provided
                        if (! empty($data['note'] ?? null)) {
                            $record->note = $data['note'];
                        }

                        $record->save();

                        Payment::create([
                            'customer_id' => $record->customer_id,
                            'date' => $data['date'],
                            'amount' => $amount,
                            'milk_sale_id' => $record->id,
                        ]);

                        Notification::make()
                            ->title('Payment added successfully')
                            ->success()
                            ->send();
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
