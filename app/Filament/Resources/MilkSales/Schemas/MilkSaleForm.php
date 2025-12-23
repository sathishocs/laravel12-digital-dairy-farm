<?php

namespace App\Filament\Resources\MilkSales\Schemas;

use App\Models\Customer;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\JsContent;
use Filament\Schemas\Schema;

class MilkSaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('customer_id')
                    ->required()
                    ->searchable()
                    ->label('Select Customer')
                    ->columnSpanFull()
                    ->options(Customer::query()->pluck('name', 'id')),
                DatePicker::make('date')
                    ->default(today())
                    ->columnSpanFull()
                    ->native(false)
                    ->required(),
                TextInput::make('qty')
                    ->required()
                    ->placeholder('In Liter')
                    ->label('Quantity (Liter) ')
                    ->columnSpanFull()
                    ->afterStateUpdatedJs(<<<'JS'
                    $set('price',null)  
                    $set('payment',null)  
                    $set('due',null)  
                JS)
                    ->numeric(),

                TextInput::make('price')
                    ->required()
                    ->placeholder('Per Litter')
                    ->numeric()
                    ->columnSpanFull()
                    ->belowContent(JsContent::make(<<<'JS'
                        if($get('qty') && $get('price')){
                            `Total Bill: ${ Number($get('qty')) * Number($get('price'))  }`
                        }
                JS))
                    ->afterStateUpdatedJs(<<<'JS'
                $set('payment',null);  
                $set('due',null);  
                $set('total_bill', Number($get('qty')) * Number($get('price')) );
            JS)
                    ->prefix('₹  '),

                Hidden::make('total_bill'),

                TextInput::make('payment')
                    ->required()
                    ->columnSpanFull()
                    ->afterStateUpdatedJs(<<<'JS'
                       $set('due', (Number($get('qty')) * Number($get('price'))) -  $get('payment'))
                    JS)
                    ->numeric(),
                TextInput::make('due')
                    ->required()
                    ->readOnly()
                    ->columnSpanFull()
                    ->numeric(),

                Textarea::make('note')
                    ->columnSpanFull(),
            ]);
    }
}
