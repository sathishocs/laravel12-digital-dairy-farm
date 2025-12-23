<?php

namespace App\Filament\Resources\MedicenAdds\Schemas;

use App\Models\Medicen;
use App\Models\Supplier;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MedicenAddForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('supplier_id')
                    ->required()
                    ->options(Supplier::query()->pluck('name', 'id'))
                    ->searchable()
                    ->label('Supplier'),
                Select::make('medicen_id')
                    ->required()
                    ->options(Medicen::query()->pluck('name', 'id'))
                    ->searchable()
                    ->label('Medicen'),
                TextInput::make('qty')
                    ->required()
                    ->label('Quantity')
                    ->numeric(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('₹'),
                DatePicker::make('date')
                    ->default(today())
                    ->required(),
                Textarea::make('note')
                    ->columnSpanFull(),
            ]);
    }
}
