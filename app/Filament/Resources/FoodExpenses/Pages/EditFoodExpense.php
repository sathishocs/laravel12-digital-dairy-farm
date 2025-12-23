<?php

namespace App\Filament\Resources\FoodExpenses\Pages;

use App\Filament\Resources\FoodExpenses\FoodExpenseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFoodExpense extends EditRecord
{
    protected static string $resource = FoodExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
