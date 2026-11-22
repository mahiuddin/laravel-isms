<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class AccountantDashboard extends Page
{
    protected string $view = 'filament.pages.accountant-dashboard';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('Accountant') ?? false;
    }
}
