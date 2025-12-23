<?php

namespace App\Filament\Resources\FoodAdds\Pages;

use App\Filament\Resources\FoodAdds\FoodAddResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFoodAdd extends CreateRecord
{
    protected static string $resource = FoodAddResource::class;
}
