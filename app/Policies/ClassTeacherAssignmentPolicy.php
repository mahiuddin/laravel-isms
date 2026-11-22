<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ClassTeacherAssignment;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClassTeacherAssignmentPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ClassTeacherAssignment');
    }

    public function view(AuthUser $authUser, ClassTeacherAssignment $classTeacherAssignment): bool
    {
        return $authUser->can('View:ClassTeacherAssignment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ClassTeacherAssignment');
    }

    public function update(AuthUser $authUser, ClassTeacherAssignment $classTeacherAssignment): bool
    {
        return $authUser->can('Update:ClassTeacherAssignment');
    }

    public function delete(AuthUser $authUser, ClassTeacherAssignment $classTeacherAssignment): bool
    {
        return $authUser->can('Delete:ClassTeacherAssignment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ClassTeacherAssignment');
    }

    public function restore(AuthUser $authUser, ClassTeacherAssignment $classTeacherAssignment): bool
    {
        return $authUser->can('Restore:ClassTeacherAssignment');
    }

    public function forceDelete(AuthUser $authUser, ClassTeacherAssignment $classTeacherAssignment): bool
    {
        return $authUser->can('ForceDelete:ClassTeacherAssignment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ClassTeacherAssignment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ClassTeacherAssignment');
    }

    public function replicate(AuthUser $authUser, ClassTeacherAssignment $classTeacherAssignment): bool
    {
        return $authUser->can('Replicate:ClassTeacherAssignment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ClassTeacherAssignment');
    }

}