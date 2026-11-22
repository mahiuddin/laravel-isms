<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProgrammeEnrolment;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProgrammeEnrolmentPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProgrammeEnrolment');
    }

    public function view(AuthUser $authUser, ProgrammeEnrolment $programmeEnrolment): bool
    {
        return $authUser->can('View:ProgrammeEnrolment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProgrammeEnrolment');
    }

    public function update(AuthUser $authUser, ProgrammeEnrolment $programmeEnrolment): bool
    {
        return $authUser->can('Update:ProgrammeEnrolment');
    }

    public function delete(AuthUser $authUser, ProgrammeEnrolment $programmeEnrolment): bool
    {
        return $authUser->can('Delete:ProgrammeEnrolment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ProgrammeEnrolment');
    }

    public function restore(AuthUser $authUser, ProgrammeEnrolment $programmeEnrolment): bool
    {
        return $authUser->can('Restore:ProgrammeEnrolment');
    }

    public function forceDelete(AuthUser $authUser, ProgrammeEnrolment $programmeEnrolment): bool
    {
        return $authUser->can('ForceDelete:ProgrammeEnrolment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProgrammeEnrolment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProgrammeEnrolment');
    }

    public function replicate(AuthUser $authUser, ProgrammeEnrolment $programmeEnrolment): bool
    {
        return $authUser->can('Replicate:ProgrammeEnrolment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProgrammeEnrolment');
    }

}