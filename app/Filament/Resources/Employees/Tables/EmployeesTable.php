<?php

namespace App\Filament\Resources\Employees\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('address')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('join_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('gender')
                    ->getStateUsing(fn ($record) => ucfirst($record->gender)),
                TextColumn::make('salary')
                    ->numeric()
                    ->sortable()
                    ->summarize(
                        Summarizer::make('salary')
                            ->label('Total Salary')
                            ->using(fn ($query) => $query->sum('salary'))
                            ->money('bdt')
                    ),
                TextColumn::make('status')
                    ->getStateUsing(fn ($record) => ucfirst($record->status))
                    ->badge(),
                // TextColumn::make('tenant_id')
                //     ->numeric()
                //     ->sortable(),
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
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record, $action) {
                        if ($record->salaries()->exists()) {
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
