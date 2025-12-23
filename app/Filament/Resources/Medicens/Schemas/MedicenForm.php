<?php

namespace App\Filament\Resources\Medicens\Schemas;

use App\Models\Unit;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MedicenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('unit_id')
                    ->required()
                    ->label('Unit')
                    ->searchable()
                    ->options(Unit::query()->pluck('name', 'id')),
                Textarea::make('note')
                    ->columnSpanFull(),
            ]);
    }
}
