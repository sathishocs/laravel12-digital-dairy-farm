<?php

namespace App\Filament\Resources\MedicenExpenses\Pages;

use App\Filament\Resources\MedicenExpenses\MedicenExpenseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMedicenExpense extends EditRecord
{
    protected static string $resource = MedicenExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
