<?php

namespace App\Filament\Resources\FoodExpenses\Schemas;

use App\Models\Cow;
use App\Models\Food;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FoodExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Select::make('food_id')
                //     ->required()
                //     ->options(Food::query()->pluck('name', 'id'))
                //     ->searchable()
                //     ->label('Feed Name')
                //     ->live()
                //     ->afterStateUpdated(function ($state, $set) {
                //         if ($state) {
                //             $availableStock = \App\Models\FoodExpense::getAvailableStock($state);
                //             $set('available_stock', $availableStock);
                //         } else {
                //             $set('available_stock', 0);
                //         }
                //     }),
                // TextInput::make('available_stock')
                //     ->label('Available Stock')
                //     ->disabled()
                //     ->dehydrated(false)
                //     ->numeric(),
                // TextInput::make('qty')
                //     ->required()
                //     ->disabledOn('edit')
                //     ->label('Quantity')
                //     ->numeric()
                //     // ->live()
                //     ->rules([
                //         function ($get) {
                //             return function (string $attribute, $value, \Closure $fail) use ($get) {
                //                 $foodId = $get('food_id');
                //                 $availableStock = $get('available_stock') ?? 0;

                //                 if ($foodId && $value && $value > $availableStock) {
                //                     $fail("Cannot consume {$value}. Only {$availableStock} available in stock.");
                //                 }
                //             };
                //         },
                //     ]),
                // DatePicker::make('date')
                //     ->required()
                //     ->default(today()),
                // Select::make('cow_id')
                //     ->searchable()
                //     ->label('Animal Name')
                //     ->options(Cow::query()->pluck('name', 'id'))
                //     ->visible(auth()->user()->can('DetailsTracking:Cow')),

                // Textarea::make('note')
                //     ->columnSpanFull(),
            ]);
    }
}
