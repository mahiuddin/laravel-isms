<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\StudentEnrolment;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentEnrolmentPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:StudentEnrolment');
    }

    public function view(AuthUser $authUser, StudentEnrolment $studentEnrolment): bool
    {
        return $authUser->can('View:StudentEnrolment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:StudentEnrolment');
    }

    public function update(AuthUser $authUser, StudentEnrolment $studentEnrolment): bool
    {
        return $authUser->can('Update:StudentEnrolment');
    }

    public function delete(AuthUser $authUser, StudentEnrolment $studentEnrolment): bool
    {
        return $authUser->can('Delete:StudentEnrolment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:StudentEnrolment');
    }

    public function restore(AuthUser $authUser, StudentEnrolment $studentEnrolment): bool
    {
        return $authUser->can('Restore:StudentEnrolment');
    }

    public function forceDelete(AuthUser $authUser, StudentEnrolment $studentEnrolment): bool
    {
        return $authUser->can('ForceDelete:StudentEnrolment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:StudentEnrolment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:StudentEnrolment');
    }

    public function replicate(AuthUser $authUser, StudentEnrolment $studentEnrolment): bool
    {
        return $authUser->can('Replicate:StudentEnrolment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:StudentEnrolment');
    }

}