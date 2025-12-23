<?php

namespace App\Filament\Resources\MilkSales\Pages;

use App\Filament\Resources\MilkSales\MilkSaleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMilkSales extends ListRecords
{
    protected static string $resource = MilkSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
