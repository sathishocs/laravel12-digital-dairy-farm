<?php

namespace App\Filament\Resources\AnimalWeights;

use App\Filament\Resources\AnimalWeights\Pages\CreateAnimalWeight;
use App\Filament\Resources\AnimalWeights\Pages\EditAnimalWeight;
use App\Filament\Resources\AnimalWeights\Pages\ListAnimalWeights;
use App\Filament\Resources\AnimalWeights\Schemas\AnimalWeightForm;
use App\Filament\Resources\AnimalWeights\Tables\AnimalWeightsTable;
use App\Models\AnimalWeight;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AnimalWeightResource extends Resource
{
    protected static ?string $model = AnimalWeight::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|\UnitEnum|null $navigationGroup = 'Animals';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return 'Animal Weights';
    }

    public static function form(Schema $schema): Schema
    {
        return AnimalWeightForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnimalWeightsTable::configure($table);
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
            'index' => ListAnimalWeights::route('/'),
            // 'create' => CreateAnimalWeight::route('/create'),
            // 'edit' => EditAnimalWeight::route('/{record}/edit'),
        ];
    }
}
