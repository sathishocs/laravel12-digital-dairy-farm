<?php

namespace App\Filament\Resources\MedicenExpenses\Pages;

use App\Filament\Resources\MedicenExpenses\MedicenExpenseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMedicenExpenses extends ListRecords
{
    protected static string $resource = MedicenExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
