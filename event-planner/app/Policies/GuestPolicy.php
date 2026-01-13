<?php

namespace App\Policies;

use App\Models\Guest;
use App\Models\User;

class GuestPolicy
{
    /**
     * Determine whether the user can view any guests.
     */
    public function viewAny(User $user): bool
    {
        // Planners and admins can view guests
        return in_array($user->role, ['planner', 'user', 'admin']);
    }

    /**
     * Determine whether the user can view the guest.
     */
    public function view(User $user, Guest $guest): bool
    {
        // Admin sees all, planner sees guests from their events only
        if ($user->role === 'admin') {
            return true;
        }

        // Check if this guest belongs to an event owned by the user
        return $guest->event && $guest->event->user_id === $user->id;
    }

    /**
     * Determine whether the user can create guests.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['planner', 'user', 'admin']);
    }

    /**
     * Determine whether the user can update the guest.
     */
    public function update(User $user, Guest $guest): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $guest->event && $guest->event->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the guest.
     */
    public function delete(User $user, Guest $guest): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $guest->event && $guest->event->user_id === $user->id;
    }
}
