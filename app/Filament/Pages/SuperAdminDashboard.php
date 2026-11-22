<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class SuperAdminDashboard extends Page
{
    protected string $view = 'filament.pages.super-admin-dashboard';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }
}
