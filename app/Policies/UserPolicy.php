<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ViewAny:User');
    }

    public function view(User $user, User $record): bool
    {
        return $user->hasPermissionTo('View:User');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('Create:User');
    }

    public function update(User $user, User $record): bool
    {
        return $user->hasPermissionTo('Update:User');
    }

    public function delete(User $user, User $record): bool
    {
        return $user->hasPermissionTo('Delete:User');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('DeleteAny:User');
    }

    public function restore(User $user, User $record): bool
    {
        return $user->hasPermissionTo('Restore:User');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('RestoreAny:User');
    }

    public function forceDelete(User $user, User $record): bool
    {
        return $user->hasPermissionTo('ForceDelete:User');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('ForceDeleteAny:User');
    }

    public function replicate(User $user, User $record): bool
    {
        return $user->hasPermissionTo('Replicate:User');
    }

    public function reorder(User $user): bool
    {
        return $user->hasPermissionTo('Reorder:User');
    }
}
