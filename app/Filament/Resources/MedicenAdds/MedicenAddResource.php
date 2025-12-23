<?php

namespace App\Filament\Resources\MedicenAdds;

use App\Filament\Resources\MedicenAdds\Pages\CreateMedicenAdd;
use App\Filament\Resources\MedicenAdds\Pages\EditMedicenAdd;
use App\Filament\Resources\MedicenAdds\Pages\ListMedicenAdds;
use App\Filament\Resources\MedicenAdds\Schemas\MedicenAddForm;
use App\Filament\Resources\MedicenAdds\Tables\MedicenAddsTable;
use App\Models\MedicenAdd;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MedicenAddResource extends Resource
{
    protected static ?string $model = MedicenAdd::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Medicine';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return 'Add Medicine';
    }

    public static function canAccess(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return MedicenAddForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicenAddsTable::configure($table);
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
            'index' => ListMedicenAdds::route('/'),
            // 'create' => CreateMedicenAdd::route('/create'),
            // 'edit' => EditMedicenAdd::route('/{record}/edit'),
        ];
    }
}
