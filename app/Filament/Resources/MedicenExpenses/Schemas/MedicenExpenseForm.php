<?php

namespace App\Filament\Resources\MedicenExpenses\Schemas;

use App\Models\Medicen;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MedicenExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('medicen_id')
                    ->required()
                    ->options(Medicen::query()->pluck('name', 'id'))
                    ->searchable()
                    ->label('Medicen'),
                TextInput::make('qty')
                    ->required()
                    ->label('Quantity')
                    ->numeric(),
                DatePicker::make('date')
                    ->default(today())
                    ->required(),
                Textarea::make('note')
                    ->columnSpanFull(),
            ]);
    }
}
