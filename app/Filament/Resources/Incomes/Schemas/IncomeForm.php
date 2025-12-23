<?php

namespace App\Filament\Resources\Incomes\Schemas;

use App\Models\IncomeCategory;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IncomeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->native(false)
                    ->placeholder('Select a Date')
                    ->default(today())
                    ->required(),
                Select::make('income_category_id')
                    ->options(IncomeCategory::query()->pluck('name', 'id'))
                    ->label('Select Income Category')
                    ->searchable()
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->placeholder('Income Amount')
                    ->columnSpanFull()
                    ->numeric(),
                Textarea::make('note')
                    ->required()
                    ->columnSpanFull(),

            ]);
    }
}
