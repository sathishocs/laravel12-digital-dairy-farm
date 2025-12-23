<?php

namespace App\Filament\Resources\FoodAdds\Pages;

use App\Filament\Resources\FoodAdds\FoodAddResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFoodAdds extends ListRecords
{
    protected static string $resource = FoodAddResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
