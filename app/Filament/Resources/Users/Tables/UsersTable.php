<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use STS\FilamentImpersonate\Actions\Impersonate;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('is_main', 1)->withCount(['subusers' => function ($query) {
                    $query->where('is_main', '!=', 1);
                }])->with('roles', 'setting');
            })
            ->columns([
                TextColumn::make('id')
                    ->searchable(),

                TextColumn::make('name')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),

                TextColumn::make('subusers_count')
                    ->label('SUb User Count')
                    ->badge(),

                TextColumn::make('roles.name')
                    ->badge(),

                // TextColumn::make('setting.expiry_date')

                TextColumn::make('setting.expiry_date')
                    ->label('Expiry Status')
                    ->formatStateUsing(function ($state) {
                        if (! $state) {
                            return 'No expiry date';
                        }

                        $expiry = Carbon::parse($state);
                        $today = Carbon::today();

                        if ($expiry->isPast()) {
                            return 'Expired';
                        }

                        return $today->diffInDays($expiry) . ' days left';
                    })
                    ->badge()
                    ->color(
                        fn($state) =>
                        ! $state
                            ? 'gray'
                            : (Carbon::parse($state)->isPast()
                                ? 'danger'
                                : (Carbon::today()->diffInDays(Carbon::parse($state)) <= 7 ? 'warning' : 'success'))
                    )

            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    Impersonate::make(),

                    Action::make('view_subusers')
                        ->label('View Sub Users')
                        ->icon('heroicon-o-users')
                        ->modalHeading(fn(User $record) => "Sub Users for {$record->name}")
                        ->modalContent(function (User $record) {
                            // dd();
                            return view('filament.modals.sub-users', [
                                'subusers' => $record->subusers()->where('is_main', '!=', 1)->get(),
                            ]);
                        })
                        ->modalWidth('4xl')
                        ->modalCancelAction(false)
                        ->modalSubmitAction(false)
                        ->visible(fn(User $record) => $record->subusers_count > 0),

                    EditAction::make(),
                    DeleteAction::make(),
                ])
                    ->dropdown(true)
                    ->label('Actions')
                    ->button()
                    ->size('sm')
                    ->icon('heroicon-s-cog'),

            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
