<?php

namespace App\Filament\Resources\MedicenExpenses;

use App\Filament\Resources\MedicenExpenses\Pages\CreateMedicenExpense;
use App\Filament\Resources\MedicenExpenses\Pages\EditMedicenExpense;
use App\Filament\Resources\MedicenExpenses\Pages\ListMedicenExpenses;
use App\Filament\Resources\MedicenExpenses\Schemas\MedicenExpenseForm;
use App\Filament\Resources\MedicenExpenses\Tables\MedicenExpensesTable;
use App\Models\MedicenExpense;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MedicenExpenseResource extends Resource
{
    protected static ?string $model = MedicenExpense::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|\UnitEnum|null $navigationGroup = 'Medicine';

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return 'Medicine Expense';
    }

    public static function canAccess(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return MedicenExpenseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicenExpensesTable::configure($table);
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
            'index' => ListMedicenExpenses::route('/'),
            // 'create' => CreateMedicenExpense::route('/create'),
            // 'edit' => EditMedicenExpense::route('/{record}/edit'),
        ];
    }
}
