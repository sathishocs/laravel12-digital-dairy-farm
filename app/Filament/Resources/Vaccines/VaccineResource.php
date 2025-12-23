<?php

namespace App\Filament\Resources\Vaccines;

use App\Filament\Resources\Vaccines\Pages\CreateVaccine;
use App\Filament\Resources\Vaccines\Pages\EditVaccine;
use App\Filament\Resources\Vaccines\Pages\ListVaccines;
use App\Filament\Resources\Vaccines\Schemas\VaccineForm;
use App\Filament\Resources\Vaccines\Tables\VaccinesTable;
use App\Models\Vaccine;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VaccineResource extends Resource
{
    protected static ?string $model = Vaccine::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|\UnitEnum|null $navigationGroup = 'Animals';


    public static function getNavigationLabel(): string
    {
        return 'Animal Vaccinations';
    }
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return VaccineForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VaccinesTable::configure($table);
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
            'index' => ListVaccines::route('/'),
            // 'create' => CreateVaccine::route('/create'),
            // 'edit' => EditVaccine::route('/{record}/edit'),
        ];
    }
}
