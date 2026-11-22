<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class MuhtamimDashboard extends Page
{
    protected string $view = 'filament.pages.muhtamim-dashboard';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasRole('Muhtamim') ?? false;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('Muhtamim') ?? false;
    }
}
