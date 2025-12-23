<?php

namespace App\Filament\Resources\MedicenAdds\Pages;

use App\Filament\Resources\MedicenAdds\MedicenAddResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMedicenAdd extends EditRecord
{
    protected static string $resource = MedicenAddResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
