<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view notes');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Note $note): bool
    {
        return $note->team_id == getPermissionsTeamId()
            && $user->hasPermissionTo('view notes');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create notes');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Note $note): bool
    {
        return $note->team_id == getPermissionsTeamId()
            && $user->hasPermissionTo('edit notes');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Note $note): bool
    {
        return $note->team_id == getPermissionsTeamId()
            && $user->hasPermissionTo('delete notes');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Note $note): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Note $note): bool
    {
        return false;
    }

    public function before(User $user, string $ability): ?bool
    {
        // If Jackie is a super-admin, she can do EVERYTHING.
        // We return null otherwise so the specific methods (view, update, etc.) still run for others.
        if ($user->hasRole('super-admin')) {
            return true;
        }

        return null;
    }
}
