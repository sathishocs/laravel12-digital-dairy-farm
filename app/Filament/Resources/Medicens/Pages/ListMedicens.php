<?php

namespace App\Filament\Resources\Medicens\Pages;

use App\Filament\Resources\Medicens\MedicenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMedicens extends ListRecords
{
    protected static string $resource = MedicenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
