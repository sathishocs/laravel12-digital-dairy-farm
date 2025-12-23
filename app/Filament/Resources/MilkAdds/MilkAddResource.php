<?php

namespace App\Filament\Resources\MilkAdds;

use App\Filament\Resources\MilkAdds\Pages\CreateMilkAdd;
use App\Filament\Resources\MilkAdds\Pages\EditMilkAdd;
use App\Filament\Resources\MilkAdds\Pages\ListMilkAdds;
use App\Filament\Resources\MilkAdds\Schemas\MilkAddForm;
use App\Filament\Resources\MilkAdds\Tables\MilkAddsTable;
use App\Models\MilkAdd;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MilkAddResource extends Resource
{
    protected static ?string $model = MilkAdd::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|\UnitEnum|null $navigationGroup = 'Milk';

    public static function getNavigationLabel(): string
    {
        return 'Add Milk';
    }

    public static function form(Schema $schema): Schema
    {
        return MilkAddForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MilkAddsTable::configure($table);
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
            'index' => ListMilkAdds::route('/'),
            // 'create' => CreateMilkAdd::route('/create'),
            // 'edit' => EditMilkAdd::route('/{record}/edit'),
        ];
    }
}
