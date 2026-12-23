<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
use Illuminate\Support\Facades\Blade;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->homeUrl(fn () => \App\Filament\Pages\Home::getUrl())
            ->login(\App\Filament\Auth\Login::class)
            ->passwordReset()
            ->brandName(\App\Services\SettingService::getString('system_name', 'Dashen Bank BPMS'))
            ->brandLogo(asset('images/logo.jpg') . '?v=' . @filemtime(public_path('images/logo.jpg')))
            ->brandLogoHeight('3.75rem')
            ->colors([
                'primary' => Color::Blue,
            ])
            ->topNavigation()
            ->globalSearch(false)
            ->maxContentWidth(\Filament\Support\Enums\Width::Full)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                \App\Filament\Pages\Home::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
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
        \Filament\Notifications\Notification::configureUsing(function (\Filament\Notifications\Notification $notification): void {
            $notification->duration(6000);
        });

        FilamentView::registerRenderHook(
            PanelsRenderHook::PAGE_FOOTER_WIDGETS_AFTER,
            fn (): string => Blade::render('<x-copyright />'),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): string => <<<'HTML'
<style>
  /* High-visibility top-right Filament notifications */
  .fi-no { top: 1rem !important; right: 1rem !important; }
  .fi-no-notification {
    min-width: 360px;
    max-width: 460px;
    border-radius: 14px !important;
    border: 1px solid #dbe3ee !important;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18) !important;
    padding: 14px 16px !important;
    backdrop-filter: blur(6px);
  }
  .fi-no-notification .fi-no-notification-title {
    font-size: 14px !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
    color: #0f172a !important;
  }
  .fi-no-notification .fi-no-notification-body {
    margin-top: 4px !important;
    font-size: 13px !important;
    line-height: 1.45 !important;
    color: #334155 !important;
  }
  .fi-no-notification .fi-no-notification-date {
    font-size: 11px !important;
    color: #64748b !important;
  }
  .fi-no-notification.fi-color-success {
    background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%) !important;
    border-color: #86efac !important;
  }
  .fi-no-notification.fi-color-danger {
    background: linear-gradient(180deg, #fef2f2 0%, #ffffff 100%) !important;
    border-color: #fca5a5 !important;
  }
  .fi-no-notification.fi-color-warning {
    background: linear-gradient(180deg, #fffbeb 0%, #ffffff 100%) !important;
    border-color: #fcd34d !important;
  }
  .fi-no-notification.fi-color-info,
  .fi-no-notification.fi-color-primary {
    background: linear-gradient(180deg, #eff6ff 0%, #ffffff 100%) !important;
    border-color: #93c5fd !important;
  }
  .fi-no-notification-icon {
    width: 1.35rem !important;
    height: 1.35rem !important;
  }
</style>
HTML,
        );
    }
}
