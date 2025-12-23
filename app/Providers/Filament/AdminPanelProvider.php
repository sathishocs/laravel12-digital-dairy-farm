<?php

namespace App\Providers\Filament;

use App\Filament\Auth\CustomLogin;
use App\Filament\Widgets\MilkChartWidget;
use App\Filament\Widgets\RecentMilkActivityWidget;
use App\Filament\Widgets\TotalMilkWidget;
use App\Http\Middleware\AdminMiddleware;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Njxqlus\FilamentProgressbar\FilamentProgressbarPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(CustomLogin::class)
            ->profile()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->plugin(FilamentProgressbarPlugin::make()->color('orange'))
            // ->spa()
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
                // TotalMilkWidget::class,
                // MilkChartWidget::class,
                // RecentMilkActivityWidget::class,
            ])
            ->collapsibleNavigationGroups(true)
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Livestock')
                    ->icon('heroicon-o-cube'),

                NavigationGroup::make()
                    ->label('Feed')
                    ->icon('heroicon-o-cake'),

                NavigationGroup::make()
                    ->label('Milk')
                    ->icon('heroicon-o-beaker'),

                NavigationGroup::make()
                    ->label('Expense Categories')
                    ->icon('heroicon-o-banknotes'),

                NavigationGroup::make()
                    ->label('Income Categories')
                    ->icon('heroicon-o-chart-bar'),

                NavigationGroup::make()
                    ->label('Human Resources')
                    ->icon('heroicon-o-users'),                

            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                AdminMiddleware::class
            ])
            ->plugins([
                FilamentShieldPlugin::make()
                    ->globallySearchable(false),
            ])
            ->brandName(fn() => \Filament\Facades\Filament::auth()->user()?->name ?? 'Filament Milk Dairy')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
