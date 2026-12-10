<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:User');
    }

    public function view(AuthUser $authUser): bool
    {
        return $authUser->can('View:User');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:User');
    }

    public function update(AuthUser $authUser, ?AuthUser $user = null): bool
    {
        if (! $authUser->can('Update:User')) {
            return false;
        }
        //   return $authUser->can('Update:User');
        return !($user && $this->isSuperAdmin($user) && !$this->isSuperAdmin($authUser));
    }

    public function delete(AuthUser $authUser, ?AuthUser $user = null): bool
    {
        // return $authUser->can('Delete:User');
        if (! $authUser->can('Delete:User')) {
            return false;
        }
        if ($user === null) {
            return true;
        }
        if ($authUser->is(($user))) {
            return false;
        }

        if ($this->isSuperAdmin($user)) {
            return $this->isSuperAdmin($authUser)
                && User::role($this->superAdminRole())->count() > 1;
        }
        return true;
    }

    protected function superAdminRole(): string
    {
        return (string) config('filament-shield.super_admin.name', 'super_admin');
    }

    protected function isSuperAdmin(AuthUser $user): bool
    {
        return method_exists($user, 'hasRole') && $user->hasRole($this->superAdminRole());
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:User');
    }

    public function restore(AuthUser $authUser): bool
    {
        return $authUser->can('Restore:User');
    }

    public function forceDelete(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDelete:User');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:User');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:User');
    }

    public function replicate(AuthUser $authUser): bool
    {
        return $authUser->can('Replicate:User');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:User');
    }
}
