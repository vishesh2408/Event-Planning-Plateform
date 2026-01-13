<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /**
     * Determine whether the user can view any events.
     */
    public function viewAny(User $user): bool
    {
        // Admins can see all events, planners see their own
        return in_array($user->role, ['admin', 'planner', 'user']);
    }

    /**
     * Determine whether the user can view the event.
     */
    public function view(User $user, Event $event): bool
    {
        // Admins see all, planners see only their own
        return $user->role === 'admin' || $user->id === $event->user_id;
    }

    /**
     * Determine whether the user can create events.
     */
    public function create(User $user): bool
    {
        // Only planners and admins can create events
        return in_array($user->role, ['planner', 'user', 'admin']);
    }

    /**
     * Determine whether the user can update the event.
     */
    public function update(User $user, Event $event): bool
    {
        // Only event owner can update, or admin
        return $user->id === $event->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the event.
     */
    public function delete(User $user, Event $event): bool
    {
        // Only event owner can delete, or admin
        return $user->id === $event->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can manage guests for this event.
     */
    public function manageGuests(User $user, Event $event): bool
    {
        return $user->id === $event->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can manage vendors for this event.
     */
    public function manageVendors(User $user, Event $event): bool
    {
        return $user->id === $event->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can manage budgets for this event.
     */
    public function manageBudget(User $user, Event $event): bool
    {
        return $user->id === $event->user_id || $user->role === 'admin';
    }
}
