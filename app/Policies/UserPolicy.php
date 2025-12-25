<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine if the user can view any users.
     */
    public function viewAny(User $user): bool
    {
        // Admin or users with 'edit_users' permission can view user list
        return $user->is_admin || $user->hasPermission('edit_users');
    }

    /**
     * Determine if the user can view a specific user profile.
     */
    public function view(User $user, User $model): bool
    {
        // Users can view their own profile
        if ($user->id === $model->id) {
            return true;
        }

        // Admin and users with 'edit_users' permission can view any profile
        return $user->is_admin || $user->hasPermission('edit_users');
    }

    /**
     * Determine if the user can update a user.
     */
    public function update(User $user, User $model): bool
    {
        // Users can update their own general info
        if ($user->id === $model->id) {
            return true;
        }

        // Admin can edit anyone
        if ($user->is_admin || $user->hasPermission('edit_users')) {
            return true;
        }

        // Employee role can edit general user info only
        if ($user->hasPermission('edit_general_info')) {
            return true;
        }

        return false;
    }

    /**
     * Determine if the user can delete a user.
     */
    public function delete(User $user, User $model): bool
    {
        // Only admin or users with 'edit_users' can delete
        // Cannot delete yourself
        if ($user->id === $model->id) {
            return false;
        }

        return $user->is_admin || $user->hasPermission('edit_users');
    }

    /**
     * Determine if the user can change another user's password.
     */
    public function changePassword(User $user, User $model): bool
    {
        // Users can always change their own password (via profile)
        if ($user->id === $model->id) {
            return true;
        }

        // Only admin or users with 'edit_users' can change others' passwords
        return $user->is_admin || $user->hasPermission('edit_users');
    }
}
