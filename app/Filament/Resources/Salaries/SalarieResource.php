<?php

namespace App\Filament\Resources\Salaries;

use App\Filament\Resources\Salaries\Pages\CreateSalarie;
use App\Filament\Resources\Salaries\Pages\EditSalarie;
use App\Filament\Resources\Salaries\Pages\ListSalaries;
use App\Filament\Resources\Salaries\Schemas\SalarieForm;
use App\Filament\Resources\Salaries\Tables\SalariesTable;
use App\Models\Salarie;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SalarieResource extends Resource
{
    protected static ?string $model = Salarie::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|\UnitEnum|null $navigationGroup = 'Human Resources';

    public static function getNavigationLabel(): string
    {
        return 'Employee Salaries';
    }

    public static function form(Schema $schema): Schema
    {
        return SalarieForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SalariesTable::configure($table);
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
            'index' => ListSalaries::route('/'),
            // 'create' => CreateSalarie::route('/create'),
            // 'edit' => EditSalarie::route('/{record}/edit'),
        ];
    }
}
