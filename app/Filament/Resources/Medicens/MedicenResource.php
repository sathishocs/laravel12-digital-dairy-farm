<?php

namespace App\Filament\Resources\Medicens;

use App\Filament\Resources\Medicens\Pages\CreateMedicen;
use App\Filament\Resources\Medicens\Pages\EditMedicen;
use App\Filament\Resources\Medicens\Pages\ListMedicens;
use App\Filament\Resources\Medicens\Schemas\MedicenForm;
use App\Filament\Resources\Medicens\Tables\MedicensTable;
use App\Models\Medicen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MedicenResource extends Resource
{
    protected static ?string $model = Medicen::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Medicine';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return 'Medicine List';
    }

    public static function canAccess(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return MedicenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicensTable::configure($table);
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
            'index' => ListMedicens::route('/'),
            // 'create' => CreateMedicen::route('/create'),
            // 'edit' => EditMedicen::route('/{record}/edit'),
        ];
    }
}
