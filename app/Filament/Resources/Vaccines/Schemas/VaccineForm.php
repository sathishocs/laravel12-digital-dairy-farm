<?php

namespace App\Filament\Resources\Vaccines\Schemas;

use App\Models\Cow;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VaccineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                Select::make('cow_id')
                    ->options(
                        Cow::query()
                            ->where('status', 1)
                            ->select('id','name','tag_number')
                            ->get()
                            ->mapWithKeys(fn ($cow) => [
                                $cow->id => "{$cow->name} ({$cow->tag_number})",
                            ])
                    )
                    ->searchable()
                    ->label('Animal Name')
                    ->required()
                    
                    ,
                TextInput::make('name')
                    ->label('Vaccine Name')
                    ->required(),

                DatePicker::make('next_due_date')
                    ->placeholder('Next scheduled date')
                    ->label('Next scheduled date')
                    ->columnSpanFull()
                    ->required()
                    ->native(false),

                Textarea::make('notes')
                    ->columnSpanFull(),

                Hidden::make('status')
                    ->default(false)
                    ->required()

                
                ,
            ]);
    }
}
