<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;

class TeacherDashboard extends Page
{
    protected string $view = 'filament.pages.teacher-dashboard';

    protected static ?string $title = null;

    protected static ?string $navigationLabel = null;

    protected static string | UnitEnum | null $navigationGroup = 'Staff Management';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('dashboard.teacher_dashboard');
    }

    public function getTitle(): string
    {
        return __('dashboard.teacher_dashboard');
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('Teacher') ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasRole('Teacher') ?? false;
    }
}
