<?php

namespace App\Filament\Resources\Salaries\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SalarieForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('employee_id')
                    ->required()
                    ->options(Employee::query()->where('status', 'active')->pluck('name', 'id'))
                    ->searchable()
                    ->label('Select employee')
                    ->live()
                    ->afterStateUpdated(function ($state, $set, $get) {
                        $employee = Employee::find($state);

                        $set('basic', ($employee?->salary ?: 0));
                        $bonus = $get('bonus') ?: 0;

                        $set('net_salary', ($employee?->salary ?: 0) + $bonus);
                    }),

                DatePicker::make('payment_date')
                    ->placeholder('Payment Date')
                    ->default(today())
                    ->native(false),

                TextInput::make('basic')
                    ->required()
                    ->afterStateUpdatedJs(<<<'JS'
                        $set('net_salary',Number($get('basic')) + Number($get('bonus')));
                    JS)
                    ->numeric(),

                TextInput::make('bonus')
                    ->required()
                    ->numeric()
                    ->afterStateUpdatedJs(<<<'JS'
                        $set('net_salary', Number($get('basic')) + Number($get('bonus')));
                    JS)
                    ->default(0.0),

                TextInput::make('net_salary')
                    ->required()
                    ->readOnly()
                    ->columnSpanFull()
                    ->numeric(),

                Textarea::make('note')
                    ->columnSpanFull(),
            ]);
    }
}
