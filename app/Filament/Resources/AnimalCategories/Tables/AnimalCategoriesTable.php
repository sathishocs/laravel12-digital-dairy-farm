<?php

namespace App\Filament\Resources\AnimalCategories\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\AnimalCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AnimalCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(AnimalCategory::query()->withCount(['cows' => function ($query) {
                $query->where('status', 1);
            }]))
            ->columns([
                TextColumn::make('name')
                    ->searchable(),

                TextColumn::make('cows_count')
                    ->label('Active Animal Count'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record, $action) {
                        if ($record->cows()->exists()) {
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
