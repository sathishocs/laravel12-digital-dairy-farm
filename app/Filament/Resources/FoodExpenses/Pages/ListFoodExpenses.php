<?php

namespace App\Filament\Resources\FoodExpenses\Pages;

use App\Filament\Resources\FoodExpenses\FoodExpenseResource;
use App\Models\Cow;
use App\Models\Food;
use App\Models\FoodExpense;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\DB;

class ListFoodExpenses extends ListRecords
{
    protected static string $resource = FoodExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
            Action::make('mixFeed')
                ->label('New Feed Expense')
                ->modalHeading('Create Feed Expense')
                ->icon('heroicon-o-beaker')
                ->form([
                    Section::make([
                        Select::make('food_id')
                            ->required()
                            ->options(Food::query()->pluck('name', 'id'))
                            ->searchable()
                            ->label('Feed Name')
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $availableStock = \App\Models\FoodExpense::getAvailableStock($state);
                                    $set('available_stock', $availableStock);
                                } else {
                                    $set('available_stock', 0);
                                }
                            }),
                        TextInput::make('available_stock')
                            ->label('Available Stock')
                            ->disabled()
                            ->dehydrated(false)
                            ->numeric(),
                        TextInput::make('qty')
                            ->required()
                            ->disabledOn('edit')
                            ->label('Quantity')
                            ->numeric()
                            ->minValue(0.001)
                            ->rules([
                                function ($get) {
                                    return function (string $attribute, $value, \Closure $fail) use ($get) {
                                        $foodId = $get('food_id');
                                        $availableStock = $get('available_stock') ?? 0;

                                        if ($foodId && $value && $value > $availableStock) {
                                            $fail("Cannot consume {$value}. Only {$availableStock} available in stock.");
                                        }
                                    };
                                },
                            ]),
                        DatePicker::make('date')
                            ->required()
                            ->default(today()),
                        Select::make('cow_id')
                            ->searchable()
                            ->label('Animal Name')
                            ->options(Cow::query()->where('status',1)->pluck('name', 'id'))
                            ->visible(auth()->user()->can('DetailsTracking:Cow'))
                            ->multiple()
                            ->columnSpanFull()
                            ->maxItems(300)
                            ,

                        Textarea::make('note')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ,

                ])
                ->action(function (array $data, $action): void {
                    $cowIds = $data['cow_id'] ?? [];
                    $totalCount = count($cowIds);
                    
                    if($totalCount > 300){
                        Notification::make()
                            ->title('You can allocate feed expense to a maximum of 300 animals at a time')
                            ->danger()
                            ->send();
                        $action->halt();
                    }

                    if($totalCount == 0){
                        FoodExpense::create([
                            'food_id' => $data['food_id'],
                            'qty' => $data['qty'],
                            'date' => $data['date'],
                            'note' => $data['note'],
                        ]);
                    }else{
                        $qty = $data['qty'] / $totalCount;

                        foreach($cowIds as $cow_id){
                            FoodExpense::create([
                                'food_id' => $data['food_id'],
                                'qty' => $qty,
                                'date' => $data['date'],
                                'note' => $data['note'],
                                'cow_id' => $cow_id,
                            ]);
                        }
                    }
                })
                ->authorize('create', FoodExpense::class)
                ->successNotificationTitle('Feed Expense created'),
                
        ];
    }
}
