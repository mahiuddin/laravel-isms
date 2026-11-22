<?php

namespace App\Traits;

use App\Models\ClassSection;
use App\Models\ClassTeacherAssignment;
use App\Models\Institution;
use App\Models\Teacher;

trait HasAttendanceAccess
{
    /**
     * These roles can access all active class sections.
     * Teachers must never be included here.
     */
    protected function isAttendanceAdministrator(): bool
    {
        return auth()->user()?->hasAnyRole([
            'super_admin',
            'Muhtamim',
            'Admin Officer',
            'Attendance Officer',
        ]) ?? false;
    }

    /**
     * Check whether the user has an eligible role and profile.
     */
    protected function canAccessAttendanceModule(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($this->isAttendanceAdministrator()) {
            return Institution::query()
                ->where('is_active', true)
                ->exists();
        }

        return $user->hasRole('Teacher')
            && Teacher::query()
                ->where('user_id', $user->id)
                ->where('is_active', true)
                ->exists();
    }

    protected function canViewAttendancePage(string $permission): bool
    {
        $user = auth()->user();

        return $user
            && $user->hasPermissionTo($permission)
            && $this->canAccessAttendanceModule();
    }

    /**
     * Get the institution associated with the current user.
     */
    protected function getAttendanceInstitutionId(): int
    {
        if ($this->isAttendanceAdministrator()) {
            $institutionId = Institution::query()
                ->where('is_active', true)
                ->value('id');

            abort_unless(
                $institutionId,
                403,
                'No active institution found.'
            );

            return (int) $institutionId;
        }

        $teacher = Teacher::query()
            ->where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        abort_unless(
            $teacher,
            403,
            'No active teacher profile is linked to this account.'
        );

        return (int) $teacher->institution_id;
    }

    /**
     * Administrators see all active sections.
     * Teachers see only their assigned sections.
     */
    protected function getAccessibleAttendanceSectionIds(): array
    {
        $institutionId = $this->getAttendanceInstitutionId();

        $query = ClassSection::query()
            ->where('institution_id', $institutionId)
            ->where('is_active', true);

        if (! $this->isAttendanceAdministrator()) {
            $teacher = Teacher::query()
                ->where('user_id', auth()->id())
                ->where('is_active', true)
                ->firstOrFail();

            $assignedSectionIds = ClassTeacherAssignment::query()
                ->where('institution_id', $institutionId)
                ->where('teacher_id', $teacher->id)
                ->pluck('class_section_id');

            $query->whereIn('id', $assignedSectionIds);
        }

        return $query->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }
}
