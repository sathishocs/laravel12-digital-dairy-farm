<?php

namespace App\Filament\Resources\MilkAdds\Schemas;

use App\Models\Cow;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MilkAddForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('qty')
                    ->required()
                    ->label('Quantity (Liter) ')
                    ->numeric(),
                DateTimePicker::make('added_at')
                    ->default(now())
                    ->label('Date & Time')
                    ->required(),
                Select::make('cow_id')
                    ->options(Cow::query()->where('status', 1)->pluck('name', 'id'))
                    ->searchable()
                    ->columnSpanFull()
                    ->label('Select Animal')
                    // ->visible(auth()->user()->can('DetailsTracking:Cow'))
                    
                    ,

                Textarea::make('note')
                    ->maxLength(5000)
                    ->columnSpanFull(),
            ]);
    }
}
