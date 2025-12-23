<?php

namespace App\Filament\Resources\MilkSales;

use App\Filament\Resources\MilkSales\Pages\CreateMilkSale;
use App\Filament\Resources\MilkSales\Pages\EditMilkSale;
use App\Filament\Resources\MilkSales\Pages\ListMilkSales;
use App\Filament\Resources\MilkSales\Schemas\MilkSaleForm;
use App\Filament\Resources\MilkSales\Tables\MilkSalesTable;
use App\Models\MilkSale;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MilkSaleResource extends Resource
{
    protected static ?string $model = MilkSale::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|\UnitEnum|null $navigationGroup = 'Milk';

    public static function getNavigationLabel(): string
    {
        return 'Sell Milk';
    }

    public static function form(Schema $schema): Schema
    {
        return MilkSaleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MilkSalesTable::configure($table);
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
            'index' => ListMilkSales::route('/'),
            // 'create' => CreateMilkSale::route('/create'),
            // 'edit' => EditMilkSale::route('/{record}/edit'),
        ];
    }
}
