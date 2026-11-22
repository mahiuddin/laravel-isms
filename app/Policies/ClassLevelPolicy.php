<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ClassLevel;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClassLevelPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ClassLevel');
    }

    public function view(AuthUser $authUser, ClassLevel $classLevel): bool
    {
        return $authUser->can('View:ClassLevel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ClassLevel');
    }

    public function update(AuthUser $authUser, ClassLevel $classLevel): bool
    {
        return $authUser->can('Update:ClassLevel');
    }

    public function delete(AuthUser $authUser, ClassLevel $classLevel): bool
    {
        return $authUser->can('Delete:ClassLevel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ClassLevel');
    }

    public function restore(AuthUser $authUser, ClassLevel $classLevel): bool
    {
        return $authUser->can('Restore:ClassLevel');
    }

    public function forceDelete(AuthUser $authUser, ClassLevel $classLevel): bool
    {
        return $authUser->can('ForceDelete:ClassLevel');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ClassLevel');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ClassLevel');
    }

    public function replicate(AuthUser $authUser, ClassLevel $classLevel): bool
    {
        return $authUser->can('Replicate:ClassLevel');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ClassLevel');
    }

}