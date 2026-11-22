<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ClassEnrolment;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClassEnrolmentPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ClassEnrolment');
    }

    public function view(AuthUser $authUser, ClassEnrolment $classEnrolment): bool
    {
        return $authUser->can('View:ClassEnrolment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ClassEnrolment');
    }

    public function update(AuthUser $authUser, ClassEnrolment $classEnrolment): bool
    {
        return $authUser->can('Update:ClassEnrolment');
    }

    public function delete(AuthUser $authUser, ClassEnrolment $classEnrolment): bool
    {
        return $authUser->can('Delete:ClassEnrolment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ClassEnrolment');
    }

    public function restore(AuthUser $authUser, ClassEnrolment $classEnrolment): bool
    {
        return $authUser->can('Restore:ClassEnrolment');
    }

    public function forceDelete(AuthUser $authUser, ClassEnrolment $classEnrolment): bool
    {
        return $authUser->can('ForceDelete:ClassEnrolment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ClassEnrolment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ClassEnrolment');
    }

    public function replicate(AuthUser $authUser, ClassEnrolment $classEnrolment): bool
    {
        return $authUser->can('Replicate:ClassEnrolment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ClassEnrolment');
    }

}