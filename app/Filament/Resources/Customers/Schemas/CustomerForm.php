<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(256),
                TextInput::make('number')
                    ->maxLength(256),
                Textarea::make('note')
                    ->columnSpanFull()
                    ->maxLength(5000),
            ]);
    }
}
