<?php

namespace App\Filament\Resources\FoodAdds;

use App\Filament\Resources\FoodAdds\Pages\CreateFoodAdd;
use App\Filament\Resources\FoodAdds\Pages\EditFoodAdd;
use App\Filament\Resources\FoodAdds\Pages\ListFoodAdds;
use App\Filament\Resources\FoodAdds\Schemas\FoodAddForm;
use App\Filament\Resources\FoodAdds\Tables\FoodAddsTable;
use App\Models\FoodAdd;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FoodAddResource extends Resource
{
    protected static ?string $model = FoodAdd::class;

    // Icon removed to use group-level icon instead.
    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|\UnitEnum|null $navigationGroup = 'Feed';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return FoodAddForm::configure($schema);
    }

    public static function getModelLabel(): string
    {
        return 'Feed Add';
    }

    public static function getNavigationLabel(): string
    {
        return 'Add New Feed';
    }

    public static function table(Table $table): Table
    {
        return FoodAddsTable::configure($table);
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
            'index' => ListFoodAdds::route('/'),
            // 'create' => CreateFoodAdd::route('/create'),
            // 'edit' => EditFoodAdd::route('/{record}/edit'),
        ];
    }
}
