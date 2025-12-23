<?php

namespace App\Filament\Resources\AnimalWeights\Pages;

use App\Filament\Resources\AnimalWeights\AnimalWeightResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAnimalWeight extends EditRecord
{
    protected static string $resource = AnimalWeightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
