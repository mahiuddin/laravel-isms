<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class GeneralDashboard extends Page
{
    protected string $view = 'filament.pages.general-dashboard';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ! $user->hasAnyRole([
            'super_admin',
            'Muhtamim',
            'Admin Officer',
            'Attendance Officer',
            'Teacher',
            'Accountant',
        ]);
    }
}
