<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ClassLevelSubject;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClassLevelSubjectPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ClassLevelSubject');
    }

    public function view(AuthUser $authUser, ClassLevelSubject $classLevelSubject): bool
    {
        return $authUser->can('View:ClassLevelSubject');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ClassLevelSubject');
    }

    public function update(AuthUser $authUser, ClassLevelSubject $classLevelSubject): bool
    {
        return $authUser->can('Update:ClassLevelSubject');
    }

    public function delete(AuthUser $authUser, ClassLevelSubject $classLevelSubject): bool
    {
        return $authUser->can('Delete:ClassLevelSubject');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ClassLevelSubject');
    }

    public function restore(AuthUser $authUser, ClassLevelSubject $classLevelSubject): bool
    {
        return $authUser->can('Restore:ClassLevelSubject');
    }

    public function forceDelete(AuthUser $authUser, ClassLevelSubject $classLevelSubject): bool
    {
        return $authUser->can('ForceDelete:ClassLevelSubject');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ClassLevelSubject');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ClassLevelSubject');
    }

    public function replicate(AuthUser $authUser, ClassLevelSubject $classLevelSubject): bool
    {
        return $authUser->can('Replicate:ClassLevelSubject');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ClassLevelSubject');
    }

}