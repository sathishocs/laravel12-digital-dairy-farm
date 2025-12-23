<?php

namespace App\Filament\Resources\FoodExpenses;

use App\Filament\Resources\FoodExpenses\Pages\CreateFoodExpense;
use App\Filament\Resources\FoodExpenses\Pages\EditFoodExpense;
use App\Filament\Resources\FoodExpenses\Pages\ListFoodExpenses;
use App\Filament\Resources\FoodExpenses\Schemas\FoodExpenseForm;
use App\Filament\Resources\FoodExpenses\Tables\FoodExpensesTable;
use App\Models\FoodExpense;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FoodExpenseResource extends Resource
{
    protected static ?string $model = FoodExpense::class;

    // Icon removed to use group-level icon instead.
    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Feed';

    protected static ?int $navigationSort = 30;

    public static function getModelLabel(): string
    {
        return 'Feed Expense';
    }

    public static function form(Schema $schema): Schema
    {
        return FoodExpenseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FoodExpensesTable::configure($table);
    }

    public static function getNavigationLabel(): string
    {
        return 'Feed Expense';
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
            'index' => ListFoodExpenses::route('/'),
            // 'create' => CreateFoodExpense::route('/create'),
            // 'edit' => EditFoodExpense::route('/{record}/edit'),
        ];
    }
}
