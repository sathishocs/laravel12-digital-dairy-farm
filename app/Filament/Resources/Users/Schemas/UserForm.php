<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Setting;
use App\Models\User;
use Dom\Text;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->unique()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->hiddenOn('edit')
                    ->required(),

                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->required()
                    ->searchable(),

                Checkbox::make('is_main')
                    ->label('Is Main')
                    ->default(1)
                    ->live()
                    ->afterStateUpdated(function ($state, $set, $get) {
                        if (! $state) {
                            $set('tenant_id', null);
                        }
                    })
                    ->disabledOn('edit')
                    ->dehydrated(true),


                Select::make('tenant_id')
                    ->label('Main User Address')
                    ->searchable()
                    ->visible(fn($get) => ! $get('is_main'))
                    ->live()
                    ->columnSpanFull()
                    ->options(User::query()->where('is_main', 1)->pluck('email', 'id')),


                DatePicker::make('expiry_date')
                    ->label('Expiry Date')
                    ->required()
                    ->native(false)
                    ->visible(fn($get) => $get('is_main')),


            ]);
    }
}
