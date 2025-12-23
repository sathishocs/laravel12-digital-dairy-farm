<?php

namespace App\Filament\Resources\FoodExpenses\Pages;

use App\Filament\Resources\FoodExpenses\FoodExpenseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFoodExpense extends CreateRecord
{
    protected static string $resource = FoodExpenseResource::class;
}
