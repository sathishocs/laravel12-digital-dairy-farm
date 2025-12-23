<?php

namespace App\Filament\Resources\Customers\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\Customer;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(fn () => Customer::query()->withSum('milkSales', 'due'))
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('number')
                    ->searchable(),
                TextColumn::make('milk_sales_sum_due')
                    ->label('Due')
                    ->default(0)
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 2)),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record, $action) {
                        $milkSale = MilkSale::where('customer_id', $record->id)->exists();
                        if ($milkSale) {
                            Notification::make()
                                ->title("You can't delete it ")
                                ->danger()
                                ->send();
                            $action->cancel();
                        }
                    }),
                Action::make('addPayment')
                    ->label('Add Payment')
                    ->form([
                        TextInput::make('amount')
                            ->label('Amount')
                            ->numeric()
                            ->default(fn (Customer $record) => (float) ($record->milk_sales_sum_due ?? 0))
                            ->maxValue(fn (Customer $record) => (float) ($record->milk_sales_sum_due ?? 0))
                            ->required(),

                        DatePicker::make('date')
                            ->default(today())
                            ->native(false)
                            ->required(),
                    ])
                    ->action(function (Customer $record, array $data): void {
                        $totalDue = (float) ($record->milk_sales_sum_due ?? 0);
                        $amount = (float) ($data['amount'] ?? 0);
                        $date = $data['date'];

                        if ($amount <= 0) {
                            Notification::make()
                                ->title('Please enter a valid amount greater than 0')
                                ->danger()
                                ->send();

                            return;
                        }

                        if ($amount > $totalDue) {
                            Notification::make()
                                ->title('Amount exceeds total due')
                                ->danger()
                                ->send();

                            return;
                        }

                        DB::transaction(function () use ($record, $amount, $date): void {
                            $remaining = $amount;
                            $sales = MilkSale::query()
                                ->where('customer_id', $record->id)
                                ->where('due', '>', 0)
                                ->orderBy('date')
                                ->orderBy('id')
                                ->lockForUpdate()
                                ->get();

                            foreach ($sales as $sale) {
                                if ($remaining <= 0) {
                                    break;
                                }

                                $apply = min((float) $sale->due, $remaining);
                                Payment::create([
                                    'customer_id' => $sale->customer_id,
                                    'date' => $date,
                                    'amount' => $apply,
                                    'milk_sale_id' => $sale->id,
                                ]);

                                $sale->payment = (float) $sale->payment + $apply;
                                // Recalculate due against total
                                $sale->due = max(0, (float) $sale->total_bill - (float) $sale->payment);
                                $sale->save();

                                $remaining -= $apply;
                            }
                        });

                        Notification::make()
                            ->title('Payment added successfully')
                            ->success()
                            ->send();
                    })
                    ->authorize('addPayment', Customer::class),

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
