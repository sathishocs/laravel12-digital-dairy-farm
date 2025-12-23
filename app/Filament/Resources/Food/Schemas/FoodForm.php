<?php

namespace App\Filament\Resources\Food\Schemas;

use App\Models\FoodCategory;
use App\Models\Unit;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FoodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(256),
                Select::make('food_category_id')
                    ->label('Category')
                    ->options(FoodCategory::query()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('unit_id')
                    ->label('Unit')
                    ->searchable()
                    ->options(Unit::query()->pluck('name', 'id'))
                    ->required(),
                Textarea::make('note')
                    ->columnSpanFull(),
            ]);
    }
}
