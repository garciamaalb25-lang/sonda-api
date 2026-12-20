<?php

namespace App\Policies;

use App\Models\AdPhoto;
use App\Models\User;

class AdPhotoPolicy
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
    public function view(User $user, AdPhoto $adPhoto): bool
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
    public function update(User $user, AdPhoto $adPhoto): bool
    {
        return $user->isAdmin() || $adPhoto->ad->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AdPhoto $adPhoto): bool
    {
        return $user->isAdmin() || $adPhoto->ad->user_id === $user->id;
    }
}
