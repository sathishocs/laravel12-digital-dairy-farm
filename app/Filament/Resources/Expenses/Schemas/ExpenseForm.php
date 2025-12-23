<?php

namespace App\Filament\Resources\Expenses\Schemas;

use App\Models\ExpenseCategory;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->default(today())
                    ->native(false)
                    ->required(),
                Select::make('expense_category_id')
                    ->options(ExpenseCategory::query()->pluck('name', 'id'))
                    ->searchable()
                    ->label('Expense Category')
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->columnSpanFull()
                    ->numeric(),
                Textarea::make('note')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
