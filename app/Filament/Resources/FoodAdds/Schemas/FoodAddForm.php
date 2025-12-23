<?php

namespace App\Filament\Resources\FoodAdds\Schemas;

use App\Models\Food;
use App\Models\Supplier;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\JsContent;
use Filament\Schemas\Schema;

class FoodAddForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('supplier_id')
                    ->options(Supplier::query()->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->label('Select Supplier'),

                Select::make('food_id')
                    ->required()
                    ->options(function () {
                        return Food::query()
                            ->with('unit:id,name')
                            ->get()
                            ->mapWithKeys(function ($food) {
                                return [
                                    $food->id => $food->name.' ('.($food->unit?->name).')',
                                ];
                            })
                            ->toArray();
                    })
                    ->disabledOn('edit')
                    ->searchable()

                    ->label('Select Feed'),
                TextInput::make('qty')
                    ->required()
                    ->label('Quantity')
                    ->numeric()
                    ->disabledOn('edit')
                    ->afterStateUpdatedJs(<<<'JS'
                    $set('available_qty',$get('qty'));  
                JS),

                Hidden::make('available_qty'),

                TextInput::make('price')
                    ->required()
                    ->placeholder('Per Quantaty')
                    ->numeric()
                    ->prefix('₹  ')
                    ->disabledOn('edit')
                    ->belowContent(JsContent::make(<<<'JS'
                    if($get('qty') && $get('price')){
                        `Total Bill: ${ Number($get('qty')) * Number($get('price'))  }`
                    }
            JS))
                    ->afterStateUpdatedJs(<<<'JS'
                $set('total_bill',Number($get('qty')) * Number($get('price')));  
            JS),

                Hidden::make('total_bill'),

                DatePicker::make('date')
                    ->required()
                    ->native(false)
                    ->default(today()),
                Textarea::make('note')
                    ->columnSpanFull(),
            ]);
    }
}
