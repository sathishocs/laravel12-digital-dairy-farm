<?php

namespace App\Filament\Resources\MilkAdds\Pages;

use App\Filament\Resources\MilkAdds\MilkAddResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMilkAdds extends ListRecords
{
    protected static string $resource = MilkAddResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
