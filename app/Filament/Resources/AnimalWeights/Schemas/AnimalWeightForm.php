<?php

namespace App\Filament\Resources\AnimalWeights\Schemas;

use App\Models\Cow;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AnimalWeightForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cow_id')
                    ->options(Cow::query()->where('status', 1)->pluck('name', 'id'))
                    ->label('Select Animal')
                    ->searchable()
                    ->required(),
                TextInput::make('weight')
                    ->label('Animal Weight (KG)')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->autocomplete(false)
                    ->placeholder('e.g. 500')
                    ->disabledOn('edit'),

                DatePicker::make('date')
                    ->label('Date')
                    ->default(today())
                    ->native(false)
                    ->disabled(function ($record) {
                        return $record?->is_default;
                    })
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull()
                    ->label('Note'),

            ]);
    }
}
