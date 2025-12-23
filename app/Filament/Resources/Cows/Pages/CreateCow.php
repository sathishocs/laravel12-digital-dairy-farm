<?php

namespace App\Filament\Resources\Cows\Pages;

use App\Filament\Resources\Cows\CowResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCow extends CreateRecord
{
    protected static string $resource = CowResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
