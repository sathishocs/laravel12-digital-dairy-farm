<?php

namespace App\Filament\Resources\ExpenseCategories\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExpenseCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->withSum('expenses', 'amount');
            })
            ->columns([
                TextColumn::make('name')
                    ->searchable(),

                TextColumn::make('expenses_sum_amount')
                    ->label('Expense')
                    ->summarize(
                        Summarizer::make('expenses_sum_amount')
                            ->label('Total Expense')
                            ->using(fn ($query) => $query->sum('expenses_sum_amount'))
                            ->money('bdt')
                    )
                    ->numeric(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record) {
                        if ($record->expenses()->exists()) {
                            Notification::make()
                                ->title('Cannot delete expense category')
                                ->body('This category has related expenses. Delete them first.')
                                ->danger()
                                ->send();
                            throw new Halt;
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
