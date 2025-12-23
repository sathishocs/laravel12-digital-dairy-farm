<?php

namespace App\Filament\Resources\Cows;

use App\Filament\Resources\Cows\Pages\CreateCow;
use App\Filament\Resources\Cows\Pages\EditCow;
use App\Filament\Resources\Cows\Pages\ListCows;
use App\Filament\Resources\Cows\Schemas\CowForm;
use App\Filament\Resources\Cows\Tables\CowsTable;
use App\Models\Cow;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CowResource extends Resource
{
    protected static ?string $model = Cow::class;

    public static function getModelLabel(): string
    {
        return 'Animal';
    }

    protected static ?int $navigationSort = 2;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;
    protected static string|\UnitEnum|null $navigationGroup = 'Animals';

    public static function getNavigationLabel(): string
    {
        return 'Animal List';
    }

    
    public static function form(Schema $schema): Schema
    {
        return CowForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CowsTable::configure($table);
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
            'index' => ListCows::route('/'),
            'create' => CreateCow::route('/create'),
            'edit' => EditCow::route('/{record}/edit'),
        ];
    }
}
