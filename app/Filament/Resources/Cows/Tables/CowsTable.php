<?php

namespace App\Filament\Resources\Cows\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Models\AnimalCategory;
use App\Models\Cow;
use App\Models\Food;
use App\Models\FoodAdd;
use App\Models\FoodExpense;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\JsContent;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CowsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(Cow::query()->with(['breedingrecord' => function ($query) {
                $query->where('breeding_status', 'not_calved');
            }]))
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tag_number')
                    ->label('Tag Number')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('breed')
                    ->label('Breed')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('gender')
                    ->label('Gender')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('current_weight')
                    ->label('Weight')
                    ->searchable()
                    ->numeric(2)
                    ->sortable()
                    ->summarize(
                        Summarizer::make('current_weight')
                            ->label('Total Weight (KG) ')
                            ->using(fn ($query) => number_format($query->sum('current_weight'), 2))
                    ),

                TextColumn::make('feed_percentage')
                    ->label('Daily Feed')
                    ->getStateUsing(function ($record) {
                        return $record->feed_percentage.'% ('.$record->feed_percentage_to_kg.'KG)';
                    })
                    ->summarize(
                        Summarizer::make('feed')
                            ->label('Total Daily Feed (KG) ')
                            ->using(fn ($query) => number_format($query->sum('feed_percentage_to_kg'), 2))
                    ),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => (int) $state === 1 ? 'Active' : 'Inactive')
                    ->color(fn ($state) => (int) $state === 1 ? 'success' : 'danger'),

                TextColumn::make('breedingrecord.expected_calving_date')
                    ->label('Expected Calving Date')
                    ->formatStateUsing(function ($state) {
                        if (! $state) {
                            return 'Not set';
                        }

                        $calvingDate = \Carbon\Carbon::parse($state);
                        $daysDiff = today()->diffInDays($calvingDate, false);

                        if ($daysDiff > 0) {
                            return "In {$daysDiff} days";
                        } elseif ($daysDiff < 0) {
                            return abs($daysDiff).' days overdue';
                        } else {
                            return 'Today';
                        }
                    }),

                TextColumn::make('birth_date')
                    ->label('Age')
                    ->getStateUsing(function ($record) {
                        if (! $record->birth_date) {
                            return 'N/A';
                        }

                        $birthDate = \Carbon\Carbon::parse($record->birth_date);
                        $diff = $birthDate->diff(now());

                        return $diff->format('%y years %m months %d days');
                    }),
                    

                ImageColumn::make('cow_image')
                    ->label('Image')
                    ->circular(),
                // TextColumn::make('updated_at')
                //     ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                SelectFilter::make('animal_category_id')
                    ->options(AnimalCategory::query()->pluck('name', 'id'))
                    ->searchable()
                    ->label('Animal Category'),

                SelectFilter::make('status')
                    ->options([
                        '0' => 'Inactive',
                        '1' => 'Active',
                    ])
                    ->searchable()
                    ->label('Status'),

                SelectFilter::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                    ])
                    ->searchable()
                    ->label('Gender'),

            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),

                    DeleteAction::make()
                        ->before(function ($record, $action) {

                            $foodExpense = $record->foodexpenses()->exists();

                            if ($foodExpense) {
                                Notification::make()
                                    ->title("You can't delete it ")
                                    ->danger()
                                    ->send();
                                $action->cancel();
                            }
                        }),

                ])->dropdown(true)
                    ->label('Actions')
                    ->button()
                    ->size('sm')
                    ->icon('heroicon-s-cog'),

                // Action::make('Seet Daily Feed')
                //     ->icon('heroicon-o-cake')
                //     ->button()
                //     ->color(Color::Blue)
                //     ->schema([
                //         Section::make([
                //             Placeholder::make('current_weight')
                //                 ->label("This Animal's Current Weight")
                //                 ->content(fn ($record) => $record->current_weight ? $record->current_weight.' kg' : 'Not set'),

                //             Hidden::make('current_weight')
                //                 ->default(fn ($record) => $record->current_weight),

                //             TextInput::make('set_feed_percentage')
                //                 ->numeric()
                //                 ->label('Set Feed Percentage (Per day)')
                //                 ->placeholder('e.g. 20')
                //                 ->minValue(1)
                //                 ->default(fn ($record) => $record?->feed_percentage)
                //                 ->required()
                //                 ->belowContent(JsContent::make(<<<'JS'
                //                         if($get('set_feed_percentage')){
                //                             'Each Day Feed Need: '+ (((Number($get('current_weight')) / 100) * Number($get('set_feed_percentage'))).toFixed(2))  + ' KG'
                //                         }
                //                     JS)),
                //         ]),

                //         Section::make([

                //             Repeater::make('cowfoods')
                //                 ->label('Feed Items')
                //                 ->default(fn ($record) => $record?->cowfoods
                //                     ? $record->cowfoods
                //                         ->map(fn ($item) => [
                //                             'food_id' => $item->food_id,
                //                             'qty' => $item->qty,
                //                         ])->toArray()
                //                     : [])
                //                 ->schema([
                //                     Select::make('food_id')
                //                         ->label('Select Feed')
                //                         ->searchable()
                //                         ->options(function () {
                //                             return Food::query()
                //                                 ->with('unit:id,name')
                //                                 ->get()
                //                                 ->mapWithKeys(function ($food) {
                //                                     return [
                //                                         $food->id => $food->name.' ('.($food->unit->name).')',
                //                                     ];
                //                                 })
                //                                 ->toArray();
                //                         })
                //                         ->required(),

                //                     TextInput::make('qty')
                //                         ->label('Quantity')
                //                         ->numeric()
                //                         ->required(),

                //                 ])
                //                 ->minItems(1)
                //                 ->columns(2),

                //         ]),

                //     ])
                //     ->action(function (Cow $record, array $data, $action) {

                //         $feedids = collect($data['cowfoods'])->pluck('food_id');

                //         if ($feedids->count() !== $feedids->unique()->count()) {

                //             Notification::make()
                //                 ->title('No duplicate feed allowed')
                //                 ->danger()
                //                 ->send();

                //             $action->halt();
                //         }

                //         $record->update([
                //             'feed_percentage' => $data['set_feed_percentage'],
                //         ]);

                //         // Reset existing items then insert the new ones from the repeater
                //         $record->cowfoods()->delete();
                //         if (! empty($data['cowfoods'])) {
                //             $items = collect($data['cowfoods'])
                //                 ->map(function ($row) {
                //                     return [
                //                         'food_id' => $row['food_id'] ?? null,
                //                         'qty' => $row['qty'] ?? null,
                //                     ];
                //                 })
                //                 ->filter(fn ($row) => ! is_null($row['food_id']) && ! is_null($row['qty']))
                //                 ->values()
                //                 ->all();

                //             if (! empty($items)) {
                //                 $record->cowfoods()->createMany($items);
                //             }
                //         }

                //         Notification::make()
                //             ->title('Feed Set succfully!')
                //             ->success()
                //             ->send();
                //     }),

                // Action::make('Release Feed')
                //     ->icon('heroicon-o-arrow-up-tray')
                //     ->button()
                //     ->size('sm')
                //     ->color(Color::Green)
                //     ->form([
                //         Section::make([
                //             Placeholder::make('cow_name')
                //                 ->label('Animal Name')
                //                 ->content(fn ($record) => $record->name),

                //             Placeholder::make('feed')
                //                 ->label('Feed Items')
                //                 ->content(fn ($record) => $record->cowfoods()->count()),

                //             DatePicker::make('release_date')
                //                 ->label('Release Date')
                //                 ->default(today())
                //                 ->native(false)
                //                 ->required(),
                //         ]),
                //     ])
                //     ->modalHeading('Release Feed')
                //     ->modalDescription(fn (Cow $record) => "Release feed for {$record->name}")
                //     ->modalSubmitActionLabel('Release Feed')
                //     ->modalCancelActionLabel('Cancel')
                //     ->action(function (Cow $record, array $data) {

                //         // dd($data['release_date']);

                //         if ($record->cowfoods()->count() <= 0) {
                //             Notification::make()
                //                 ->title("You haven't assigned any product to this animal.")
                //                 ->danger()
                //                 ->send();

                //             return;
                //         }
                //         // dd($record->cowfoods);

                //         foreach ($record->cowfoods as $cowfood) {
                //             $stockInFood = FoodAdd::where('food_id', $cowfood->food_id)->sum('available_qty');
                //             if ($stockInFood < $cowfood->qty) {
                //                 Notification::make()
                //                     ->title("You don't have enough stock in this feed.")
                //                     ->danger()
                //                     ->send();

                //                 return;

                //             }
                //         }

                //         foreach ($record->cowfoods as $cowfood) {
                //             FoodExpense::create([
                //                 'food_id' => $cowfood->food_id,
                //                 'cow_id' => $cowfood->cow_id,
                //                 'qty' => $cowfood->qty,
                //                 'date' => $data['release_date'],
                //             ]);
                //         }

                //         // Add your release feed logic here
                //         // You can process $data['feed_items'] array

                //         Notification::make()
                //             ->title('Feed Released Successfully!')
                //             ->success()
                //             ->send();
                //     }),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                    FilamentExportBulkAction::make('export')
                        ->defaultFormat('pdf')
                        ->label('Print')
                        ->disableTableColumns()
                        ->withColumns([
                            TextColumn::make('name')
                                ->label('Name')
                                ->searchable()
                                ->sortable(),

                            TextColumn::make('tag_number')
                                ->label('Tag Number')
                                ->searchable()
                                ->sortable(),

                            TextColumn::make('breed')
                                ->label('Breed')
                                ->searchable()
                                ->sortable(),

                            TextColumn::make('gender')
                                ->label('Gender')
                                ->formatStateUsing(fn ($state) => ucfirst($state))
                                ->searchable()
                                ->sortable(),

                            TextColumn::make('current_weight')
                                ->label('Weight')
                                ->searchable()
                                ->numeric(2)
                                ->sortable(),

                            TextColumn::make('feed_percentage')
                                ->label('Daily Feed')
                                ->getStateUsing(function ($record) {
                                    return $record->feed_percentage.'% ('.$record->feed_percentage_to_kg.'KG)';
                                }),

                            TextColumn::make('status')
                                ->label('Status')
                                ->badge()
                                ->formatStateUsing(fn ($state) => (int) $state === 1 ? 'Active' : 'Inactive')
                                ->color(fn ($state) => (int) $state === 1 ? 'success' : 'danger'),

                            TextColumn::make('breedingrecord.expected_calving_date')
                                ->label('Expected Calving Date')
                                ->formatStateUsing(function ($state) {
                                    if (! $state) {
                                        return 'Not set';
                                    }

                                    $calvingDate = \Carbon\Carbon::parse($state);
                                    $daysDiff = today()->diffInDays($calvingDate, false);

                                    if ($daysDiff > 0) {
                                        return "In {$daysDiff} days";
                                    } elseif ($daysDiff < 0) {
                                        return abs($daysDiff).' days overdue';
                                    } else {
                                        return 'Today';
                                    }
                                }),
                        ])
                        ->directDownload(),
                ]),
            ]);
    }
}
