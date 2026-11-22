<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard;

class RoleBasedDashboard extends Dashboard
{
    public function mount(): void
    {
        $user = auth()->user();

        abort_unless($user, 403);

        if ($user->hasRole('super_admin')) {
            $url = SuperAdminDashboard::getUrl();
        } elseif ($user->hasRole('Muhtamim')) {
            $url = MuhtamimDashboard::getUrl();
        } elseif ($user->hasRole('Admin Officer')) {
            $url = AdminDashboard::getUrl();
        } elseif ($user->hasRole('Attendance Officer')) {
            $url = AttendanceDashboard::getUrl();
        } elseif ($user->hasRole('Teacher')) {
            $url = TeacherDashboard::getUrl();
        } elseif ($user->hasRole('Accountant')) {
            $url = AccountantDashboard::getUrl();
        } else {
            $url = GeneralDashboard::getUrl();
        }

        $this->redirect($url);
    }
}
