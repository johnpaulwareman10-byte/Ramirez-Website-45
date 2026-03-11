<?php

namespace App\Policies;

use App\Models\Gallery;
use App\Models\User;

class GalleryPolicy
{
    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Explicitly returns true if the user is logged in
        return true; 
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Gallery $gallery): bool
    {
        return $this->isOwner($user, $gallery);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Gallery $gallery): bool
    {
        return $this->isOwner($user, $gallery);
    }

    /**
     * Helper to centralize ownership logic.
     */
    protected function isOwner(User $user, Gallery $gallery): bool
{
    // Admins can always edit/delete
    if ($user->is_admin) {
        return true;
    }

    return $user->id === $gallery->user_id;
}
}