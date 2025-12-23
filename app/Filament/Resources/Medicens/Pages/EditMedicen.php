<?php

namespace App\Filament\Resources\Medicens\Pages;

use App\Filament\Resources\Medicens\MedicenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMedicen extends EditRecord
{
    protected static string $resource = MedicenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
