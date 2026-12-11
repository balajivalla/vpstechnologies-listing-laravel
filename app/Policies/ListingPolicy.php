<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ListingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    /*public function view(User $user, Listing $listing): bool
    {
        return false;
    }*/
    public function view(User $user, Listing $listing)
    {
        return $user->id === $listing->vendor_id || $user->hasAnyRole(['super-admin', 'admin', 'staff']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    /*public function update(User $user, Listing $listing): bool
    {
        // Allow only the owner/vendor to update
        return $user->id === $listing->vendor_id;
    }*/
    public function update(User $user, Listing $listing)
    {
        return $user->id === $listing->vendor_id || $user->hasAnyRole(['admin', 'staff']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    /*public function delete(User $user, Listing $listing): bool
    {
        return false;
    }*/
    public function delete(User $user, Listing $listing)
    {
        return $user->id === $listing->vendor_id || $user->hasAnyRole(['admin', 'staff']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Listing $listing): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Listing $listing): bool
    {
        return false;
    }

    public function approve(User $user, Listing $listing)
    {
        return $user->hasAnyRole(['admin', 'staff']);
    }

    public function reject(User $user, Listing $listing)
    {
        return $user->hasAnyRole(['admin', 'staff']);
    }

    public function approveReject(User $user, Listing $listing)
    {
        // Only admin or staff roles allowed
        //return in_array($user->role, ['admin', 'staff']);
        return $user->hasAnyRole(['admin', 'staff']);
    }
}
