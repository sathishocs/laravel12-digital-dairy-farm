<?php

namespace App\Filament\Resources\FeedMixes;

use App\Filament\Resources\FeedMixes\Pages\CreateFeedMix;
use App\Filament\Resources\FeedMixes\Pages\EditFeedMix;
use App\Filament\Resources\FeedMixes\Pages\ListFeedMixes;
use App\Filament\Resources\FeedMixes\Schemas\FeedMixForm;
use App\Filament\Resources\FeedMixes\Tables\FeedMixesTable;
use App\Models\FeedMix;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FeedMixResource extends Resource
{
    protected static ?string $model = FeedMix::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static ?int $navigationSort = 3;

    protected static string|\UnitEnum|null $navigationGroup = 'Animals';

    public static function getNavigationLabel(): string
    {
        return 'Animal Feed Mix';
    }

    public static function form(Schema $schema): Schema
    {
        return FeedMixForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeedMixesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeedMixes::route('/'),
            // 'create' => CreateFeedMix::route('/create'),
            // 'edit' => EditFeedMix::route('/{record}/edit'),
        ];
    }
}
