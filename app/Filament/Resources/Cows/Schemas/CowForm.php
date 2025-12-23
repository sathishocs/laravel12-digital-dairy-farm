<?php

namespace App\Filament\Resources\Cows\Schemas;

use App\Models\AnimalCategory;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CowForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Group::make()->schema([
                    Section::make()->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Animal Name')
                                ->required()
                                ->placeholder('Enter animal name')
                                ->autocomplete(false),

                            TextInput::make('tag_number')
                                ->label('Tag Number')
                                ->required()
                                ->placeholder('Enter tag number')
                                ->autocomplete(false),
                            Select::make('animal_category_id')
                                ->searchable()
                                ->label('Type')
                                ->required()
                                ->options(AnimalCategory::query()->pluck('name', 'id')),

                            Select::make('gender')
                                ->label('Gender')
                                ->required()
                                ->options([
                                    'male' => 'Male',
                                    'female' => 'Female',
                                ])
                                ->placeholder('Select gender'),

                            TextInput::make('breed')
                                ->label('Breed')
                                ->required()
                                ->placeholder('Enter breed')
                                ->autocomplete(false),

                            DatePicker::make('birth_date')
                                ->label('Birth Date')
                                ->required()
                                ->native(false)
                                ->placeholder('Select birth date'),

                            // TextInput::make('weight')
                            //     ->label('Weight (kg)')
                            //     ->numeric()
                            //     ->placeholder('Enter weight in kg'),

                            TextInput::make('color')
                                ->label('Color')
                                ->placeholder('Enter color')
                                ->autocomplete(false),

                            // TextInput::make('health_status')
                            //     ->label('Health Status')
                            //     ->default('healthy')
                            //     ->placeholder('Enter health status')
                            //     ->autocomplete(false),

                            // TextInput::make('milk_production')
                            //     ->label('Milk Production (liters)')
                            //     ->numeric()
                            //     ->default(0)
                            //     ->placeholder('Enter milk production in liters'),

                            // DatePicker::make('last_milking_date')
                            //     ->label('Last Milking Date')
                            //     ->placeholder('Select last milking date'),

                            // DatePicker::make('last_health_check')
                            //     ->label('Last Health Check')
                            //     ->native(false)
                            //     ->placeholder('Select last health check date'),

                            // TextInput::make('previous_weight')
                            //     ->label('Previous Weight (kg)')
                            //     ->numeric()
                            //     ->required()
                            //     ->placeholder('Enter weight in kg'),

                            DatePicker::make('start_date')
                                ->label('Start Date')
                                ->native(false)
                                ->required()
                                ->placeholder('Select Start Date'),

                            TextInput::make('current_weight')
                                ->label('Initial Weight (kg)')
                                ->numeric()
                                ->required()
                                ->hiddenOn('edit')
                                ->placeholder('Enter weight in kg')
                                ->afterStateUpdatedJs(<<<'JS'
                                    $set('feed_percentage_to_kg', (Number($get('current_weight') / 100) * Number($get('feed_percentage') )))
                                JS),

                            TextInput::make('feed_percentage')
                                ->label('Daily Feed Percentage (%)')
                                ->numeric()
                                ->required()
                                ->placeholder('Enter feed percentage')
                                ->minValue(0.01)
                                ->maxValue(100)
                                ->afterStateUpdatedJs(<<<'JS'
                                    $set('feed_percentage_to_kg', (Number($get('current_weight') / 100) * Number($get('feed_percentage') )))
                                JS),

                            Hidden::make('feed_percentage_to_kg'),

                            Select::make('status')
                                ->options([
                                    '1' => 'Active',
                                    '0' => 'Inactive',
                                ])
                                ->required()
                                ->default('1')
                                ->label('Status')
                                ->selectablePlaceholder(false),
                        ]),

                        Textarea::make('description')
                            ->label('Description')
                            ->placeholder('Enter description')
                            ->columnSpanFull(),
                    ])->columns(1),
                ])->columnSpan(2),

                Group::make()->schema([
                    Section::make('Animal Image')->schema([
                        FileUpload::make('cow_image')
                            ->label('Animal Image')
                            ->image()
                            ->maxSize(4096) // 4 MB
                            ->directory('cow-images')
                            ->imageEditor()
                            ->columnSpanFull()
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeTargetWidth('200')
                            ->imageResizeTargetHeight('200'),
                    ]),
                ])->columnSpan(1),

                Section::make('')->schema([

                    Repeater::make('breedingrecords')
                        ->relationship()
                        ->label('Breeding Information')
                        ->schema([
                            DatePicker::make('breeding_date')
                                ->required()
                                ->default(now())
                                ->reactive()
                                ->native(false)
                                ->afterStateUpdated(function ($state, $set) {
                                    if ($state) {
                                        $expectedDate = Carbon::parse($state)->addDays(283);
                                        $set('expected_calving_date', $expectedDate->format('Y-m-d'));
                                    }
                                })
                                ->label('Breeding Date'),
                            Select::make('breeding_method')
                                ->required()
                                ->options([
                                    'AI' => 'Artificial Insemination',
                                    'Natural' => 'Natural Breeding',
                                    'ET' => 'Embryo Transfer',
                                ])
                                ->label('Breeding Method'),
                            TextInput::make('semen_source')
                                ->label('Bull Name/Semen Source'),

                            DatePicker::make('expected_calving_date')
                                ->required()
                                ->native(false)
                                ->placeholder('Select expected calving date')
                                ->label('Expected Calving Date'),

                            DatePicker::make('actual_calving_date')
                                ->native(false)
                                ->placeholder('Select actual calving date')
                                ->label('Actual Calving Date (if known)'),

                            Select::make('breeding_status')
                                ->required()
                                ->options([
                                    'not_calved' => 'Not Calved',
                                    'calved' => 'Successfully Calved',

                                ])
                                ->default('not_calved'),
                            Textarea::make('note')
                                ->columnSpanFull(),

                        ])
                        ->defaultItems(0)
                        ->columns(2),

                ])->columnSpanFull(),

            ])->columns(3);
    }
}
