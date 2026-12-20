<?php

namespace App\Policies;

use App\Models\Meetup;
use App\Models\User;

class MeetupPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Meetup $meetup): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role !== 'guest';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Meetup $meetup): bool
    {
        return $user->isAdmin() || $meetup->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Meetup $meetup): bool
    {
        return $user->isAdmin() || $meetup->user_id === $user->id;
    }
}
