<?php

namespace App\Filament\Resources\IncomeCategories\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\IncomeCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IncomeCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(IncomeCategory::query()->withSum('incomes', 'amount'))
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('incomes_sum_amount')
                    ->label('Income')
                    ->summarize(
                        Summarizer::make('amount')
                            ->label('Total Income')
                            ->using(fn ($query) => number_format($query->sum('incomes_sum_amount'), 2))
                            ->money('bdt')
                    ),
                //
                // incomes

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record, $action) {
                        if ($record->incomes()->exists()) {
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
