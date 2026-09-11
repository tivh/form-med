<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('filament')
            ->brandName('Vitória Hospitalar')
            ->brandLogo(fn () => asset('Logo/logo-vitoriahspitalar2.png'))
            ->brandLogoHeight('3.75rem')
            ->favicon(fn () => asset('favicon.ico'))
            ->font('Inter')
            ->login()
            ->passwordReset()
            ->darkMode(true)
            ->colors([
                'primary' => Color::hex('#C83333'),
                'gray' => Color::Slate,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                'Formulários & Cadastros',
                'Documentos & Termos',
                'Administração',
            ])
            ->navigationItems([
                NavigationItem::make('Guia do Form Builder (Docs)')
                    ->url('https://filamentphp.com/docs/3.x/forms/fields/getting-started', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-book-open')
                    ->group('Formulários & Cadastros')
                    ->sort(99),
            ])
            ->renderHook(
                'panels::topbar.start',
                fn () => view('filament.hooks.topbar-portal-link')
            )
            ->renderHook(
                'panels::head.done',
                fn () => view('filament.hooks.custom-styles')
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\StatsOverviewWidget::class,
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
                Authenticate::class,
            ]);
    }
}
