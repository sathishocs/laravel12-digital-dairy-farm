<?php

namespace App\Filament\Resources\MilkAdds\Pages;

use App\Filament\Resources\MilkAdds\MilkAddResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMilkAdd extends EditRecord
{
    protected static string $resource = MilkAddResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
