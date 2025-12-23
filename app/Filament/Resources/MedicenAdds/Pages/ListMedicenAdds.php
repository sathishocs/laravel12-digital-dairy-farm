<?php

namespace App\Filament\Resources\MedicenAdds\Pages;

use App\Filament\Resources\MedicenAdds\MedicenAddResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMedicenAdds extends ListRecords
{
    protected static string $resource = MedicenAddResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
