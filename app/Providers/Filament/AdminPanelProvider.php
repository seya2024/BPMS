<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Pages\DailyBusinessPerformance;
use App\Filament\Pages\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')

            ->login(Login::class)
            ->homeUrl(fn (): string => \App\Filament\Pages\Home::getUrl())

            ->colors([
                'primary' => Color::Blue,
            ])

            ->passwordReset(\App\Filament\Auth\RequestPasswordReset::class)
            ->topNavigation()
            ->maxContentWidth(Width::Full)
            ->brandName('Dashen Bank - BPMS')
            ->navigationGroups([
                'Performance Workflow',
                'KPI & Targets',
                'Branch Performance Capture',
                'Planning & Cascading Targets',
                'Organization',
                'Reports & Analytics',
                'Administration',
                'System Settings',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->unsavedChangesAlerts()
            ->databaseTransactions(false)
            ->pages([
                Dashboard::class,
                 DailyBusinessPerformance::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                \App\Filament\Widgets\PerformanceOverviewWidget::class,
                \App\Filament\Widgets\DepositPerformanceChart::class,
                \App\Filament\Widgets\AccountPerformanceChart::class,
                \App\Filament\Widgets\BranchPerformanceTable::class,
                \App\Filament\Widgets\DistrictPerformanceChart::class,
            ])

            ->registerErrorNotification(
                title: 'An error occurred',
                body: 'Please try again later.',
            )

            ->registerErrorNotification(
                title: 'Record not found',
                body: 'A record you are looking for does not exist.',
                statusCode: 404,
            )

            ->brandLogo(asset('images/logo.jpg'))
            ->brandLogoHeight('4rem')
            ->brandName('BPMS')
            ->favicon(asset('favicon.png'))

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
            ])
            ->authMiddleware([
                \App\Http\Middleware\ForcePasswordChange::class,
                Authenticate::class,
            ]);
    }

    /**
     * Renders the copyright notice at the bottom of every admin page.
     */
    public function boot(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::PAGE_FOOTER_WIDGETS_AFTER,
            fn (): string => Blade::render('<x-copyright />'),
        );
    }
}

