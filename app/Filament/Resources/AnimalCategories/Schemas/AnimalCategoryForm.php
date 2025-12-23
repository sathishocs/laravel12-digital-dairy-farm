<?php

namespace App\Filament\Resources\AnimalCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AnimalCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->autocomplete(false)
                    ->required(),
            ]);
    }
}
