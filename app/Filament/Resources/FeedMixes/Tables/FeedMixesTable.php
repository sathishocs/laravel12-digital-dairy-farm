<?php

namespace App\Filament\Resources\FeedMixes\Tables;

use App\Models\AnimalCategory;
use App\Models\Cow;
use App\Models\FeedMix;
use App\Models\FeedMixItem;
use App\Models\Food;
use App\Models\FoodExpense;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class FeedMixesTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('date')
                    ->label('Feeding Date')
                    ->date(),
                TextColumn::make('feed_qty')
                    ->label('Quantity')
                    ->getStateUsing(function ($record) {
                        return $record->feed_qty.' KG';
                    }),

                TextColumn::make('gender')
                    ->label('Gender')
                    ->getStateUsing(function ($record) {
                        return ucfirst($record->gender);
                    })
                    ->default('All'),

                TextColumn::make('feedmixitems')
                    ->label('Ingredients')
                    ->state(function ($record) {
                        $quantity = $record->feed_qty;

                        $items = $record->feedmixitems;

                        if (is_string($items)) {
                            $decoded = json_decode($items, true);
                            if (json_last_error() === JSON_ERROR_NONE) {
                                $items = $decoded;
                            }
                        }

                        if (empty($items)) {
                            return null;
                        }

                        $normalized = collect($items)
                            ->map(function ($item) use ($quantity) {
                                $name = null;
                                $percentage = null;

                                if (is_array($item)) {
                                    $name = $item['food_name'] ?? ($item['food']['name'] ?? null);
                                    $percentage = $item['percentage'] ?? null;
                                } else {
                                    $name = $item->food_name ?? optional($item->food)->name;
                                    $percentage = $item->percentage ?? null;
                                }

                                if ($name === null && $percentage === null) {
                                    return null;
                                }

                                $nameStr = $name !== null ? htmlspecialchars((string) $name, ENT_QUOTES, 'UTF-8') : 'Unknown';
                                $pctStr = $percentage !== null
                                    ? htmlspecialchars((string) rtrim(rtrim(number_format((float) $percentage, 2, '.', ''), '0'), '.'), ENT_QUOTES, 'UTF-8').'%'
                                    : '';

                                return trim($nameStr.($pctStr !== '' ? ' - '.$pctStr : '')).' ('.number_format(($quantity / 100) * $percentage, 2).')';
                            })
                            ->filter()
                            ->values();

                        if ($normalized->isEmpty()) {
                            return null;
                        }

                        $listItems = $normalized->map(fn ($line) => '<li>'.$line.'</li>')->implode('');

                        return '<ol class="list-decimal list-inside space-y-0.5">'.$listItems.'</ol>';
                    })
                    ->html(),
            ])
            ->filters([
                Filter::make('date_range')
                    ->form([
                        DatePicker::make('from')
                            ->native(false)
                            ->placeholder('Start date')
                            ->label('Start date'),
                        DatePicker::make('until')
                            ->native(false)
                            ->placeholder('End date')
                            ->label('End date'),
                    ])
                    ->columns(2)
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when($data['from'] ?? null, function (Builder $q, $date) {
                                $q->whereDate('date', '>=', $date);
                            })
                            ->when($data['until'] ?? null, function (Builder $q, $date) {
                                $q->whereDate('date', '<=', $date);
                            });
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
            ->recordActions([
                // EditAction::make(),

                Action::make('reusedFeedMix')
                    ->label('Reuse feeds')
                    ->icon('heroicon-o-arrow-path')
                    ->modalHeading('Feed mix')
                    ->form([
                        Section::make([
                            \Filament\Forms\Components\TextInput::make('name')
                                ->label('Name')
                                ->autocomplete(false)
                                ->placeholder('e.g. Feed Mix for Sep 1-30, 2025')
                                ->required(),

                            \Filament\Forms\Components\DatePicker::make('date')
                                ->label('Feeding Date')
                                ->native(false)
                                ->default(today())
                                ->required(),

                            \Filament\Forms\Components\Select::make('animal_category_id')
                                ->label('Animal category')
                                ->searchable()
                                ->options(AnimalCategory::query()->pluck('name', 'id'))
                                ->afterStateUpdated(function ($state, $set, $get) {

                                    if ($state) {

                                        $gender = $get('gender');

                                        $anumalFeed = Cow::query()->where('animal_category_id', $state)
                                            ->when($gender == 'male' || $gender == 'female', function ($query) use ($gender) {
                                                $query->where('gender', $gender);
                                            })
                                            ->sum('feed_percentage_to_kg');

                                        $set('total_feed_nedd_per_day', number_format($anumalFeed, 2));

                                    } else {
                                        $set('total_feed_nedd_per_day', 0);
                                    }

                                })
                                ->live()
                                ->required(),

                            \Filament\Forms\Components\Select::make('gender')
                                ->label('Select Gender')
                                ->searchable()
                                ->options([
                                    'all' => 'All',
                                    'male' => 'Male',
                                    'female' => 'Female',
                                ])
                                ->afterStateUpdated(function ($state, $set, $get) {

                                    if ($state) {
                                        $gender = $state;
                                        $animal_category = $get('animal_category_id');

                                        $anumalFeed = Cow::query()->where('animal_category_id', $animal_category)
                                            ->when($gender == 'male' || $gender == 'female', function ($query) use ($gender) {
                                                $query->where('gender', $gender);
                                            })
                                            ->sum('feed_percentage_to_kg');

                                        $set('total_feed_nedd_per_day', number_format($anumalFeed, 2));

                                    }
                                })
                                ->live()
                                ->default('all'),

                            TextInput::make('total_feed_nedd_per_day')
                                ->readOnly()
                                ->label('Total feed needed per day (KG)')
                                ->columnSpanFull()
                                ->disabled(),

                            \Filament\Forms\Components\TextInput::make('feed_qty')
                                ->label('Feed Requirement (KG)')
                                ->required()
                                ->numeric()
                                ->columnSpanFull()
                                ->placeholder('e.g. 200'),
                        ])
                            ->columns(2),
                        Repeater::make('feedmixitems')
                            ->label('Feeds')
                            ->schema([
                                Select::make('food_id')
                                    ->options(Food::query()->pluck('name', 'id'))
                                    ->label('Select Feed')
                                    ->searchable()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, $set) {
                                        $name = null;
                                        if ($state) {
                                            $food = Food::query()->select('name')->find($state);
                                            $name = $food?->name;
                                        }
                                        $set('food_name', $name);

                                    })
                                    ->belowContent(function ($state) {
                                        if ($state) {
                                            $food = Food::query()->withSum('foodAdds', 'available_qty')->find($state)->load('unit');
                                            $stock = $food?->food_adds_sum_available_qty ?? 0;

                                            return 'Available Stock: '.number_format($stock, 2).' '.$food->unit->name;
                                        }

                                    }),
                                TextInput::make('percentage')
                                    ->label('Feed Percentage (%)')
                                    ->numeric()
                                    ->maxValue(100)
                                    ->minValue(0.001)
                                    ->placeholder('e.g. 20')
                                    ->required(),

                                Hidden::make('food_name')
                                    ->dehydrated(),

                            ])
                            ->addActionLabel('Add More Feed')
                            ->columns(2)
                            ->minItems(1),
                    ])
                    ->fillForm(function ($record): array {
                        $items = [];

                        try {
                            $itemsCollection = $record->feedmixitems;

                            if ($itemsCollection->count() > 0) {

                                $items = $itemsCollection->map(function ($itm) {

                                    return [
                                        'food_id' => $itm->food_id,
                                        'percentage' => (float) $itm->percentage,
                                        'food_name' => $itm->food_name,
                                    ];
                                })->toArray();
                            }
                        } catch (\Throwable $th) {
                            // Ignore relation errors; fallback to casted json if exists
                        }

                        if (empty($items)) {
                            $raw = $record->feedmixitems;
                            if (is_string($raw)) {
                                $decoded = json_decode($raw, true);
                                if (json_last_error() === JSON_ERROR_NONE) {
                                    $raw = $decoded;
                                }
                            }
                            if (is_array($raw)) {
                                $items = collect($raw)->map(function ($itm) {
                                    return [
                                        'food_id' => $itm['food_id'] ?? null,
                                        'percentage' => isset($itm['percentage']) ? (float) $itm['percentage'] : null,
                                        'food_name' => $itm['food_name'] ?? ($itm['food']['name'] ?? null),
                                    ];
                                })->filter(fn ($x) => $x['food_id'] !== null && $x['percentage'] !== null)->values()->toArray();
                            }
                        }
                        $gender = $record->gender;

                        $total_feed_nedd_per_day = Cow::query()->where('animal_category_id', $record->animal_category_id)
                            ->when($gender == 'male' || $gender == 'female', function ($query) use ($gender) {
                                $query->where('gender', $gender);
                            })
                            ->sum('feed_percentage_to_kg');

                        return [
                            'name' => $record->name,
                            'date' => today(),
                            'animal_category_id' => $record->animal_category_id,
                            'gender' => $record->gender,
                            'total_feed_nedd_per_day' => number_format($total_feed_nedd_per_day, 2),
                            'feed_qty' => $record->feed_qty,
                            'feedmixitems' => $items,
                        ];
                    })
                    ->action(function (array $data, $action): void {
                        $feedids = collect($data['feedmixitems'])->pluck('food_id');
                        $sumTotalPercentage = collect($data['feedmixitems'])->sum('percentage');

                        if ($feedids->count() !== $feedids->unique()->count()) {
                            Notification::make()
                                ->title('No duplicate feed allowed')
                                ->danger()
                                ->send();

                            $action->halt();
                        }

                        if ($sumTotalPercentage != 100) {
                            Notification::make()
                                ->title('The feed percentage must be set to 100%, but you set it to '.$sumTotalPercentage.' %.')
                                ->danger()
                                ->send();

                            $action->halt();
                        }

                        $gender = $data['gender'];

                        $animalCategoryCount = Cow::where('animal_category_id', $data['animal_category_id'])
                            ->when($gender == 'male' || $gender == 'female', function ($query) use ($gender) {
                                $query->where('gender', $gender);
                            })
                            ->where('status', 1)
                            ->count();

                        if ($animalCategoryCount == 0) {
                            Notification::make()
                                ->title('There are no animals in your selected animal category.')
                                ->danger()
                                ->send();

                            $action->halt();
                        }

                        $feed_qty = $data['feed_qty'];

                        $foodIds = collect($data['feedmixitems'])->pluck('food_id');

                        $foods = Food::query()->withSum('foodAdds', 'available_qty')->whereIn('id', $foodIds)->get();

                        $allfeedDatas = [];

                        foreach ($data['feedmixitems'] as $feedmixitem) {
                            $getFood = collect($foods)->where('id', $feedmixitem['food_id'])->first();
                            $needFeed = ($feed_qty / 100) * $feedmixitem['percentage'];
                            $allfeedDatas[] = [
                                'feed_id' => $getFood->id,
                                'feed_need' => $needFeed,
                            ];
                            if ($getFood->food_adds_sum_available_qty < $needFeed) {
                                Notification::make()
                                    ->title($getFood->name.' Does not have enough stock')
                                    ->danger()
                                    ->send();

                                $action->halt();
                            }
                        }

                        $detailsTracking = Gate::allows('DetailsTracking:Cow');
                        if ($detailsTracking) {
                            $animals = Cow::where('animal_category_id', $data['animal_category_id'])
                                ->when($gender == 'male' || $gender == 'female', function ($query) use ($gender) {
                                    $query->where('gender', $gender);
                                })
                                ->where('status', 1)
                                ->select('id')
                                ->get();
                        }

                        $data['name'] = isset($data['name']) ? trim($data['name']) : null;
                        if (isset($data['date'])) {
                            $data['date'] = Carbon::parse($data['date'])->toDateString();
                        }

                        DB::beginTransaction();
                        try {
                            $feedMix = FeedMix::create($data);

                            foreach ($allfeedDatas as $allfeedData) {
                                if ($detailsTracking) {
                                    $qty = $allfeedData['feed_need'] / $animalCategoryCount;
                                    foreach ($animals as $animal) {
                                        FoodExpense::create([
                                            'food_id' => $allfeedData['feed_id'],
                                            'qty' => $qty,
                                            'date' => $data['date'],
                                            'cow_id' => $animal->id,
                                            'feed_mix_id' => $feedMix->id,
                                        ]);
                                    }
                                } else {
                                    $qty = $allfeedData['feed_need'];
                                    FoodExpense::create([
                                        'food_id' => $allfeedData['feed_id'],
                                        'qty' => $qty,
                                        'date' => $data['date'],
                                        'feed_mix_id' => $feedMix->id,
                                    ]);
                                }
                            }

                            foreach ($data['feedmixitems'] as $feedmixitem) {
                                FeedMixItem::create([
                                    'food_id' => $feedmixitem['food_id'],
                                    'percentage' => $feedmixitem['percentage'],
                                    'feed_mix_id' => $feedMix->id,
                                ]);
                            }

                            DB::commit();
                        } catch (\Throwable $th) {
                            DB::rollBack();
                        }
                    }),

                DeleteAction::make()
                    ->before(function ($record, $action) {
                        if ($record->foodexpenses()->exists()) {
                            Notification::make()
                                ->title('Delete first feed expenses')
                                ->danger()
                                ->send();

                            $action->cancel();
                        }
                    }),

            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     // DeleteBulkAction::make(),

                // ]),
            ]);
    }
}
