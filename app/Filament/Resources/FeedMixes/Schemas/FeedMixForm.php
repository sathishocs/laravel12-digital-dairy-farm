<?php

namespace App\Filament\Resources\FeedMixes\Schemas;

use App\Models\AnimalCategory;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FeedMixForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->placeholder('e.g. Feed Mix for sep 1 to sep 30 2025')
                    ->required(),

                DatePicker::make('date')
                    ->native(false)
                    ->default(today()),

                Select::make('animal_category_id')
                    ->label('Select Animal Category')
                    ->searchable()
                    ->options(AnimalCategory::query()->pluck('name', 'id')),

            ]);
    }
}
