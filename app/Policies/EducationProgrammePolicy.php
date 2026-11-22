<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\EducationProgramme;
use Illuminate\Auth\Access\HandlesAuthorization;

class EducationProgrammePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:EducationProgramme');
    }

    public function view(AuthUser $authUser, EducationProgramme $educationProgramme): bool
    {
        return $authUser->can('View:EducationProgramme');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:EducationProgramme');
    }

    public function update(AuthUser $authUser, EducationProgramme $educationProgramme): bool
    {
        return $authUser->can('Update:EducationProgramme');
    }

    public function delete(AuthUser $authUser, EducationProgramme $educationProgramme): bool
    {
        return $authUser->can('Delete:EducationProgramme');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:EducationProgramme');
    }

    public function restore(AuthUser $authUser, EducationProgramme $educationProgramme): bool
    {
        return $authUser->can('Restore:EducationProgramme');
    }

    public function forceDelete(AuthUser $authUser, EducationProgramme $educationProgramme): bool
    {
        return $authUser->can('ForceDelete:EducationProgramme');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:EducationProgramme');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:EducationProgramme');
    }

    public function replicate(AuthUser $authUser, EducationProgramme $educationProgramme): bool
    {
        return $authUser->can('Replicate:EducationProgramme');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:EducationProgramme');
    }

}