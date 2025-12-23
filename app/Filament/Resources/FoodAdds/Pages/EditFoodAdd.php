<?php

namespace App\Filament\Resources\FoodAdds\Pages;

use App\Filament\Resources\FoodAdds\FoodAddResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFoodAdd extends EditRecord
{
    protected static string $resource = FoodAddResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
