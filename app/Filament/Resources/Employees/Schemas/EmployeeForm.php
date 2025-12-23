<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('address'),
                DatePicker::make('join_date')
                    ->native(false)
                    ->placeholder('Select Joining date')
                    ->required(),
                // \Coolsam\Flatpickr\Forms\Components\Flatpickr::make('join_date')->monthPicker()->format('Y-m')->displayFormat('F Y'),

                Select::make('gender')
                    ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other']),

                TextInput::make('salary')
                    ->required()
                    ->numeric()
                    ->default(0.0),

                Select::make('status')
                    ->options(['active' => 'Active', 'inactive' => 'Inactive'])
                    ->default('active')
                    ->required(),
                Textarea::make('note')
                    ->columnSpanFull(),

                // TextInput::make('tenant_id')
                //     ->numeric(),
            ]);
    }
}
