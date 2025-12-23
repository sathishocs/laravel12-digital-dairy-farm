<?php

namespace App\Filament\Resources\AnimalWeights\Pages;

use App\Filament\Resources\AnimalWeights\AnimalWeightResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAnimalWeights extends ListRecords
{
    protected static string $resource = AnimalWeightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
