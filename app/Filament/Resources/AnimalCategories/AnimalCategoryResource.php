<?php

namespace App\Filament\Resources\AnimalCategories;

use App\Filament\Resources\AnimalCategories\Pages\CreateAnimalCategory;
use App\Filament\Resources\AnimalCategories\Pages\EditAnimalCategory;
use App\Filament\Resources\AnimalCategories\Pages\ListAnimalCategories;
use App\Filament\Resources\AnimalCategories\Schemas\AnimalCategoryForm;
use App\Filament\Resources\AnimalCategories\Tables\AnimalCategoriesTable;
use App\Models\AnimalCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AnimalCategoryResource extends Resource
{
    protected static ?string $model = AnimalCategory::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?int $navigationSort = 1;

    protected static string|\UnitEnum|null $navigationGroup = 'Animals';

    public static function form(Schema $schema): Schema
    {
        return AnimalCategoryForm::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return 'Animal Categories';
    }

    public static function table(Table $table): Table
    {
        return AnimalCategoriesTable::configure($table);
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
            'index' => ListAnimalCategories::route('/'),
            // 'create' => CreateAnimalCategory::route('/create'),
            // 'edit' => EditAnimalCategory::route('/{record}/edit'),
        ];
    }
}
