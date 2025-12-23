<?php

namespace App\Filament\Resources\FeedMixes\Pages;

use App\Filament\Resources\FeedMixes\FeedMixResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFeedMix extends EditRecord
{
    protected static string $resource = FeedMixResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
