<?php

namespace App\Filament\Resources\MilkSales\Pages;

use App\Filament\Resources\MilkSales\MilkSaleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMilkSale extends EditRecord
{
    protected static string $resource = MilkSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
