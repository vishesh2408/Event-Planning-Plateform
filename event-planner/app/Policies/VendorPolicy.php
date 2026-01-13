<?php

namespace App\Policies;

use App\Models\Vendor;
use App\Models\User;

class VendorPolicy
{
    /**
     * Determine whether the user can view any vendors.
     */
    public function viewAny(User $user): bool
    {
        // Planners and admins can view vendors
        return in_array($user->role, ['planner', 'user', 'admin']);
    }

    /**
     * Determine whether the user can view the vendor.
     */
    public function view(User $user, Vendor $vendor): bool
    {
        // All planners and admins can view vendors
        return in_array($user->role, ['planner', 'user', 'admin']);
    }

    /**
     * Determine whether the user can create vendors.
     */
    public function create(User $user): bool
    {
        // Only planners and admins can create vendors
        return in_array($user->role, ['planner', 'user', 'admin']);
    }

    /**
     * Determine whether the user can update the vendor.
     */
    public function update(User $user, Vendor $vendor): bool
    {
        // Only admins can update vendors
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the vendor.
     */
    public function delete(User $user, Vendor $vendor): bool
    {
        // Only admins can delete vendors
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can assign vendors to events.
     */
    public function assign(User $user): bool
    {
        return in_array($user->role, ['planner', 'user', 'admin']);
    }
}
